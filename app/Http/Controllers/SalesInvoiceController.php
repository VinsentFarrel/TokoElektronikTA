<?php

namespace App\Http\Controllers;

use App\Models\SalesInvoice;
use App\Models\Product;
use App\Models\SerialNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SalesInvoiceController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'pelanggan') {
            $invoices = SalesInvoice::with(['user', 'payment'])
                ->where('customers_id', auth()->id())
                ->latest()
                ->get();
        } else {
            $invoices = SalesInvoice::with(['user', 'payment'])
                ->latest()
                ->get();
        }

        return view('salesinvoice.index', ['invoices' => $invoices]);
    }

    public function create()
    {
        $products = Product::with('serialNumbers')->get();
        $serials = SerialNumber::all();
        return view('salesinvoice.create', compact('products', 'serials'));
    }

    public function store(Request $request)
    {
        if (!$request->has('items')) {
            return back()->with('error', 'Produk belum dipilih');
        }
        DB::beginTransaction();
        try {
            $invoice = new SalesInvoice();
            $invoice->users_id = auth()->id();
            $invoice->payment_status = 0;
            $invoice->payment_type = $request->payment_type ?? 'cash'; // tambahkan jika ada input payment_type
            $invoice->save();

            foreach ($request->items as $item) {
                DB::table('sales_invoice_has_serial_number')->insert([
                    'sales_invoice_id' => $invoice->id,
                    'serial_number_id' => $item['serial_number_id'],
                    'price_transaction' => $item['price'] ?? 0,
                    'discount_percentage' => $item['discount'] ?? 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $serial = SerialNumber::where('id', $item['serial_number_id'])
                    ->where('status', 'In_stock')
                    ->firstOrFail();

                $product = Product::findOrFail($serial->products_id);
                $product->decrement('stock', 1);
                $product->increment('outcoming_stock_on_order', 1);

                // Set status serial number menjadi "booking"
                $serial->status = 'Booking';
                $serial->save();
            }

            DB::commit();
            return redirect()->route('salesinvoice.index')->with('status', 'Nota jual berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }


    public function show($id)
    {
        $invoice = SalesInvoice::with('user')->findOrFail($id);
        $items = DB::table('sales_invoice_has_serial_number')
            ->where('sales_invoice_id', $id)
            ->join('serial_numbers', 'serial_numbers.id', '=', 'sales_invoice_has_serial_number.serial_number_id')
            ->join('products', 'products.id', '=', 'serial_numbers.products_id')
            ->select('products.name', 'serial_numbers.serial_code', 'sales_invoice_has_serial_number.price_transaction')
            ->get();

        return view('salesinvoice.view', compact('invoice', 'items'));
    }

    public function edit($id)
    {
        $invoice = SalesInvoice::findOrFail($id);
        $products = Product::with('serialNumbers')->get();
        return view('salesinvoice.edit', compact('invoice', 'products'));
    }

    public function update(Request $request, $id)
    {
        $invoice = SalesInvoice::findOrFail($id);
        $invoice->payment_status = $request->payment_status;
        $invoice->save();

        if ($request->payment_status == 1) {
            $items = DB::table('sales_invoice_has_serial_number')
                ->where('sales_invoice_id', $id)
                ->get();

            foreach ($items as $item) {
                $serial = SerialNumber::find($item->serial_number_id);
                Product::where('id', $serial->products_id)->decrement('outcoming_stock_on_order', 1);

                // Ubah status serial number menjadi "Sold"
                $serial->status = 'Sold';
                $serial->save();
            }
        }

        return redirect()->route('salesinvoice.index')->with('status', 'Status pembayaran diperbarui.');
    }


    public function cancel($id)
    {
        DB::beginTransaction();
        try {
            $items = DB::table('sales_invoice_has_serial_number')->where('sales_invoice_id', $id)->get();

            foreach ($items as $item) {
                $serial = SerialNumber::find($item->serial_number_id);

                // ✅ Kembalikan stok produk
                Product::where('id', $serial->products_id)->increment('stock', 1);
                Product::where('id', $serial->products_id)->decrement('outcoming_stock_on_order', 1);

                // ✅ Ubah status serial number menjadi "In_stock"
                $serial->status = 'In_stock';
                $serial->save();
            }

            DB::table('sales_invoice_has_serial_number')->where('sales_invoice_id', $id)->delete();
            SalesInvoice::find($id)->delete();

            DB::commit();
            return redirect()->route('salesinvoice.index')->with('status', 'Nota jual dibatalkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan: ' . $e->getMessage());
        }
    }


    public function getSerialByProduct($product_id)
    {
        $serials = SerialNumber::where('products_id', $product_id)
            ->where('status', 'In_stock')
            ->get();

        return response()->json($serials);
    }

    public function downloadPDF($id)
    {
        $invoice = SalesInvoice::with('user')->findOrFail($id);
        $items = DB::table('sales_invoice_has_serial_number')
            ->where('sales_invoice_id', $id)
            ->join('serial_numbers', 'serial_numbers.id', '=', 'sales_invoice_has_serial_number.serial_number_id')
            ->join('products', 'products.id', '=', 'serial_numbers.products_id')
            ->select('products.name', 'serial_numbers.serial_code', 'sales_invoice_has_serial_number.price_transaction')
            ->get();

        $pdf = PDF::loadView('salesinvoice.pdf', compact('invoice', 'items'));
        return $pdf->download('nota_jual_'.$invoice->id.'.pdf');
    }
}
