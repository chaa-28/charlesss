<?php

use App\Http\Controllers\ProductController;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Category::all();
    $products = Product::with('category')->latest()->paginate(12);

    $products->getCollection()->transform(function ($product) {
        if (! $product->category) {
            $product->setRelation('category', (object) ['name' => 'Uncategorized']);
        }

        return $product;
    });

    return view('products.index', compact('categories', 'products'));
});

Route::resource('products', ProductController::class)->except(['show']);