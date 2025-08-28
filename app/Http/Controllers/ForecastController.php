<?php

namespace App\Http\Controllers;

use App\Models\Forecast;
use App\Models\Product;
use App\Models\MonthlyStock;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ForecastController extends Controller
{
    public function index()
    {
        $forecasts = Forecast::with('product')->orderBy('forecast_date', 'desc')->get();
        return view('forecast.index', compact('forecasts'));
    }

    public function calculate()
    {
        $products = Product::all();
        return view('forecast.calculate', compact('products'));
    }

    public function calculateProcess(Request $request)
    {
        $request->validate([
            'products_id' => 'required|exists:products,id',
            'month' => 'required|date_format:Y-m',
        ]);

        $productId = $request->products_id;
        $targetMonth = Carbon::parse($request->month . '-01');

        // Ambil 3 bulan sebelumnya
        $months = [
            $targetMonth->copy()->subMonths(3)->format('Y-m-01'),
            $targetMonth->copy()->subMonths(2)->format('Y-m-01'),
            $targetMonth->copy()->subMonths(1)->format('Y-m-01'),
        ];
    // kode dibawah jika ingin menhitung 
        // $months = [
        //     $targetMonth->copy()->subMonths(2)->format('Y-m-01'),
        //     $targetMonth->copy()->subMonths(1)->format('Y-m-01'), 
        //     $targetMonth->copy()->format('Y-m-01'),               
        // ];

        $data = MonthlyStock::where('products_id', $productId)
            ->whereIn('month', $months)
            ->get();

        if ($data->count() < 3) {
            return back()->withInput()->with('error', 'Data penjualan 3 bulan sebelumnya tidak cukup untuk menghitung forecast.');
        }

        $average = round($data->avg('quantity'));

        if ($request->action === 'calculate') {
            $product = Product::find($productId);
            $currentStock = $product->stock;
            $incomingStock = $product->incoming_stock_on_order;
            $restockNeeded = max(0, $average - ($currentStock + $incomingStock));
            // Kirim data ke Blade untuk review
            session()->flash('reference_data', $data);
            session()->flash('selected_product', Product::find($productId)->name);
            session()->flash('forecast_month', $targetMonth->format('F Y'));
            session()->flash('used_months', $months);
            session()->flash('products_id', $productId);
            session()->flash('forecast_value', $average);
            session()->flash('month', $targetMonth->format('Y-m'));
            session()->flash('current_stock', $currentStock);
            session()->flash('incoming_stock', $incomingStock);
            session()->flash('restock_needed', $restockNeeded);

            return back()->with('status', 'Forecast berhasil dihitung. Silakan simpan jika sudah sesuai.');
        }

        // Jika action = save
        Forecast::updateOrCreate(
            ['products_id' => $productId, 'forecast_date' => $targetMonth->format('Y-m-01')],
            ['forecast_value' => $average, 'updated_at' => now()]
        );

        return redirect()->route('forecast.index')->with('status', 'Forecast berhasil disimpan.');
    }

    public function view($id)
    {
        $latestForecast = Forecast::findOrFail($id);
        $product = Product::findOrFail($latestForecast->products_id);

        $latestDate = \Carbon\Carbon::parse($latestForecast->forecast_date);
        $months = [
            $latestDate->copy()->subMonths(3)->format('Y-m-01'),
            $latestDate->copy()->subMonths(2)->format('Y-m-01'),
            $latestDate->copy()->subMonths(1)->format('Y-m-01'),
        ];

        $referenceData = MonthlyStock::where('products_id', $product->id)
            ->whereIn('month', $months)
            ->orderBy('month')
            ->get();

        $currentStock = $product->stock;
        $incomingStock = $product->incoming_stock_on_order;
        $restockNeeded = max(0, $latestForecast->forecast_value - ($currentStock + $incomingStock));

        return view('forecast.view', compact(
            'product',
            'latestForecast',
            'referenceData',
            'currentStock',
            'incomingStock',
            'restockNeeded',
            'latestDate'
        ));
    }

    public function destroy($id)
    {
        $forecast = Forecast::findOrFail($id);
        $forecast->delete();

        return redirect()->route('forecast.index')->with('status', 'Forecast berhasil dihapus.');
    }

}
