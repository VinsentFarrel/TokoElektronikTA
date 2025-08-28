<?php

namespace App\Http\Controllers;

use App\Models\SerialNumber;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class SerialNumberController extends Controller
{
    public function create($id)
    {
        $product = Product::findOrFail($id);
        $warehouses = Warehouse::all();
        return view('product.addSerialNumber', compact('product', 'warehouses'));
    }

    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'serial_code' => 'required|string|unique:serial_numbers,serial_code',
            'warehouse_id' => 'required|exists:warehouses,id',
        ], [
            'serial_code.unique' => 'Serial number sudah digunakan.',
            'serial_code.required' => 'Serial number wajib diisi.',
            'warehouse_id.required' => 'Gudang wajib dipilih.',
            'warehouse_id.exists' => 'Gudang tidak valid.',
        ]);

        SerialNumber::create([
            'products_id' => $id,
            'serial_code' => $validated['serial_code'],
            'warehouse_id' => $validated['warehouse_id'],
            'status' => 'In_stock'
        ]);

        return redirect()->route('product.show', $id)->with('status', 'Serial number berhasil ditambahkan.');
    }
}
