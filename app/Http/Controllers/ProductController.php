<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use PDOException;
use Illuminate\Support\Facades\Storage;
use App\Models\ImageProduct;
use App\Models\Supplier;

class ProductController extends Controller
{
    public function index()
    {
        $query = Product::with(['imageProduct', 'brand', 'category']);

        if (auth()->user()->role != 'admin') {
            $query->where('is_active', 1);
        }

        $product = $query->paginate(9);
        $category = Category::all();

        return view('product.index', [
            'product' => $product,
            'category' => $category
        ]);
    }

    public function create()
    {
        $brand = Brand::all();
        $category = Category::all();
        $supplier = Supplier::all();
        return view('product.create', ['category' => $category, 'brand' => $brand, 'supplier' => $supplier]);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            // Simpan data produk
            $product = new Product();
            $product->name = $request->get('name_product');
            $product->brands_id = $request->get('brand_product');
            $product->categories_id = $request->get('categories_product');
            $product->suppliers_id = $request->get('suppliers_product');
            $product->description = $request->get('description_product');
            $product->normal_price = $request->get('price_product');
            $product->discount_percentage = $request->get('discount_percentage') ?? 0;
            $product->supplier_price = $request->get('supplier_price');
            $product->selling_price = $product->normal_price - ($product->normal_price * $product->discount_percentage / 100);
            $product->stock = $request->get('stock_product');
            $product->is_active = 1;
            $product->save();

            // Simpan multiple gambar jika ada
            if ($request->hasFile('product_images')) {
                foreach ($request->file('product_images') as $file) {
                    $path = $file->store('products', 'public');

                    ImageProduct::create([
                        'products_id' => $product->id,
                        'file_image' => $path
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('product.index')->with('status', 'Hooray! your data is successfully recorded!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }


    public function show(string $id)
    {
        $product = Product::with('SerialNumbers.warehouse')->findOrFail($id);

        // Ambil serial number terpisah dengan pagination
        $serialNumbers = $product->SerialNumbers()->with('warehouse')->paginate(25);

        return view("product.view", [
            'product' => $product,
            'serialNumbers' => $serialNumbers
        ]);
    }

    public function edit(string $id)
    {
        $product = Product::with('imageProduct')->find($id);
        $brand = Brand::all();
        $category = Category::all();
        $supplier = Supplier::all();
        return view('product.edit', ['product' => $product, 'category' => $category, 'brand' => $brand, 'supplier' => $supplier]);
    }

    public function update(Request $request, string $id)
    {
        DB::beginTransaction();
        try {
            $product = Product::findOrFail($id);
            $product->name = $request->get('name_product');
            $product->brands_id = $request->get('brand_product');
            $product->categories_id = $request->get('categories_product');
            $product->description = $request->get('description_product');
            $product->normal_price = $request->get('price_product');
            $product->discount_percentage = $request->get('discount_percentage') ?? 0;
            $product->supplier_price = $request->get('supplier_price');

            // Hitung ulang selling_price berdasarkan normal_price
            $product->selling_price = $product->normal_price - ($product->normal_price * $product->discount_percentage / 100);

            $product->stock = $request->get('stock_product');
            $product->save();

            // Simpan gambar tambahan jika ada
            if ($request->hasFile('product_images')) {
                foreach ($request->file('product_images') as $file) {
                    $path = $file->store('products', 'public');

                    ImageProduct::create([
                        'products_id' => $product->id,
                        'file_image' => $path
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('product.index')->with('status', 'Yesss! your data is successfully updated!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal update data: ' . $e->getMessage());
        }
    }


    public function destroy(string $id)
    {
        try {
            $product = Product::find($id);
            $product->delete();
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
            $product = Product::find($id);
            $product->delete();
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

        $query = Product::with(['category', 'brand', 'imageProduct'])
            ->where('name', 'like', "%{$search}%");

        if (auth()->user()->role != 'admin') {
            $query->where('is_active', 1);
        }

        $product = $query->paginate(8);

        return view('product.index', ['product' => $product, 'search' => $search]);
    }
    
    public function getBySupplier($id)
    {
        $products = Product::where('suppliers_id', $id)->get();
        return response()->json($products);
    }

    public function toggleActive($id)
    {
        $product = Product::findOrFail($id);
        $product->is_active = !$product->is_active;
        $product->save();

        return back()->with('status', 'Status produk berhasil diperbarui.');
    }
}
