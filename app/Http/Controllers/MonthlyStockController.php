<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\SerialNumber;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class MonthlyStockController extends Controller
{
//    public function index(Request $request)
//     {
//         $products = Product::all();
//         $data = null;
//         $selectedProduct = null;

//         if ($request->has('products_id')) {
//             $request->validate([
//                 'products_id' => 'required|exists:products,id',
//             ]);

//             $productId = $request->products_id;

//             $data = DB::table('monthly_stocks')
//                 ->select('month', 'quantity')
//                 ->where('products_id', $productId)
//                 ->orderBy('month')
//                 ->get();

//             $selectedProduct = Product::find($productId);
//         }

//         return view('monthlystock.index', compact('products', 'data', 'selectedProduct'));
//     }
    //function index diatas hanya untuk sementara menampilkan quantity monthlystock
    public function index(Request $request)
    {
        $products = Product::all();
        $data = null;
        $selectedProduct = null;

        if ($request->has('products_id')) {
            $request->validate([
                'products_id' => 'required|exists:products,id',
            ]);

            $productId = $request->products_id;

            // Ambil data penjualan terbaru dari sales invoice
            $updatedData = DB::table('sales_invoice_has_serial_number as sisn')
                ->join('serial_numbers as sn', 'sn.id', '=', 'sisn.serial_number_id')
                ->join('sales_invoice as si', 'si.id', '=', 'sisn.sales_invoice_id')
                ->select(
                    DB::raw("DATE_FORMAT(si.created_at, '%Y-%m-01') as month"),
                    DB::raw("COUNT(*) as quantity")
                )
                ->where('sn.products_id', $productId)
                ->groupBy(DB::raw("DATE_FORMAT(si.created_at, '%Y-%m-01')"))
                ->orderBy('month')
                ->get();

            // Hapus data lama di monthly_stocks
            DB::table('monthly_stocks')->where('products_id', $productId)->delete();

            // Simpan data baru
            foreach ($updatedData as $row) {
                DB::table('monthly_stocks')->insert([
                    'products_id' => $productId,
                    'month' => $row->month,
                    'quantity' => $row->quantity,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Ambil kembali data untuk ditampilkan di view
            $data = DB::table('monthly_stocks')
                ->where('products_id', $productId)
                ->orderBy('month')
                ->get();

            $selectedProduct = Product::find($productId);
        }

        return view('monthlystock.index', compact('products', 'data', 'selectedProduct'));
    }
}
