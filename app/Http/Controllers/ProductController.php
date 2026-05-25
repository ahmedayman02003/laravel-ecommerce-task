<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    // صفحة تعرض كل الـ products
    public function index() {
        $products = Product::all(); 
        return view('products.index', compact('products'));
    }

    // صفحة تعرض الـ products اللى سعرها اكبر من 100
    public function expensiveProducts() {
        $products = Product::where('price', '>', 100)->get(); 
        return view('products.expensive', compact('products'));
    }
}