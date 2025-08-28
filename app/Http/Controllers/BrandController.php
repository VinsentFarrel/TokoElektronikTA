<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use PDOException;

class BrandController extends Controller
{
    public function index()
    {
        $brand = Brand::all();

        return view('brand.index', ['brand' => $brand]);
    }

    public function create()
    {
        return view('brand.create');
    }

    public function store(Request $request)
    {
        $data = new Brand();
        $data->name = $request->get('name_brand');
        $data->save();
        return redirect()->route('brand.index')->with('status', 'Hooray ! your data is successfully recorded!');
    }

    public function show(string $id)
    {
        $brand = Brand::with(['product' => function($query) {
            $query->where('is_active', 1);
        }])->find($id);
        return view('brand.view', ['brand' => $brand]);
    }

    public function edit(string $id)
    {
        $brand = Brand::find($id);
        return view('brand.edit', ['brand' => $brand]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:100'
        ]);

        $brand = Brand::find($id);
        $brand->name = $request->name;
        $brand->save();

        return redirect()->route('brand.index')->with('status', 'Brand berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        try {
            $brand = Brand::find($id);
            $brand->delete();
            return redirect()->route('brand.index')->with('status', 'Brand berhasil dihapus!');
        } catch (PDOException $ex) {
            return redirect()->route('brand.index')->with('status', 'Gagal menghapus Brand. Pastikan tidak ada produk yang terkait.');
        }
    }
}
