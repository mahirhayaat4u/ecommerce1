<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get featured products
        $featuredProducts = Product::with('primaryImage', 'category')
            ->where('is_featured', true)
            ->where('status', true)
            ->limit(8)
            ->get();

        // Get new arrivals
        $newProducts = Product::with('primaryImage', 'category')
            ->where('status', true)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Get categories
        $categories = Category::where('status', true)->get();

        return view('home', compact('featuredProducts', 'newProducts', 'categories'));
    }
}