<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use PDOException;


class SupplierController extends Controller
{
    public function index()
    {
        $supplier=Supplier::all();

        return view('supplier.index', ['supplier'=> $supplier]);
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $supplier = new Supplier();
        $supplier->name = $request->get('name_supplier');
        $supplier->email = $request->get('email_supplier');
        $supplier->phone = $request->get('phone_supplier');
        $supplier->address = $request->get('address_supplier');
        $supplier->save();

        return redirect()->route('supplier.index')->with('status', 'Hooray ! your data is successfully recorded!');
    }

    public function show(string $id)
    {
        $supplier = Supplier::find($id);

        return view('supplier.view', ['supplier'=> $supplier]);
    }

    public function edit(string $id)
    {
        $supplier = Supplier::find($id);

        return view('supplier.edit', ['supplier'=> $supplier]);
    }

    public function update(Request $request, string $id)
    {
        $supplier = Supplier::find($id);
        $supplier->name = $request->get('name_supplier');
        $supplier->email = $request->get('email_supplier');
        $supplier->phone = $request->get('phone_supplier');
        $supplier->address = $request->get('address_supplier');
        $supplier->update();

        return redirect()->route('supplier.index')->with('status', 'Yesss! your data is successfully updated!');
    }

    public function destroy(string $id)
    {
        try {
            $supplier = Supplier::find($id);
            $supplier->delete();
            return redirect()->route('product.index')->with('status', 'Yesss! your data is successfully Deleted!');
        } catch (PDOException $ex) {
            $msg = "Failed to delete data!, Make sure there is no related data before deleting it!";
            return redirect()->route('product.index')->with('status', $msg);
        }
    }

    public function deleteData(Request $request)
    {

        try {
            $id = $request->id;
            $supplier = Supplier::find($id);
            $supplier->delete();
            return response()->json(array(
                'status' => 'oke',
                'msg' => 'type data is removed!'
            ), 200);
        } catch (PDOException $ex) {
            $msg = "Failed to delete data!, Make sure there is no related data before deleting it!";
            return response()->json(array(
                'status' => 'failed',
                'msg' => $msg
            ), 200);
        }
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        $supplier = Supplier::with('category')
            ->where('name', 'like', "%{$search}%")
            ->get();

        return view('product.index', ['data' => $supplier, 'search' => $search]);
    }
}
