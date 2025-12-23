<?php
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\ProductController;
// use App\Http\Controllers\CartController;
// use App\Http\Controllers\OrderController;
// use App\Http\Controllers\AdminController;

// // Remove or comment out this line
// // Auth::routes();

// // Define only needed routes manually
// use App\Http\Controllers\Auth\LoginController;
// use App\Http\Controllers\Auth\RegisterController;

// // Authentication routes (Laravel Breeze/UI)
// // Auth::routes();

// // Home page
// Route::get('/', function () {
//     return view('home');
// })->name('home');

// // Product routes
// Route::get('/shop', [ProductController::class, 'index'])->name('products.index');
// Route::get('/gifts', [ProductController::class, 'giftProducts'])->name('products.gifts');
// Route::get('/product/{product}', [ProductController::class, 'show'])->name('products.show');

// // Cart routes
// Route::middleware('auth')->group(function () {
//     Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
//     Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
//     Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
//     Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
//     Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
//     Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
// });

// // Checkout routes
// Route::middleware('auth')->group(function () {
//     Route::get('/checkout', [OrderController::class, 'create'])->name('checkout.create');
//     Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
// });

// // Order routes
// Route::middleware('auth')->group(function () {
//     Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
//     Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
//     Route::put('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
// });

// // Profile routes
// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [UserController::class, 'profile'])->name('profile');
//     Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
// });

// // Admin routes
// Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
//     Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
//     // Product management
//     Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
//     Route::get('/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
//     Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
//     Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
//     Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
//     Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    
//     // Order management
//     Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
//     Route::put('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.update-status');
    
//     // Category management
//     Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
//     Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    
//     // Inventory management
//     Route::get('/inventory', [AdminController::class, 'inventory'])->name('admin.inventory');
//     Route::put('/inventory/{product}', [AdminController::class, 'updateInventory'])->name('admin.inventory.update');
// });



// // Login
// Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
// Route::post('login', [LoginController::class, 'login']);
// Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// // Register
// Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
// Route::post('register', [RegisterController::class, 'register']);





// use App\Http\Controllers\AuthController;

// use Illuminate\Support\Facades\Route;
// use Illuminate\Support\Facades\Auth;
// use App\Http\Controllers\ProductController;
// use App\Http\Controllers\CartController;
// use App\Http\Controllers\OrderController;
// use App\Http\Controllers\AdminController;
// use App\Http\Controllers\UserController;

// /*
// |--------------------------------------------------------------------------
// | Web Routes
// |--------------------------------------------------------------------------
// */

// // Home page
// Route::get('/', function () {
//     return view('home');
// })->name('home');


// // Authentication routes
// Route::get('/login', function () {
//     return view('auth.login');
// })->name('login');

// Route::post('/login', [AuthController::class, 'login']);

// Route::get('/register', function () {
//     return view('auth.register');
// })->name('register');

// Route::post('/register', [AuthController::class, 'register']);




// Route::post('/logout', function () {
//     Auth::logout();
//     return redirect()->route('home');
// })->name('logout');

// // Product routes
// Route::get('/shop', [ProductController::class, 'index'])->name('products.index');
// Route::get('/gifts', [ProductController::class, 'giftProducts'])->name('products.gifts');
// Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// // Cart routes
// Route::middleware(['auth'])->group(function () {
//     Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
//     Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
//     Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
//     Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
//     Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
//     Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
// });

// // Checkout routes
// Route::middleware(['auth'])->group(function () {
//     Route::get('/checkout', [OrderController::class, 'create'])->name('checkout.create');
//     Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
// });

// // Order routes
// Route::middleware(['auth'])->group(function () {
//     Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
//     Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
//     Route::put('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
// });

// // Profile routes
// Route::middleware(['auth'])->group(function () {
//     Route::get('/profile', [UserController::class, 'profile'])->name('profile');
//     Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
// });

// // Admin routes
// Route::middleware(['auth'])->prefix('admin')->group(function () {
//     Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
//     // Product management
//     Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
//     Route::get('/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
//     Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
//     Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
//     Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
//     Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    
//     // Order management
//     Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
//     Route::put('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.update-status');
    
//     // Category management
//     Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
//     Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    
//     // Inventory management
//     Route::get('/inventory', [AdminController::class, 'inventory'])->name('admin.inventory');
//     Route::put('/inventory/{product}', [AdminController::class, 'updateInventory'])->name('admin.inventory.update');
// });








// use Illuminate\Support\Facades\Route;
// use Illuminate\Support\Facades\Auth;
// use App\Http\Controllers\ProductController;
// use App\Http\Controllers\CartController;
// use App\Http\Controllers\OrderController;
// use App\Http\Controllers\AdminController;
// use App\Http\Controllers\UserController;
// use App\Http\Controllers\AuthController;

// /*
// |--------------------------------------------------------------------------
// | Web Routes
// |--------------------------------------------------------------------------
// */

// // Home page
// Route::get('/', function () {
//     return view('home');
// })->name('home');

// // Authentication routes
// Route::get('/login', function () {
//     return view('auth.login');
// })->name('login');

// Route::post('/login', [AuthController::class, 'login']);

// Route::get('/register', function () {
//     return view('auth.register');
// })->name('register');

// Route::post('/register', [AuthController::class, 'register']);

// Route::post('/logout', function () {
//     Auth::logout();
//     return redirect()->route('home');
// })->name('logout');

// // Product routes
// Route::get('/shop', [ProductController::class, 'index'])->name('products.index');
// Route::get('/gifts', [ProductController::class, 'giftProducts'])->name('products.gifts');
// Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// // Cart routes
// Route::middleware(['auth'])->group(function () {
//     Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
//     Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
//     Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
//     Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
//     Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
//     Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
// });

// // Checkout routes
// Route::middleware(['auth'])->group(function () {
//     Route::get('/checkout', [OrderController::class, 'create'])->name('checkout.create');
//     Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
// });

// // Order routes
// Route::middleware(['auth'])->group(function () {
//     Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
//     Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
//     Route::put('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
// });

// // Profile routes
// Route::middleware(['auth'])->group(function () {
//     Route::get('/profile', [UserController::class, 'profile'])->name('profile');
//     Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
// });

// // Admin routes
// Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
//     // Dashboard
//     Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
//     // Products management
//     Route::get('/products', [AdminController::class, 'products'])->name('products');
//     Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
//     Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
//     Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
//     Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
//     Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('products.delete');
    
//     // Categories management
//     Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
//     Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
//     Route::get('/categories/{category}/edit', [AdminController::class, 'editCategory'])->name('categories.edit');
//     Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
//     Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
    
//     // Orders management
//     Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
//     Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('orders.show');
//     Route::put('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update-status');
//     Route::put('/orders/{order}/payment-status', [AdminController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');
    
//     // Inventory management
//     Route::get('/inventory', [AdminController::class, 'inventory'])->name('inventory');
//     Route::put('/inventory/{product}', [AdminController::class, 'updateInventory'])->name('inventory.update');
//     Route::put('/inventory/bulk-update', [AdminController::class, 'bulkUpdateInventory'])->name('inventory.bulk-update');
    
//     // Customers management
//     Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
//     Route::get('/customers/{user}', [AdminController::class, 'showCustomer'])->name('customers.show');
//     Route::put('/customers/{user}/status', [AdminController::class, 'updateCustomerStatus'])->name('customers.update-status');
    
//     // Settings
//     Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
//     Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
// });



// // AJAX routes for admin
// Route::middleware(['auth', 'admin'])->prefix('admin/ajax')->name('admin.ajax.')->group(function () {
//     Route::get('/categories/{category}', function ($category) {
//         $category = \App\Models\Category::findOrFail($category);
//         return response()->json([
//             'id' => $category->id,
//             'name' => $category->name,
//             'description' => $category->description,
//             'status' => $category->status,
//             'image_url' => $category->image ? Storage::url($category->image) : null
//         ]);
//     })->name('categories.get');
// });





// // AJAX routes for product images
// Route::middleware(['auth', 'admin'])->prefix('admin/products/{product}/images')->group(function () {
//     Route::post('/{image}/set-primary', function (Product $product, ProductImage $image) {
//         // Set all images as non-primary
//         $product->images()->update(['is_primary' => false]);
        
//         // Set selected image as primary
//         $image->update(['is_primary' => true]);
        
//         return response()->json(['success' => true]);
//     });
    
//     Route::delete('/{image}', function (Product $product, ProductImage $image) {
//         // Delete file from storage
//         Storage::disk('public')->delete($image->image_path);
        
//         // Delete from database
//         $image->delete();
        
//         // If this was the primary image, set another as primary
//         if ($image->is_primary && $product->images()->count() > 0) {
//             $product->images()->first()->update(['is_primary' => true]);
//         }
        
//         return response()->json(['success' => true]);
//     });
// });

// // API route for stock
// Route::get('/api/products/{product}/stock', function (Product $product) {
//     return response()->json(['stock_quantity' => $product->stock_quantity]);
// });




// // Product images
// Route::post('/products/{product}/images/{image}/set-primary', [AdminController::class, 'setPrimaryImage']);
// Route::delete('/products/{product}/images/{image}', [AdminController::class, 'deleteImage']);

// // Customer actions
// Route::post('/customers/{user}/reset-password', [AdminController::class, 'resetCustomerPassword']);
// Route::post('/customers/{user}/send-email', [AdminController::class, 'sendCustomerEmail']);

// // Settings actions
// Route::post('/settings/clear-cache', [AdminController::class, 'clearCache']);
// Route::post('/settings/export-data', [AdminController::class, 'exportData']);









use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication routes (Manual - without laravel/ui)
Route::middleware('guest')->group(function () {
    // Login routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Register routes
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    // Forgot password routes
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    
    // Reset password routes
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Logout route (accessible only when authenticated)
Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])->name('logout');

// Product routes (public)
Route::get('/shop', [ProductController::class, 'index'])->name('products.index');
Route::get('/gifts', [ProductController::class, 'giftProducts'])->name('products.gifts');
Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// About page
Route::get('/about', function () {
    return view('about');
})->name('about');

// Contact page
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Cart routes
// These routes work for both guests (session) and logged-in users (database)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::get('/cart/modal-data', [CartController::class, 'modalData'])->name('cart.modal-data');
Route::delete('/cart/session/{productId}', [CartController::class, 'removeSessionItem'])->name('cart.remove.session');
Route::put('/cart/session/{productId}/update', [CartController::class, 'updateSessionItem'])->name('cart.update.session');

// These cart routes require authentication
Route::middleware(['auth'])->group(function () {
    Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
});

// Checkout routes (authenticated users only)
Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [OrderController::class, 'create'])->name('checkout.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
});

// Order routes (authenticated users only)
Route::middleware(['auth'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

// Profile routes (authenticated users only)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
});

// Admin routes (authenticated admin users only)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Products management
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('products.delete');
    
    // Product images
    Route::post('/products/{product}/images/{image}/set-primary', [AdminController::class, 'setPrimaryImage']);
    Route::delete('/products/{product}/images/{image}', [AdminController::class, 'deleteImage']);
    
    // Categories management
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::get('/categories/{category}/edit', [AdminController::class, 'editCategory'])->name('categories.edit');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
    
    // Orders management
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('orders.show');
    Route::put('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update-status');
    Route::put('/orders/{order}/payment-status', [AdminController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');
    
    // Inventory management
    Route::get('/inventory', [AdminController::class, 'inventory'])->name('inventory');
    Route::put('/inventory/{product}', [AdminController::class, 'updateInventory'])->name('inventory.update');
    Route::put('/inventory/bulk-update', [AdminController::class, 'bulkUpdateInventory'])->name('inventory.bulk-update');
    
    // Customers management
    Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
    Route::get('/customers/{user}', [AdminController::class, 'showCustomer'])->name('customers.show');
    Route::put('/customers/{user}/status', [AdminController::class, 'updateCustomerStatus'])->name('customers.update-status');
    Route::post('/customers/{user}/reset-password', [AdminController::class, 'resetCustomerPassword']);
    Route::post('/customers/{user}/send-email', [AdminController::class, 'sendCustomerEmail']);
    
    // Settings
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    Route::post('/settings/clear-cache', [AdminController::class, 'clearCache']);
    Route::post('/settings/export-data', [AdminController::class, 'exportData']);
});

// AJAX routes
Route::get('/api/products/{product}/stock', function (Product $product) {
    return response()->json(['stock_quantity' => $product->stock_quantity]);
});