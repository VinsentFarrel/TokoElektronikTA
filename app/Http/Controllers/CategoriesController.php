<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use PDOException;

class CategoriesController extends Controller
{
    public function index()
    {
        $category = Category::all();

        return view('category.index', ['category' => $category]);
    }

    public function create()
    {
        return view('category.create');
    }

    public function store(Request $request)
    {
        $data = new Category();
        $data->name = $request->get('name_category');
        $data->save();
        return redirect()->route('category.index')->with('status', 'Hooray ! your data is successfully recorded!');
    }

    public function show(string $id)
    {
        $category = Category::with(['product' => function($query) {
            $query->where('is_active', 1);
        }])->find($id);

        return view('category.view', ['category' => $category]);
    }

    public function edit(string $id)
    {
        $category = Category::find($id);
        return view('category.edit', ['category' => $category]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:100'
        ]);

        $category = Category::find($id);
        $category->name = $request->name;
        $category->save();

        return redirect()->route('category.index')->with('status', 'Kategori berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        try {
            $category = Category::find($id);
            $category->delete();
            return redirect()->route('category.index')->with('status', 'Kategori berhasil dihapus!');
        } catch (PDOException $ex) {
            return redirect()->route('category.index')->with('status', 'Gagal menghapus kategori. Pastikan tidak ada produk yang terkait.');
        }
    }
}
