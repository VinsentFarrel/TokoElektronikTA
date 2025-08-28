<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Delivery;
use App\Models\PurchaseInvoice;
use App\Models\SalesInvoice;
use Illuminate\Support\Facades\Auth;

class DeliveryController extends Controller
{
   public function index()
    {
        if (Auth::user()->role == 'pelanggan') {
            // Ambil semua delivery yang berelasi dengan sales_invoice milik pelanggan login
            $delivery = Delivery::whereHas('salesInvoice', function ($query) {
                $query->where('customers_id', Auth::id());
            })->get();
        } else {
            $delivery = Delivery::all();
        }

        return view('delivery.index', compact('delivery'));
    }

    public function create()
    {
        $purchases = PurchaseInvoice::all();
        $sales = SalesInvoice::all();
        return view('delivery.create', compact('purchases', 'sales'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'delivery_date' => 'required|date',
            'delivery_type' => 'required|in:purchase,sale',
            'courier_name' => 'required|string',
            'tracking_number' => 'required|string',
            'delivery_status' => 'required|in:pending,in_transit,delivered',
            'nota_id' => 'required|integer',
        ]);

        $delivery = Delivery::create($validated);

        if ($request->delivery_type == 'purchase') {
            $delivery->purchaseInvoice()->attach($request->nota_id);
        } else {
            $delivery->salesInvoice()->attach($request->nota_id);
        }

        return redirect()->route('delivery.index')->with('status', 'Delivery created successfully!');
    }

    public function edit($id)
    {
        $delivery = Delivery::findOrFail($id);
        return view('delivery.edit', compact('delivery'));
    }

    public function update(Request $request, $id)
    {
        $delivery = Delivery::findOrFail($id);
        $delivery->update($request->all());
        return redirect()->route('delivery.index')->with('status', 'Delivery updated!');
    }

    public function destroy($id)
    {
        $delivery = Delivery::findOrFail($id);

        // Detach dari pivot table
        $delivery->purchaseInvoice()->detach();       // untuk purchase_invoice_has_delivery
        $delivery->salesInvoice()->detach();   // untuk sales_invoice_has_delivery

        // Lalu hapus delivery
        $delivery->delete();

        return redirect()->route('delivery.index')->with('status', 'Delivery deleted!');
    }
}
