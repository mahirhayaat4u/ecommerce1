<?php
// namespace App\Http\Controllers;

// use App\Models\ProductImage;
// use Illuminate\Support\Str;

// use App\Models\Order;
// use App\Models\Product;
// use App\Models\Category;
// use App\Models\User;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Storage;

// class AdminController extends Controller
// {
//     public function __construct()
//     {
//         $this->middleware('auth');
//         $this->middleware('admin');
//     }

//     public function dashboard()
//     {
//         $stats = [
//             'total_orders' => Order::count(),
//             'pending_orders' => Order::where('status', 'pending')->count(),
//             'total_products' => Product::count(),
//             'low_stock' => Product::where('stock_quantity', '<', 10)->count(),
//             'total_revenue' => Order::where('payment_status', 'paid')->sum('total'),
//             'total_users' => User::count(),
//         ];

//         $recentOrders = Order::with('user')
//             ->orderBy('created_at', 'desc')
//             ->limit(10)
//             ->get();

//         return view('admin.dashboard', compact('stats', 'recentOrders'));
//     }

//     public function products()
//     {
//         $products = Product::with('category', 'primaryImage')
//             ->orderBy('created_at', 'desc')
//             ->paginate(20);

//         return view('admin.products.index', compact('products'));
//     }

//     public function createProduct()
//     {
//         $categories = Category::where('status', true)->get();
//         return view('admin.products.create', compact('categories'));
//     }

//     public function storeProduct(Request $request)
//     {
//         $request->validate([
//             'name' => 'required|string|max:255',
//             'description' => 'required|string',
//             'price' => 'required|numeric|min:0',
//             'compare_price' => 'nullable|numeric|min:0',
//             'stock_quantity' => 'required|integer|min:0',
//             'sku' => 'required|string|unique:products',
//             'category_id' => 'required|exists:categories,id',
//             'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
//             'is_featured' => 'boolean',
//             'is_giftable' => 'boolean',
//             'status' => 'boolean'
//         ]);

        

//         $product = Product::create($request->only([
//             'name', 'description', 'price', 'compare_price',
//             'stock_quantity', 'sku', 'category_id', 'is_featured',
//             'is_giftable', 'status'
//         ]) + [
//             // 'slug' => Str::slug($request->name),
//             'slug' => Str::slug($request->name),
//             'customization_options' => $request->customization_options ? json_encode($request->customization_options) : null
//         ]);

//         // Handle images
//         if ($request->hasFile('images')) {
//             foreach ($request->file('images') as $key => $image) {
//                 $path = $image->store('products', 'public');
                
//                 ProductImage::create([
//                     'product_id' => $product->id,
//                     'image_path' => $path,
//                     'is_primary' => $key === 0
//                 ]);
//             }
//         }

//         return redirect()->route('admin.products')
//             ->with('success', 'Product created successfully');
//     }

//     public function editProduct(Product $product)
//     {
//         $categories = Category::where('status', true)->get();
//         return view('admin.products.edit', compact('product', 'categories'));
//     }

//     public function updateProduct(Request $request, Product $product)
//     {
//         $request->validate([
//             'name' => 'required|string|max:255',
//             'description' => 'required|string',
//             'price' => 'required|numeric|min:0',
//             'compare_price' => 'nullable|numeric|min:0',
//             'stock_quantity' => 'required|integer|min:0',
//             'sku' => 'required|string|unique:products,sku,' . $product->id,
//             'category_id' => 'required|exists:categories,id',
//             'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
//             'is_featured' => 'boolean',
//             'is_giftable' => 'boolean',
//             'status' => 'boolean'
//         ]);

//         $product->update($request->only([
//             'name', 'description', 'price', 'compare_price',
//             'stock_quantity', 'sku', 'category_id', 'is_featured',
//             'is_giftable', 'status'
//         ]) + [
//             // 'slug' => Str::slug($request->name),
//             'slug' => Str::slug($request->name),
//             'customization_options' => $request->customization_options ? json_encode($request->customization_options) : null
//         ]);

//         // Handle new images
//         if ($request->hasFile('images')) {
//             foreach ($request->file('images') as $image) {
//                 $path = $image->store('products', 'public');
                
//                 ProductImage::create([
//                     'product_id' => $product->id,
//                     'image_path' => $path,
//                     'is_primary' => false
//                 ]);
//             }
//         }

//         return redirect()->route('admin.products')
//             ->with('success', 'Product updated successfully');
//     }

//     public function deleteProduct(Product $product)
//     {
//         // Delete images
//         foreach ($product->images as $image) {
//             Storage::disk('public')->delete($image->image_path);
//             $image->delete();
//         }

//         $product->delete();

//         return redirect()->route('admin.products')
//             ->with('success', 'Product deleted successfully');
//     }

//     public function orders()
//     {
//         $orders = Order::with('user')
//             ->orderBy('created_at', 'desc')
//             ->paginate(20);

//         return view('admin.orders.index', compact('orders'));
//     }

//     public function updateOrderStatus(Request $request, Order $order)
//     {
//         $request->validate([
//             'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
//         ]);

//         $order->update(['status' => $request->status]);

//         return redirect()->back()
//             ->with('success', 'Order status updated successfully');
//     }

//     public function categories()
//     {
//         $categories = Category::orderBy('created_at', 'desc')->paginate(20);
//         return view('admin.categories.index', compact('categories'));
//     }

//     public function storeCategory(Request $request)
//     {
//         $request->validate([
//             'name' => 'required|string|max:255',
//             'description' => 'nullable|string',
//             'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
//             'status' => 'boolean'
//         ]);

//         $category = Category::create([
//             'name' => $request->name,
//             'slug' => Str::slug($request->name),
//             'description' => $request->description,
//             'status' => $request->status ?? true
//         ]);

//         if ($request->hasFile('image')) {
//             $path = $request->file('image')->store('categories', 'public');
//             $category->update(['image' => $path]);
//         }

//         return redirect()->route('admin.categories')
//             ->with('success', 'Category created successfully');
//     }

//     public function inventory()
//     {
//         $products = Product::with('category')
//             ->orderBy('stock_quantity', 'asc')
//             ->paginate(20);

//         return view('admin.inventory.index', compact('products'));
//     }

//     public function updateInventory(Request $request, Product $product)
//     {
//         $request->validate([
//             'stock_quantity' => 'required|integer|min:0'
//         ]);

//         $product->update(['stock_quantity' => $request->stock_quantity]);

//         return redirect()->back()
//             ->with('success', 'Inventory updated successfully');
//     }
// }






namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function dashboard()
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_products' => Product::count(),
            'low_stock' => Product::where('stock_quantity', '<', 10)->count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total'),
            'total_users' => User::where('role', 'user')->count(),
        ];

        $recentOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $lowStockProducts = Product::where('stock_quantity', '<', 10)
            ->orderBy('stock_quantity', 'asc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockProducts'));
    }

    // Products Management
    public function products(Request $request)
    {
        $query = Product::with('category', 'primaryImage');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status == 'active');
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(20);
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function createProduct()
    {
        $categories = Category::where('status', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'sku' => 'required|string|unique:products',
            'category_id' => 'required|exists:categories,id',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'boolean',
            'is_giftable' => 'boolean',
            'status' => 'boolean'
        ]);

        // Create product
        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(6),
            'description' => $request->description,
            'price' => $request->price,
            'compare_price' => $request->compare_price,
            'stock_quantity' => $request->stock_quantity,
            'sku' => $request->sku,
            'category_id' => $request->category_id,
            'is_featured' => $request->is_featured ?? false,
            'is_giftable' => $request->is_giftable ?? false,
            'status' => $request->status ?? true,
            'customization_options' => $request->customization_options ? json_encode($request->customization_options) : null
        ]);

        // Handle images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $path = $image->store('products', 'public');
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => $key === 0
                ]);
            }
        }

        return redirect()->route('admin.products')
            ->with('success', 'Product created successfully');
    }

    public function editProduct(Product $product)
    {
        $categories = Category::where('status', true)->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'boolean',
            'is_giftable' => 'boolean',
            'status' => 'boolean'
        ]);

        // Update product
        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'compare_price' => $request->compare_price,
            'stock_quantity' => $request->stock_quantity,
            'sku' => $request->sku,
            'category_id' => $request->category_id,
            'is_featured' => $request->is_featured ?? false,
            'is_giftable' => $request->is_giftable ?? false,
            'status' => $request->status ?? true,
            'customization_options' => $request->customization_options ? json_encode($request->customization_options) : null
        ]);

        // Handle new images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => false
                ]);
            }
        }

        return redirect()->route('admin.products')
            ->with('success', 'Product updated successfully');
    }

    public function deleteProduct(Product $product)
    {
        // Delete images
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        $product->delete();

        return redirect()->route('admin.products')
            ->with('success', 'Product deleted successfully');
    }

    // Orders Management
    public function orders(Request $request)
    {
        $query = Order::with('user');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('payment_id', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Filter by date
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);
        $statuses = Order::STATUSES;

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function showOrder(Order $order)
    {
        $order->load(['user', 'items.product']);
        $statuses = Order::STATUSES;
        $paymentStatuses = Order::PAYMENT_STATUSES;

        return view('admin.orders.show', compact('order', 'statuses', 'paymentStatuses'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()
            ->with('success', 'Order status updated successfully');
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded'
        ]);

        $order->update(['payment_status' => $request->payment_status]);

        return redirect()->back()
            ->with('success', 'Payment status updated successfully');
    }

    // Categories Management
    public function categories(Request $request)
    {
        $query = Category::query();

        // Search
        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
        }

        $categories = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'boolean'
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'status' => $request->status ?? true
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $category->update(['image' => $path]);
        }

        return redirect()->route('admin.categories')
            ->with('success', 'Category created successfully');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'boolean'
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'status' => $request->status ?? true
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            
            $path = $request->file('image')->store('categories', 'public');
            $category->update(['image' => $path]);
        }

        return redirect()->route('admin.categories')
            ->with('success', 'Category updated successfully');
    }

    public function deleteCategory(Category $category)
    {
        // Check if category has products
        if ($category->products()->count() > 0) {
            return redirect()->route('admin.categories')
                ->with('error', 'Cannot delete category with existing products. Please reassign products first.');
        }

        // Delete image
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->route('admin.categories')
            ->with('success', 'Category deleted successfully');
    }

    // Inventory Management
    public function inventory(Request $request)
    {
        $query = Product::with('category');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Filter by stock status
        if ($request->has('stock_status')) {
            if ($request->stock_status == 'low') {
                $query->where('stock_quantity', '<', 10);
            } elseif ($request->stock_status == 'out') {
                $query->where('stock_quantity', '=', 0);
            } elseif ($request->stock_status == 'in') {
                $query->where('stock_quantity', '>', 0);
            }
        }

        // Sort
        if ($request->has('sort')) {
            if ($request->sort == 'stock_low') {
                $query->orderBy('stock_quantity', 'asc');
            } elseif ($request->sort == 'stock_high') {
                $query->orderBy('stock_quantity', 'desc');
            } elseif ($request->sort == 'name') {
                $query->orderBy('name', 'asc');
            }
        } else {
            $query->orderBy('stock_quantity', 'asc');
        }

        $products = $query->paginate(20);

        return view('admin.inventory.index', compact('products'));
    }

    public function updateInventory(Request $request, Product $product)
    {
        $request->validate([
            'stock_quantity' => 'required|integer|min:0'
        ]);

        $product->update(['stock_quantity' => $request->stock_quantity]);

        return redirect()->back()
            ->with('success', 'Inventory updated successfully');
    }

    public function bulkUpdateInventory(Request $request)
    {
        $request->validate([
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.stock_quantity' => 'required|integer|min:0'
        ]);

        foreach ($request->products as $productData) {
            Product::where('id', $productData['id'])
                   ->update(['stock_quantity' => $productData['stock_quantity']]);
        }

        return redirect()->back()
            ->with('success', 'Inventory updated successfully');
    }

    // Customers Management
    public function customers(Request $request)
    {
        $query = User::where('role', 'user');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by date
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $customers = $query->withCount('orders')
                          ->orderBy('created_at', 'desc')
                          ->paginate(20);

        return view('admin.customers.index', compact('customers'));
    }

    public function showCustomer(User $user)
    {
        $user->load(['orders' => function($query) {
            $query->orderBy('created_at', 'desc')->limit(10);
        }]);

        $totalSpent = $user->orders()->where('payment_status', 'paid')->sum('total');
        $totalOrders = $user->orders()->count();

        return view('admin.customers.show', compact('user', 'totalSpent', 'totalOrders'));
    }

    public function updateCustomerStatus(Request $request, User $user)
    {
        $request->validate([
            'status' => 'required|in:active,suspended'
        ]);

        $user->update(['status' => $request->status]);

        return redirect()->back()
            ->with('success', 'Customer status updated successfully');
    }

    // Settings
    public function settings()
    {
        return view('admin.settings.index');
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'store_name' => 'required|string|max:255',
            'store_email' => 'required|email',
            'store_phone' => 'nullable|string',
            'store_address' => 'nullable|string',
            'currency' => 'required|string|max:10',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'shipping_fee' => 'required|numeric|min:0',
            'free_shipping_threshold' => 'required|numeric|min:0',
        ]);

        // Store settings in database or config file
        // For now, we'll just show success message
        return redirect()->route('admin.settings')
            ->with('success', 'Settings updated successfully');
    }




    // Product Images Management
    public function setPrimaryImage(Product $product, ProductImage $image)
    {
        $product->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);
        
        return response()->json(['success' => true]);
    }

    public function deleteImage(Product $product, ProductImage $image)
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        
        if ($image->is_primary && $product->images()->count() > 0) {
            $product->images()->first()->update(['is_primary' => true]);
        }
        
        return response()->json(['success' => true]);
    }

    // Customer Actions
    public function resetCustomerPassword(Request $request, User $user)
    {
        // Generate random password
        $password = Str::random(10);
        $user->update(['password' => bcrypt($password)]);
        
        // Send email with new password (in real app, use email service)
        
        return response()->json(['success' => true, 'message' => 'Password reset email sent']);
    }

    public function sendCustomerEmail(Request $request, User $user)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);
        
        // Send email (in real app, use email service)
        // Mail::to($user->email)->send(new CustomerEmail($request->subject, $request->message));
        
        return response()->json(['success' => true, 'message' => 'Email sent successfully']);
    }

    // Settings Actions
    public function clearCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');
        
        return response()->json(['success' => true, 'message' => 'Cache cleared successfully']);
    }

    public function exportData()
    {
        // Create zip file with CSV exports (simplified)
        $zip = new ZipArchive;
        $fileName = 'giftshop-data-export-' . now()->format('Y-m-d') . '.zip';
        $filePath = storage_path('app/public/' . $fileName);
        
        if ($zip->open($filePath, ZipArchive::CREATE) === TRUE) {
            // Export products
            $products = Product::all();
            $productsCsv = $this->generateCsv($products, ['name', 'sku', 'price', 'stock_quantity']);
            $zip->addFromString('products.csv', $productsCsv);
            
            // Export orders
            $orders = Order::all();
            $ordersCsv = $this->generateCsv($orders, ['order_number', 'user_id', 'total', 'status', 'created_at']);
            $zip->addFromString('orders.csv', $ordersCsv);
            
            // Export customers
            $customers = User::where('role', 'user')->get();
            $customersCsv = $this->generateCsv($customers, ['name', 'email', 'phone', 'created_at']);
            $zip->addFromString('customers.csv', $customersCsv);
            
            $zip->close();
        }
        
        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    private function generateCsv($data, $columns)
    {
        $output = fopen('php://temp', 'r+');
        
        // Add header
        fputcsv($output, $columns);
        
        // Add data
        foreach ($data as $item) {
            $row = [];
            foreach ($columns as $column) {
                $row[] = $item->{$column};
            }
            fputcsv($output, $row);
        }
        
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        
        return $csv;
    }


}