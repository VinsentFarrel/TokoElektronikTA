<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;

class WelcomeController extends Controller
{
    public function index()
    {
        $product = Product::with(['imageProduct', 'brand', 'category'])->paginate(8);
        $category = Category::all();
        $brand = Brand::all();

        return view('welcome', [
            'product' => $product,
            'category' => $category
        ]);
    }
}
