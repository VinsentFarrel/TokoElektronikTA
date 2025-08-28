<?php

namespace App\Http\Controllers;

use App\Models\PurchaseInvoice;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseInvoiceController extends Controller
{
    public function index()
    {
        $invoices = PurchaseInvoice::with('supplier')->latest()->get();

        return view('purchaseinvoice.index', compact('invoices'));
    }

    public function create()
    {
        $products = Product::all();
        $suppliers = Supplier::all();
        return view('purchaseinvoice.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $invoice = new PurchaseInvoice();
            $invoice->users_id = auth()->id();
            $invoice->suppliers_id = $request->supplier_id;
            $invoice->purchase_date = now();
            $invoice->total_price = 0;
            $invoice->save();

            $total = 0;
            foreach ($request->products as $product) {
                $subtotal = $product['quantity'] * $product['price'];
                $total += $subtotal;

                DB::table('purchase_invoice_has_products')->insert([
                    'purchases_id' => $invoice->id,
                    'products_id' => $product['id'],
                    'quantity' => $product['quantity'],
                    'subtotal' => $subtotal,
                    'receive_quantity' => 0,
                    'sisa_receive' => $product['quantity'], // tambahkan sisa awal
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                Product::where('id', $product['id'])->increment('incoming_stock_on_order', $product['quantity']);
            }

            $invoice->total_price = $total;
            $invoice->save();

            DB::commit();
            return redirect()->route('purchaseinvoice.index')->with('status', 'Nota beli berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $invoice = PurchaseInvoice::with('supplier')->findOrFail($id);

        $items = DB::table('purchase_invoice_has_products')
            ->where('purchases_id', $id)
            ->join('products', 'products.id', '=', 'purchase_invoice_has_products.products_id')
            ->select(
                'products.id as products_id',
                'products.name',
                'purchase_invoice_has_products.quantity',
                'purchase_invoice_has_products.subtotal',
                'purchase_invoice_has_products.receive_quantity',
                'purchase_invoice_has_products.sisa_receive' // tambahkan ini
            )
            ->get();

        return view('purchaseinvoice.view', compact('invoice', 'items'));
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $items = DB::table('purchase_invoice_has_products')->where('purchases_id', $id)->get();
            foreach ($items as $item) {
                Product::where('id', $item->products_id)->decrement('incoming_stock_on_order', $item->quantity);
            }

            DB::table('purchase_invoice_has_products')->where('purchases_id', $id)->delete();
            PurchaseInvoice::findOrFail($id)->delete();

            DB::commit();
            return redirect()->route('purchaseinvoice.index')->with('status', 'Nota beli berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus nota beli: ' . $e->getMessage());
        }
    }

    public function receive(Request $request, $id)
    {
        $updates = $request->input('received_products', []); // format: ['product_id' => qty_received]

        $items = DB::table('purchase_invoice_has_products')
            ->where('purchases_id', $id)
            ->get();
        $messages = [];

        foreach ($items as $item) {
            $productId = $item->products_id;
            $inputQty = isset($updates[$productId]) ? intval($updates[$productId]) : 0;

            if ($inputQty > $item->sisa_receive) {
                return back()->with('error', "Produk ID $productId: Jumlah yang diterima melebihi sisa. Maksimal {$item->sisa_receive}.");
            }

            // Update receive_quantity
            DB::table('purchase_invoice_has_products')
                ->where('purchases_id', $id)
                ->where('products_id', $productId)
                ->increment('receive_quantity', $inputQty);

            // Kurangi sisa_receive
            DB::table('purchase_invoice_has_products')
                ->where('purchases_id', $id)
                ->where('products_id', $productId)
                ->decrement('sisa_receive', $inputQty);

            // Update stok produk
            Product::where('id', $productId)->increment('stock', $inputQty);
            Product::where('id', $productId)->decrement('incoming_stock_on_order', $inputQty);

            if ($item->sisa_receive - $inputQty > 0) {
                $messages[] = "Produk ID $productId: Masih ada sisa " . ($item->sisa_receive - $inputQty) . " yang belum diterima.";
            } else {
                $messages[] = "Produk ID $productId: Semua produk sudah diterima.";
            }
        }

        return redirect()->route('purchaseinvoice.show', $id)->with('status', implode('<br>', $messages));
    }

    public function downloadPDF($id)
    {
        $invoice = PurchaseInvoice::with('supplier')->findOrFail($id);

        $items = DB::table('purchase_invoice_has_products')
            ->where('purchases_id', $id)
            ->join('products', 'products.id', '=', 'purchase_invoice_has_products.products_id')
            ->select(
                'products.name',
                'purchase_invoice_has_products.quantity',
                'purchase_invoice_has_products.subtotal',
                'purchase_invoice_has_products.receive_quantity'
            )
            ->get();

        $pdf = Pdf::loadView('purchaseinvoice.pdf', compact('invoice', 'items'));
        return $pdf->download('Nota_Beli_' . $invoice->id . '.pdf');
    }

    public function cancel($id)
    {
        DB::beginTransaction();
        try {
            $items = DB::table('purchase_invoice_has_products')
                ->where('purchases_id', $id)
                ->get();

            foreach ($items as $item) {
                Product::where('id', $item->products_id)->decrement('incoming_stock_on_order', $item->quantity);
            }

            DB::table('purchase_invoice_has_products')->where('purchases_id', $id)->delete();
            PurchaseInvoice::findOrFail($id)->delete();

            DB::commit();
            return redirect()->route('purchaseinvoice.index')->with('status', 'Nota pembelian berhasil dibatalkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan: ' . $e->getMessage());
        }
    }
}
