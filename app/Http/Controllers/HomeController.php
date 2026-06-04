<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProducts = Product::where('is_featured', true)->take(6)->get();
        $latestProducts = Product::latest()->take(6)->get();
        $categories = ProductCategory::query()->orderBy('name')->get();

        return view('home', [
            'featuredProducts' => $featuredProducts,
            'latestProducts' => $latestProducts,
            'categories' => $categories,
            'specialOffers' => [],
        ]);
    }
}
