<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Warehouse;
use PDOException;

class WareHousesController extends Controller
{
    public function index()
    {
        $warehouse = Warehouse::all();

        return view('warehouse.index', ['warehouse' => $warehouse]);
    }

    public function create()
    {
        return view('warehouse.create');
    }

    public function store(Request $request)
    {
        $data = new Warehouse();
        $data->name = $request->get('name_warehouse');
        $data->address = $request->get('address_warehouse');
        $data->save();
        return redirect()->route('warehouse.index')->with('status', 'Hooray ! your data is successfully recorded!');
    }

    public function show(string $id)
    {
        $warehouse = Warehouse::findOrFail($id);

        // Ambil serial numbers dengan relasi product dan pagination
        $serialNumbers = $warehouse->serialNumbers()->with('product')->paginate(25);

        return view('warehouse.view', [
            'warehouse' => $warehouse,
            'serialNumbers' => $serialNumbers
        ]);
    }

    public function edit(string $id)
    {
        $warehouse = Warehouse::find($id);
        return view('warehouse.edit', ['warehouse' => $warehouse]);
    }

    public function update(Request $request, string $id)
    {
        $warehouse = Warehouse::find($id);
        $warehouse->name = $request->get('name_warehouse');
        $warehouse->address = $request->get('address_warehouse');
        $warehouse->update();

        return redirect()->route('warehouse.index')->with('status', 'Yesss! your data is successfully updated!');
    }

    public function destroy(string $id)
    {
        try {
            $warehouse = Warehouse::find($id);
            $warehouse->delete();
            return redirect()->route('warehouse.index')->with('status', 'Gudang berhasil dihapus!');
        } catch (PDOException $ex) {
            return redirect()->route('warehouse.index')->with('status', 'Gagal menghapus gudang. Pastikan tidak ada produk yang terkait.');
        }
    }
}
