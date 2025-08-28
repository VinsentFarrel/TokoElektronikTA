<?php

namespace App\Http\Controllers;

use App\Models\ImageProduct;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ImageProductController extends Controller
{
    /**
     * Menyimpan gambar baru ke produk tertentu.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->file('product_images') as $file) {
                $path = $file->store('products', 'public');

                ImageProduct::create([
                    'products_id' => $request->product_id,
                    'file_image_blob' => $path
                ]);
            }

            DB::commit();
            return redirect()->back()->with('status', 'Gambar berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyimpan gambar: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan form upload gambar untuk produk.
     */
    public function create($productId)
    {
        $product = Product::findOrFail($productId);
        return view('product.upload_images', compact('product'));
    }

    /**
     * Menghapus gambar berdasarkan ID.
     */
    public function destroy(string $id)
    {
        try {
            $image = ImageProduct::findOrFail($id);
            Storage::disk('public')->delete($image->file_image_blob);
            $image->delete();

            return redirect()->back()->with('status', 'Gambar berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus gambar: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan semua gambar produk tertentu.
     */
    public function show(string $productId)
    {
        $product = Product::with('imageProducts')->findOrFail($productId);
        return view('product.view_images', compact('product'));
    }
}

