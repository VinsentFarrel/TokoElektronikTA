<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Product;
use App\Models\SalesInvoice;
use App\Models\SalesInvoiceHasSerialNumber;
use App\Models\SerialNumber;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['quantity'] * $item['price']);

        $product = [];

        if ($search) {
            $query = Product::with(['imageProduct', 'brand', 'category'])
                ->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('brand', fn($q) => $q->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('category', fn($q) => $q->where('name', 'like', "%{$search}%"));
                });

            $query->where('is_active', 1);

            $product = $query->get();
        }

        return view('cart.index', compact('cart', 'total', 'product', 'search'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'name' => 'required|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->id);

        $cart = session('cart', []);

        $existingQuantity = isset($cart[$request->id]) ? $cart[$request->id]['quantity'] : 0;
        $totalRequestedQuantity = $existingQuantity + $request->quantity;

        if ($totalRequestedQuantity > $product->stock) {
            return back()->with('error', 'Jumlah pembelian produk "' . $product->name . '" melebihi stok yang tersedia (' . $product->stock . ').');
        }

        $cart[$request->id] = [
            'id' => $request->id,
            'name' => $request->name,
            'price' => $request->price,
            'quantity' => $totalRequestedQuantity,
        ];
        session(['cart' => $cart]);

        return back()->with('status', 'Produk ditambahkan ke keranjang');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,transfer,debit,qris'
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Keranjang kosong');
        }

        DB::beginTransaction();
        try {
            $invoice = new SalesInvoice();
            $invoice->users_id = auth()->id();
            $invoice->total_price = collect($cart)->sum(fn($item) => $item['quantity'] * $item['price']);
            $invoice->payment_status = 0;
            $invoice->payment_type = $request->payment_method;

            if (auth()->user()->role === 'pelanggan') {
                $invoice->customers_id = auth()->id();
            }

            $invoice->save();

            foreach ($cart as $item) {
                for ($i = 0; $i < $item['quantity']; $i++) {
                    $serial = SerialNumber::where('products_id', $item['id'])
                        ->where('status', 'In_stock')
                        ->firstOrFail();

                    DB::table('sales_invoice_has_serial_number')->insert([
                        'sales_invoice_id' => $invoice->id,
                        'serial_number_id' => $serial->id,
                        'price_transaction' => $item['price'],
                        'discount_percentage' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $serial->status = 'Booking';
                    $serial->save();

                    $product = Product::findOrFail($item['id']);
                    $product->decrement('stock', 1);
                    $product->increment('outcoming_stock_on_order', 1);
                }
            }

            session(['cart_invoice_id' => $invoice->id]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal proses checkout: ' . $e->getMessage());
        }

        session()->forget('cart');

        return redirect()->route('cart.payment.form');
    }

    public function paymentForm()
    {
        $invoice_id = session('cart_invoice_id');
        $invoice = SalesInvoice::findOrFail($invoice_id);

        return view('cart.payment', [
            'total' => $invoice->total_price,
            'payment_type' => $invoice->payment_type,
        ]);
    }


    public function uploadPayment(Request $request)
    {
        $invoice_id = session('cart_invoice_id');
        $invoice = SalesInvoice::findOrFail($invoice_id);

        if ($request->has('cash_bayar')) {
            $request->validate([
                'cash_bayar' => ['required', 'numeric', 'min:' . $invoice->total_price],
                'cash_kembalian' => 'required|numeric',
            ]);

            Payment::create([
                'sales_invoice_id' => $invoice_id,
                'cash_bayar' => $request->cash_bayar,
                'cash_kembalian' => $request->cash_kembalian,
                'total' => $invoice->total_price,
            ]);
        } else {
            $request->validate([
                'proof' => 'required|image|max:2048',
                'bank' => 'required|string',
                'account_name' => 'required|string'
            ]);

            $path = $request->file('proof')->store('payments', 'public');

            Payment::create([
                'sales_invoice_id' => $invoice_id,
                'proof_payment' => $path,
                'bank' => $request->bank,
                'account_name' => $request->account_name,
                'total' => $invoice->total_price,
            ]);
        }

        $invoice->payment_status = 1;
        $invoice->save();

        $items = DB::table('sales_invoice_has_serial_number')
            ->where('sales_invoice_id', $invoice->id)
            ->get();

        foreach ($items as $item) {
            $serial = \App\Models\SerialNumber::find($item->serial_number_id);

            if ($serial) {
                $product = \App\Models\Product::find($serial->products_id);
                if ($product) {
                    $product->decrement('outcoming_stock_on_order', 1);
                }

                $serial->status = 'Sold';
                $serial->save();
            }
        }

        session()->forget(['cart_invoice_id', 'payment_method']);

        return redirect()->route('salesinvoice.index')->with('status', 'Pembayaran berhasil diupload.');
    }

    public function delete($id)
    {
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
            return back()->with('status', 'Produk dihapus dari keranjang');
        }

        return back()->with('error', 'Produk tidak ditemukan dalam keranjang');
    }
}
