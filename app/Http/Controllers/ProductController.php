<?php
// namespace App\Http\Controllers;

// use App\Models\Product;
// use App\Models\Category;
// use Illuminate\Http\Request;

// class ProductController extends Controller
// {
//     public function index(Request $request)
//     {
//         $query = Product::with('primaryImage', 'category')
//             ->where('status', true);

//         // Filter by category
//         if ($request->has('category')) {
//             $query->whereHas('category', function($q) use ($request) {
//                 $q->where('slug', $request->category);
//             });
//         }

//         // Filter by price range
//         if ($request->has('min_price')) {
//             $query->where('price', '>=', $request->min_price);
//         }
//         if ($request->has('max_price')) {
//             $query->where('price', '<=', $request->max_price);
//         }

//         // Filter by giftable products
//         if ($request->has('giftable')) {
//             $query->where('is_giftable', true);
//         }

//         // Search
//         if ($request->has('search')) {
//             $query->where(function($q) use ($request) {
//                 $q->where('name', 'like', '%' . $request->search . '%')
//                   ->orWhere('description', 'like', '%' . $request->search . '%');
//             });
//         }

//         // Sort
//         $sort = $request->get('sort', 'latest');
//         switch ($sort) {
//             case 'price_low':
//                 $query->orderBy('price', 'asc');
//                 break;
//             case 'price_high':
//                 $query->orderBy('price', 'desc');
//                 break;
//             case 'popular':
//                 // Add logic for popular products
//                 break;
//             default:
//                 $query->orderBy('created_at', 'desc');
//         }

//         $products = $query->paginate(12);
//         $categories = Category::where('status', true)->get();

//         return view('products.index', compact('products', 'categories'));
//     }

//     public function show($slug)
//     {
//         $product = Product::with(['images', 'category'])
//             ->where('slug', $slug)
//             ->where('status', true)
//             ->firstOrFail();

//         $relatedProducts = Product::where('category_id', $product->category_id)
//             ->where('id', '!=', $product->id)
//             ->where('status', true)
//             ->inRandomOrder()
//             ->limit(4)
//             ->get();

//         return view('products.show', compact('product', 'relatedProducts'));
//     }

//     public function giftProducts()
//     {
//         $products = Product::with('primaryImage', 'category')
//             ->where('is_giftable', true)
//             ->where('status', true)
//             ->paginate(12);

//         return view('products.gifts', compact('products'));
//     }
// }






// <?php

// namespace App\Http\Controllers;

// use App\Models\Product;
// use App\Models\Category;
// use Illuminate\Http\Request;

// class ProductController extends Controller
// {
//     public function index(Request $request)
//     {
//         $query = Product::with(['primaryImage', 'category'])
//             ->where('status', true);

//         // Filter by category
//         if ($request->has('category')) {
//             $query->whereHas('category', function($q) use ($request) {
//                 $q->where('slug', $request->category);
//             });
//         }

//         // Filter by price range
//         if ($request->has('min_price')) {
//             $query->where('price', '>=', $request->min_price);
//         }
//         if ($request->has('max_price')) {
//             $query->where('price', '<=', $request->max_price);
//         }

//         // Filter by giftable products
//         if ($request->has('giftable')) {
//             $query->where('is_giftable', true);
//         }

//         // Search
//         if ($request->has('search')) {
//             $query->where(function($q) use ($request) {
//                 $q->where('name', 'like', '%' . $request->search . '%')
//                   ->orWhere('description', 'like', '%' . $request->search . '%');
//             });
//         }

//         // Sort
//         $sort = $request->get('sort', 'latest');
//         switch ($sort) {
//             case 'price_low':
//                 $query->orderBy('price', 'asc');
//                 break;
//             case 'price_high':
//                 $query->orderBy('price', 'desc');
//                 break;
//             case 'popular':
//                 // Add logic for popular products
//                 $query->orderBy('created_at', 'desc');
//                 break;
//             default:
//                 $query->orderBy('created_at', 'desc');
//         }

//         $products = $query->paginate(12);
//         $categories = Category::where('status', true)->get();

//         return view('products.index', compact('products', 'categories'));
//     }

//     public function show($slug)
//     {
//         $product = Product::with(['images', 'category'])
//             ->where('slug', $slug)
//             ->where('status', true)
//             ->firstOrFail();

//         // Get related products from same category
//         $relatedProducts = Product::with('primaryImage')
//             ->where('category_id', $product->category_id)
//             ->where('id', '!=', $product->id)
//             ->where('status', true)
//             ->inRandomOrder()
//             ->limit(4)
//             ->get();

//         // Convert customization options to array
//         $product->customization_options_array = $product->customization_options_array;

//         return view('products.show', compact('product', 'relatedProducts'));
//     }

//     public function giftProducts()
//     {
//         $products = Product::with('primaryImage', 'category')
//             ->where('is_giftable', true)
//             ->where('status', true)
//             ->paginate(12);

//         return view('products.gifts', compact('products'));
//     }
// }







namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['primaryImage', 'category'])
            ->where('status', true);

        // Filter by category
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by giftable products
        if ($request->has('giftable')) {
            $query->where('is_giftable', true);
        }

        // Search
        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                // Add logic for popular products
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12);
        $categories = Category::where('status', true)->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::with(['images', 'category'])
            ->where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        // Get related products from same category
        $relatedProducts = Product::with('primaryImage')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', true)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        // Convert customization options to array
        $product->customization_options_array = $product->customization_options_array;

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function giftProducts()
    {
        $products = Product::with('primaryImage', 'category')
            ->where('is_giftable', true)
            ->where('status', true)
            ->paginate(12);

        return view('products.gifts', compact('products'));
    }
}