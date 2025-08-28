<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;


class FrontEndController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'pelanggan') {
            return redirect('/product')->with('error', 'Hanya pelanggan yang bisa akses halaman ini.');
        }

        return view('frontend.product-list', [
            'products' => Product::with('imageProduct')->get()
        ]);
    }

    public function show(string $id)
    {
        $product = Product::with(['brand', 'category', 'imageProduct'])->findOrFail($id);
        return view('frontend.product-detail', compact('product'));
    }

    public function addToCart(string $id)
    {
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "id" => $product->id,
                "name" => $product->name,
                "price" => $product->selling_price,
                "quantity" => 1,
                "image" => $product->imageProduct->first()->file_image ?? 'no-image.jpg'
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function addQuantity(string $id)
    {
        $cart = session()->get('cart');
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
            session()->put('cart', $cart);
        }
        return redirect()->route('cart.view');
    }

    public function reduceQuantity(string $id)
    {
        $cart = session()->get('cart');
        if (isset($cart[$id])) {
            if ($cart[$id]['quantity'] > 1) {
                $cart[$id]['quantity']--;
            } else {
                unset($cart[$id]);
            }
            session()->put('cart', $cart);
        }
        return redirect()->route('cart.view');
    }

    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('frontend.cart', compact('cart'));
    }

    public function deleteFromCart(string $id)
    {
        $cart = session()->get('cart');
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->route('cart.view')->with('success', 'Item removed from cart');
    }
    public function checkout(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('frontend.cart')->with('error', 'Keranjang kosong!');
        }

        DB::beginTransaction();
        try {
            // Buat nota jual
            $nota = new \App\Models\SalesInvoice();
            $nota->date = now();
            $nota->total_price = 0; // sementara, dihitung di bawah
            $nota->save();

            $total = 0;

            foreach ($cart as $productId => $item) {
                $subtotal = $item['price'] * $item['quantity'];

                DB::table('sales_invoice_has_products')->insert([
                    'sales_invoice_id' => $nota->id,
                    'products_id' => $productId,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $subtotal,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                $total += $subtotal;
            }

            $nota->total_price = $total;
            $nota->save();

            session()->forget('cart');

            DB::commit();
            return redirect()->route('frontend.index')->with('status', 'Checkout berhasil! Nota #' . $nota->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Checkout gagal: ' . $e->getMessage());
        }
    }
    public function search(Request $request)
    {
        $search = $request->input('search');

        $product = Product::with('category')
            ->where('name', 'like', "%{$search}%")
            ->get();

        return view('product.index', ['product' => $product, 'search' => $search]);
    }
}
