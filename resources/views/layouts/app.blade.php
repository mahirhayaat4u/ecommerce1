<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GiftShop - Customized Gifting Products')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Animate On Scroll Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-shadow {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .hover-scale {
            transition: transform 0.3s ease;
        }
        .hover-scale:hover {
            transform: translateY(-5px);
        }
        .category-btn {
            transition: all 0.3s ease;
        }
        .category-btn:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f9fafb] ">
    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 px-10 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-3 gap-4">
                <!-- Left Section: Hamburger + Logo + Search -->
                <div class="flex items-center gap-4 flex-grow">
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-button" class="text-gray-700 hover:text-gray-900 transition-colors">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <!-- Logo -->
                    <a href="{{ route('home') }}" class="flex items-center flex-shrink-0">
                        <img src="{{ asset('assets/lgo file giftswale.jpg') }}" alt="GiftsWale" class="h-14 w-auto">
                    </a>

                    <!-- Search Bar (Click to open modal) -->
                    <div class="flex-grow max-w-2xl hidden md:block">
                        <button id="open-search-modal" class="relative w-full text-left">
                            <i class="fas fa-search absolute left-4 top-4 -translate-y-1/2 text-gray-400"></i>
                            <div class="w-full pl-12 pr-4 py-3 bg-gray-100 border-0 rounded-lg text-gray-500 cursor-pointer hover:bg-gray-200 transition-colors">
                                Search 100+ customized gift products
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Right Section: User + Divider + Cart -->
                <div class="flex items-center gap-3">
                    <!-- User Icon -->
                    @auth
                        <div class="relative group">
                            <button class="flex items-center text-gray-700 hover:text-gray-900 transition-colors p-2">
                                <i class="fas fa-user text-xl"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 hidden group-hover:block z-50 border border-gray-100">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('profile') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 text-sm">
                                    <i class="fas fa-user mr-2 text-gray-400"></i>Profile
                                </a>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 text-sm">
                                    <i class="fas fa-shopping-bag mr-2 text-gray-400"></i>My Orders
                                </a>
                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 text-sm">
                                        <i class="fas fa-tachometer-alt mr-2 text-gray-400"></i>Admin Dashboard
                                    </a>
                                @endif
                                <hr class="my-1 border-gray-100">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-50 text-sm">
                                        <i class="fas fa-sign-out-alt mr-2 text-gray-400"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="relative">
                            <button id="guest-user-menu-btn" class="flex items-center text-gray-700 hover:text-gray-900 transition-colors p-2">
                                <i class="fas fa-user text-xl"></i>
                            </button>
                            <div id="guest-user-menu" class="absolute right-0 mt-2 w-72 bg-white rounded-xl shadow-xl p-6 hidden z-50 border border-gray-100">
                                <!-- Sign In Button -->
                                <a href="{{ route('login') }}" class="block w-full bg-gray-600 text-white text-center py-3 rounded-lg font-bold hover:bg-gray-700 transition-colors mb-4 shadow-sm">
                                    Sign In
                                </a>
                                
                                <div class="relative flex py-2 items-center mb-4">
                                    <div class="flex-grow border-t border-gray-200"></div>
                                </div>
                                
                                <p class="text-xs text-black font-bold mb-4 uppercase tracking-wider">DON'T HAVE AN ACCOUNT YET?</p>
                                
                                <!-- Create Account Button -->
                                <a href="{{ route('register') }}" class="block w-full border-2 border-gray-800 text-gray-900 text-center py-2.5 rounded-lg font-bold hover:bg-gray-50 transition-colors">
                                    Create Account
                                </a>
                            </div>
                        </div>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const guestBtn = document.getElementById('guest-user-menu-btn');
                                const guestMenu = document.getElementById('guest-user-menu');
                                
                                if(guestBtn && guestMenu) {
                                    guestBtn.addEventListener('click', function(e) {
                                        e.stopPropagation();
                                        guestMenu.classList.toggle('hidden');
                                    });
                                    
                                    document.addEventListener('click', function(e) {
                                        if (!guestMenu.contains(e.target) && !guestBtn.contains(e.target)) {
                                            guestMenu.classList.add('hidden');
                                        }
                                    });
                                }
                            });
                        </script>
                    @endauth

                    <!-- Divider -->
                    <div class="h-6 w-px bg-gray-300"></div>

                    <!-- Cart Icon -->
                    <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-gray-900 transition-colors p-2">
                        <i class="fas fa-shopping-bag text-xl"></i>
                        @auth
                            <span id="cart-count" class="absolute -top-1 -right-1 bg-purple-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-medium">
                                {{ Auth::user()->cartItems()->sum('quantity') }}
                            </span>
                        @endauth
                    </a>
                </div>
            </div>

            <!-- Mobile Search Bar -->
            <div class="md:hidden pb-3">
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Search products..." 
                           class="w-full pl-12 pr-4 py-3 bg-gray-100 border-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:bg-white text-gray-700 placeholder-gray-500">
                </div>
            </div>
        </div>

        <!-- Mobile Menu (Slide-in Drawer) -->
        <div id="mobile-menu" class="fixed inset-0 z-50 pointer-events-none">
            <!-- Overlay -->
            <div id="mobile-menu-overlay" class="absolute inset-0 bg-black bg-opacity-0 transition-all duration-300 ease-out"></div>
            
            <!-- Drawer -->
            <div id="mobile-menu-drawer" class="absolute left-0 top-0 h-full w-96 bg-white shadow-xl transform -translate-x-full transition-transform duration-300 ease-out">
                <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                    <img src="{{ asset('assets/lgo file giftswale.jpg') }}" alt="GiftsWale" class="h-8 w-auto">
                    <button id="close-mobile-menu" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="py-4">
                    <a href="{{ route('home') }}" class="block px-6 py-3 text-gray-700 hover:bg-gray-50 font-medium">
                        <i class="fas fa-home mr-3 text-gray-400"></i>Home
                    </a>
                    <a href="{{ route('products.index') }}" class="block px-6 py-3 text-gray-700 hover:bg-gray-50 font-medium">
                        <i class="fas fa-store mr-3 text-gray-400"></i>Shop
                    </a>
                    <a href="{{ route('products.gifts') }}" class="block px-6 py-3 text-gray-700 hover:bg-gray-50 font-medium">
                        <i class="fas fa-gift mr-3 text-gray-400"></i>Gift Ideas
                    </a>
                    <a href="#" class="block px-6 py-3 text-gray-700 hover:bg-gray-50 font-medium">
                        <i class="fas fa-magic mr-3 text-gray-400"></i>Custom Gifts
                    </a>
                    <a href="{{ route('contact') }}" class="block px-6 py-3 text-gray-700 hover:bg-gray-50 font-medium">
                        <i class="fas fa-envelope mr-3 text-gray-400"></i>Contact
                    </a>
                    <a href="{{ route('about') }}" class="block px-6 py-3 text-gray-700 hover:bg-gray-50 font-medium">
                        <i class="fas fa-info mr-3 text-gray-400"></i>About
                    </a>
                    @guest
                        <hr class="my-2 border-gray-100">
                        <a href="{{ route('login') }}" class="block px-6 py-3 text-gray-700 hover:bg-gray-50 font-medium">
                            <i class="fas fa-sign-in-alt mr-3 text-gray-400"></i>Login
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Search Modal -->
    <div id="search-modal" class="hidden fixed inset-0 z-50">
        <!-- Overlay -->
        <div id="search-modal-overlay" class="absolute inset-0 bg-black bg-opacity-0 transition-all duration-300"></div>
        
        <!-- Modal Content - Expands from search bar -->
        <div class="absolute bg-white shadow-2xl rounded-2xl transition-all duration-300 ease-out overflow-y-auto"
             id="search-modal-content"
             style="top: 12px; left: 50%; transform: translateX(-50%); width: 500px; max-height: 60px; opacity: 0;">
            <!-- Search Input -->
            <div class="p-4 border-b border-gray-100">
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-lg"></i>
                    <input type="text" id="search-input" placeholder="Search products..." 
                           class="w-full pl-12 pr-12 py-3 text-base bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 text-gray-700 placeholder-gray-400">
                    <button id="close-search-modal" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>
            
            <!-- Search Content -->
            <div class="p-8 max-w-6xl mx-auto">
                <div class="flex gap-12">
                    <!-- Popular Searches -->
                    <div class="w-1/4">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">Popular Searches</h3>
                        <ul class="space-y-3">
                            <li><a href="{{ route('products.index') }}?category=personalized" class="text-gray-700 hover:text-purple-600 transition-colors">Personalized Gifts</a></li>
                            <li><a href="{{ route('products.index') }}?category=mugs" class="text-gray-700 hover:text-purple-600 transition-colors">Custom Mugs</a></li>
                            <li><a href="{{ route('products.index') }}?category=frames" class="text-gray-700 hover:text-purple-600 transition-colors">Photo Frames</a></li>
                            <li><a href="{{ route('products.index') }}?category=gifts" class="text-gray-700 hover:text-purple-600 transition-colors">Gift Boxes</a></li>
                        </ul>
                    </div>
                    
                    <!-- Popular Products Carousel -->
                    <div class="w-3/4">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">Popular Products</h3>
                        
                        <!-- Carousel Container -->
                        <div class="relative overflow-hidden group" id="search-carousel">
                            <div class="flex transition-transform duration-300 ease-out" id="search-carousel-track">
                                @php
                                    $popularProducts = \App\Models\Product::with('primaryImage')
                                        ->where('status', true)
                                        ->orderBy('created_at', 'desc')
                                        ->limit(8)
                                        ->get();
                                    $productChunks = $popularProducts->chunk(4);
                                @endphp
                                
                                @foreach($productChunks as $chunkIndex => $chunk)
                                <div class="flex-shrink-0 w-full grid grid-cols-4 gap-4">
                                    @foreach($chunk as $product)
                                    <a href="{{ route('products.show', $product->slug) }}" class="group">
                                        <div class="bg-gray-100 rounded-xl overflow-hidden h-40 mb-2">
                                            <img src="{{ $product->primaryImage?->image_url ?? asset('images/default-product.png') }}" 
                                                 alt="{{ $product->name }}" 
                                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                        </div>
                                        <p class="font-medium text-sm text-gray-900">{{ Str::limit($product->name, 20) }}</p>
                                        <p class="text-gray-500 text-sm">${{ number_format($product->price, 2) }}</p>
                                    </a>
                                    @endforeach
                                </div>
                                @endforeach
                            </div>
                            
                            <!-- Arrow Navigation -->
                            <button id="carousel-prev" class="absolute left-0 top-16 -translate-y-1/2 -translate-x-4 w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-gray-100 transition-all z-10 opacity-0 group-hover:opacity-100">
                                <i class="fas fa-chevron-left text-gray-600"></i>
                            </button>
                            <button id="carousel-next" class="absolute right-0 top-16 -translate-y-1/2 translate-x-4 w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-gray-100 transition-all z-10 opacity-0 group-hover:opacity-100">
                                <i class="fas fa-chevron-right text-gray-600"></i>
                            </button>
                        </div>
                        
                        <!-- Pagination Dots -->
                        <div class="flex justify-center gap-2 mt-6" id="search-carousel-dots">
                            @foreach($productChunks as $index => $chunk)
                            <button class="carousel-dot w-2 h-2 rounded-full transition-colors {{ $index === 0 ? 'bg-gray-900' : 'bg-gray-300' }}" 
                                    data-index="{{ $index }}"></button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 px-10">
        <!-- Main Footer Content -->
        <div class="container mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-8">
                <!-- Logo & About -->
                <div class="lg:col-span-2">
                    <a href="{{ route('home') }}" class="inline-block mb-4">
                        <img src="{{ asset('assets/lgo file giftswale.jpg') }}" alt="GiftsWale" class="h-20 w-auto">
                    </a>
                    <p class="text-gray-500 text-base leading-relaxed max-w-xs">
                        Your one-stop destination for customized gifting products. Find everything you need to enhance your gifting experience.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-base font-semibold text-gray-900 uppercase tracking-wider mb-4">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-500 hover:text-purple-600 text-base transition-colors">About Us</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-purple-600 text-base transition-colors">Contact</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-purple-600 text-base transition-colors">Careers</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-purple-600 text-base transition-colors">Blog</a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div>
                    <h4 class="text-base font-semibold text-gray-900 uppercase tracking-wider mb-4">Services</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-500 hover:text-purple-600 text-base transition-colors">Help Center</a></li>
                        <li><a href="{{ route('orders.index') }}" class="text-gray-500 hover:text-purple-600 text-base transition-colors">Track Order</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-purple-600 text-base transition-colors">Returns & Refunds</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-purple-600 text-base transition-colors">Shipping Info</a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="lg:col-span-2">
                    <h4 class="text-base font-semibold text-gray-900 uppercase tracking-wider mb-4">Subscribe to Our Newsletter</h4>
                    <p class="text-gray-500 text-base mb-4">
                        Stay updated on the latest products, trends, and exclusive offers. Never miss out on exciting news.
                    </p>
                    <form class="space-y-3">
                        <input type="email" placeholder="Enter Your Email" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-base text-gray-900 placeholder-gray-400">
                        <button type="submit" class="w-full bg-gray-900 text-white py-3 px-6 rounded-md hover:bg-gray-800 transition-colors text-base font-medium">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-gray-200">
            <div class="container mx-auto px-6 py-6">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <!-- Social Icons -->
                    <div class="flex items-center space-x-4">
                        <a href="#" class="text-gray-600 hover:text-gray-900 transition-colors">
                            <i class="fab fa-x-twitter text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-600 hover:text-gray-900 transition-colors">
                            <i class="fab fa-facebook text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-600 hover:text-gray-900 transition-colors">
                            <i class="fab fa-pinterest text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-600 hover:text-gray-900 transition-colors">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                    </div>

                    <!-- Payment Icons -->
                    <div class="flex items-center space-x-3">
                        <span class="text-gray-400 text-sm">
                            <i class="fab fa-cc-visa text-2xl"></i>
                        </span>
                        <span class="text-gray-400 text-sm">
                            <i class="fab fa-cc-mastercard text-2xl"></i>
                        </span>
                        <span class="text-gray-400 text-sm">
                            <i class="fab fa-cc-amex text-2xl"></i>
                        </span>
                        <span class="text-gray-400 text-sm">
                            <i class="fab fa-cc-paypal text-2xl"></i>
                        </span>
                        <span class="text-gray-400 text-sm">
                            <i class="fab fa-cc-discover text-2xl"></i>
                        </span>
                    </div>

                    <!-- Country/Language (optional, decorative) -->
                    <div class="flex items-center space-x-2 text-gray-500 text-base">
                        <span>India (INR ₹)</span>
                        <span class="text-gray-300">|</span>
                        <span>English</span>
                    </div>
                </div>

                <!-- Copyright & Policy Links -->
                <div class="flex flex-col md:flex-row justify-between items-center mt-6 pt-6 border-t border-gray-100 gap-4">
                    <p class="text-gray-400 text-base">
                        &copy; {{ date('Y') }} GiftShop. All rights reserved.
                    </p>
                    <div class="flex items-center space-x-4 text-base">
                        <a href="#" class="text-gray-500 hover:text-gray-700 underline transition-colors">Privacy Policy</a>
                        <a href="#" class="text-gray-500 hover:text-gray-700 underline transition-colors">Refund Policy</a>
                        <a href="#" class="text-gray-500 hover:text-gray-700 underline transition-colors">Terms Of Service</a>
                        <a href="#" class="text-gray-500 hover:text-gray-700 underline transition-colors">Shipping Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Cart Modal (Slide-in from Right) -->
    <div id="cart-modal" class="fixed inset-0 z-50 pointer-events-none">
        <!-- Overlay -->
        <div id="cart-modal-overlay" class="absolute inset-0 bg-black bg-opacity-0 transition-all duration-300"></div>
        
        <!-- Modal Panel -->
        <div id="cart-modal-panel" class="absolute right-0 top-0 h-full w-full max-w-md bg-white shadow-2xl transform translate-x-full transition-transform duration-300 ease-out flex flex-col">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <h2 class="text-lg font-bold uppercase tracking-wide">Shopping Cart (<span id="cart-modal-count">0</span>)</h2>
                <button onclick="closeCartModal()" class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors">
                    <i class="fas fa-times text-gray-500 text-xl"></i>
                </button>
            </div>
            
            <!-- Free Shipping Progress -->
            <div class="px-6 py-4 bg-gray-50">
                <p id="cart-modal-shipping-text" class="text-sm font-medium text-gray-800 mb-2">YOU'RE $35.00 AWAY FROM FREE SHIPPING!</p>
                <div class="h-1 bg-gray-200 rounded-full overflow-hidden">
                    <div id="cart-modal-shipping-bar" class="h-full bg-green-500 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>
            </div>
            
            <!-- Cart Items (Scrollable) -->
            <div id="cart-modal-items" class="flex-1 overflow-y-auto p-6">
                <!-- Items will be dynamically inserted here -->
                <div class="text-center py-8 text-gray-500" id="cart-modal-empty">
                    <i class="fas fa-shopping-bag text-4xl mb-3 text-gray-300"></i>
                    <p>Your cart is empty</p>
                </div>
            </div>
            
            <!-- Add Order Note -->
            <div class="px-6 py-3 border-t border-gray-100">
                <button onclick="toggleOrderNote()" class="flex items-center gap-2 text-gray-700 hover:text-gray-900 transition-colors">
                    <i class="far fa-sticky-note"></i>
                    <span class="font-medium">Add Order Note</span>
                </button>
                <div id="order-note-container" class="hidden mt-3">
                    <textarea id="order-note" placeholder="Add a note to your order..." class="w-full p-3 border border-gray-200 rounded-xl resize-none focus:outline-none focus:ring-2 focus:ring-gray-900" rows="2"></textarea>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="p-6 border-t border-gray-100 bg-white">
                <!-- Subtotal -->
                <div class="flex justify-between items-center mb-2">
                    <span class="font-bold uppercase tracking-wide">Subtotal</span>
                    <span id="cart-modal-subtotal" class="font-bold text-lg">$0.00</span>
                </div>
                <p class="text-xs text-gray-500 mb-4">Taxes included. Discounts and <a href="#" class="underline">shipping</a> calculated at checkout.</p>
                
                <!-- Buttons -->
                <div class="flex gap-3">
                    <a href="{{ route('checkout.create') }}" class="flex-1 flex items-center justify-between px-6 py-3 bg-gray-900 text-white rounded-xl font-medium hover:bg-gray-800 transition-colors">
                        <span>Checkout</span>
                        <i class="fas fa-chevron-right"></i>
                    </a>
                    <a href="{{ route('cart.index') }}" class="flex-1 flex items-center justify-between px-6 py-3 border-2 border-gray-900 text-gray-900 rounded-xl font-medium hover:bg-gray-100 transition-colors">
                        <span>View Cart</span>
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- AOS Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 100,
            delay: 0,
        });
        // Mobile Menu Toggle with Slide Animation
        const mobileMenu = $('#mobile-menu');
        const mobileOverlay = $('#mobile-menu-overlay');
        const mobileDrawer = $('#mobile-menu-drawer');
        
        function openMobileMenu() {
            mobileMenu.removeClass('pointer-events-none');
            $('body').addClass('overflow-hidden');
            
            // Trigger animations after a small delay
            setTimeout(() => {
                mobileOverlay.removeClass('bg-opacity-0').addClass('bg-opacity-50');
                mobileDrawer.removeClass('-translate-x-full').addClass('translate-x-0');
            }, 10);
        }
        
        function closeMobileMenu() {
            mobileOverlay.removeClass('bg-opacity-50').addClass('bg-opacity-0');
            mobileDrawer.removeClass('translate-x-0').addClass('-translate-x-full');
            
            // Wait for animation to complete before hiding
            setTimeout(() => {
                mobileMenu.addClass('pointer-events-none');
                $('body').removeClass('overflow-hidden');
            }, 300);
        }
        
        $('#mobile-menu-button').click(openMobileMenu);
        $('#close-mobile-menu, #mobile-menu-overlay').click(closeMobileMenu);

        // Cart count update
        function updateCartCount() {
            $.ajax({
                url: '{{ route("cart.count") }}',
                type: 'GET',
                success: function(response) {
                    $('#cart-count').text(response.count);
                }
            });
        }

        // Notification handler
        @if(session('success'))
            showNotification('{{ session('success') }}', 'success');
        @endif
        @if(session('error'))
            showNotification('{{ session('error') }}', 'error');
        @endif

        function showNotification(message, type) {
            const alert = document.createElement('div');
            alert.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            } text-white`;
            alert.textContent = message;
            document.body.appendChild(alert);
            setTimeout(() => alert.remove(), 3000);
        }

        // Search Modal
        const searchModal = document.getElementById('search-modal');
        const searchModalContent = document.getElementById('search-modal-content');
        const openSearchBtn = document.getElementById('open-search-modal');
        const closeSearchBtn = document.getElementById('close-search-modal');
        const searchOverlay = document.getElementById('search-modal-overlay');
        const searchInput = document.getElementById('search-input');

        function openSearchModal() {
            searchModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Animate expansion
            setTimeout(() => {
                // Fade in overlay
                searchOverlay.classList.remove('bg-opacity-0');
                searchOverlay.classList.add('bg-opacity-50');
                
                // Expand modal width and height
                searchModalContent.style.width = '1000px';
                searchModalContent.style.maxHeight = '80vh';
                searchModalContent.style.opacity = '1';
            }, 10);
            
            setTimeout(() => searchInput.focus(), 300);
        }

        function closeSearchModal() {
            // Fade out overlay
            searchOverlay.classList.remove('bg-opacity-50');
            searchOverlay.classList.add('bg-opacity-0');
            
            // Collapse modal
            searchModalContent.style.width = '500px';
            searchModalContent.style.maxHeight = '60px';
            searchModalContent.style.opacity = '0';
            
            document.body.style.overflow = '';
            
            setTimeout(() => {
                searchModal.classList.add('hidden');
            }, 300);
        }

        if (openSearchBtn) {
            openSearchBtn.addEventListener('click', openSearchModal);
        }

        if (closeSearchBtn) {
            closeSearchBtn.addEventListener('click', closeSearchModal);
        }

        if (searchOverlay) {
            searchOverlay.addEventListener('click', closeSearchModal);
        }

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !searchModal.classList.contains('hidden')) {
                closeSearchModal();
            }
        });

        // Search Modal Carousel
        const carouselTrack = document.getElementById('search-carousel-track');
        const carouselDots = document.querySelectorAll('.carousel-dot');
        let currentSlide = 0;

        carouselDots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                updateCarousel();
            });
        });

        function updateCarousel() {
            if (carouselTrack) {
                carouselTrack.style.transform = `translateX(-${currentSlide * 100}%)`;
            }
            carouselDots.forEach((dot, index) => {
                if (index === currentSlide) {
                    dot.classList.remove('bg-gray-300');
                    dot.classList.add('bg-gray-900');
                } else {
                    dot.classList.remove('bg-gray-900');
                    dot.classList.add('bg-gray-300');
                }
            });
        }

        // Arrow Navigation
        const prevBtn = document.getElementById('carousel-prev');
        const nextBtn = document.getElementById('carousel-next');
        const totalSlides = carouselDots.length;

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                currentSlide = currentSlide > 0 ? currentSlide - 1 : totalSlides - 1;
                updateCarousel();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                currentSlide = currentSlide < totalSlides - 1 ? currentSlide + 1 : 0;
                updateCarousel();
            });
        }

        // Cart Modal Functions
        function openCartModal() {
            const modal = document.getElementById('cart-modal');
            const overlay = document.getElementById('cart-modal-overlay');
            const panel = document.getElementById('cart-modal-panel');
            
            modal.classList.remove('pointer-events-none');
            document.body.style.overflow = 'hidden';
            
            setTimeout(() => {
                overlay.classList.remove('bg-opacity-0');
                overlay.classList.add('bg-opacity-50');
                panel.classList.remove('translate-x-full');
                panel.classList.add('translate-x-0');
            }, 10);
            
            // Refresh cart data
            refreshCartModal();
        }
        
        function closeCartModal() {
            const modal = document.getElementById('cart-modal');
            const overlay = document.getElementById('cart-modal-overlay');
            const panel = document.getElementById('cart-modal-panel');
            
            overlay.classList.remove('bg-opacity-50');
            overlay.classList.add('bg-opacity-0');
            panel.classList.remove('translate-x-0');
            panel.classList.add('translate-x-full');
            
            setTimeout(() => {
                modal.classList.add('pointer-events-none');
                document.body.style.overflow = '';
            }, 300);
        }
        
        // Close cart modal when clicking overlay
        document.getElementById('cart-modal-overlay')?.addEventListener('click', closeCartModal);
        
        // Refresh cart modal data
        function refreshCartModal() {
            fetch('/cart/modal-data', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                updateCartModalUI(data);
            })
            .catch(error => {
                console.error('Error fetching cart:', error);
            });
        }
        
        function updateCartModalUI(data) {
            const itemsContainer = document.getElementById('cart-modal-items');
            const emptyMessage = document.getElementById('cart-modal-empty');
            const countEl = document.getElementById('cart-modal-count');
            const subtotalEl = document.getElementById('cart-modal-subtotal');
            const shippingText = document.getElementById('cart-modal-shipping-text');
            const shippingBar = document.getElementById('cart-modal-shipping-bar');
            
            // Update count and subtotal
            countEl.textContent = data.count || 0;
            subtotalEl.textContent = '$' + (data.subtotal || '0.00');
            
            // Update shipping progress
            const freeShippingThreshold = 35;
            const subtotalNum = parseFloat(data.subtotal) || 0;
            const remaining = Math.max(0, freeShippingThreshold - subtotalNum);
            const progress = Math.min(100, (subtotalNum / freeShippingThreshold) * 100);
            
            shippingBar.style.width = progress + '%';
            
            if (remaining > 0) {
                shippingText.textContent = `YOU'RE $${remaining.toFixed(2)} AWAY FROM FREE SHIPPING!`;
                shippingBar.classList.remove('bg-green-500');
                shippingBar.classList.add('bg-yellow-500');
            } else {
                shippingText.textContent = `🎉 YOU QUALIFY FOR FREE SHIPPING!`;
                shippingBar.classList.remove('bg-yellow-500');
                shippingBar.classList.add('bg-green-500');
            }
            
            // Update header cart count
            const headerCount = document.getElementById('cart-count');
            if (headerCount) {
                headerCount.textContent = data.count || 0;
            }
            
            // Update items list
            if (data.items && data.items.length > 0) {
                emptyMessage.classList.add('hidden');
                
                let itemsHtml = '';
                data.items.forEach(item => {
                    itemsHtml += `
                        <div class="flex gap-4 pb-4 mb-4 border-b border-gray-100">
                            <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                <img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between mb-2">
                                    <h4 class="font-medium text-gray-900">${item.name}</h4>
                                    <span class="font-medium">$${item.price}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center bg-gray-100 rounded-lg">
                                        <button onclick="updateCartModalQuantity(${item.id}, ${item.quantity - 1}, ${item.is_session})" class="w-8 h-8 flex items-center justify-center text-gray-600 hover:text-gray-900">
                                            <i class="fas fa-minus text-xs"></i>
                                        </button>
                                        <span class="w-8 text-center font-medium">${item.quantity}</span>
                                        <button onclick="updateCartModalQuantity(${item.id}, ${item.quantity + 1}, ${item.is_session})" class="w-8 h-8 flex items-center justify-center text-gray-600 hover:text-gray-900">
                                            <i class="fas fa-plus text-xs"></i>
                                        </button>
                                    </div>
                                    <span class="font-medium">$${item.total}</span>
                                </div>
                                <button onclick="removeFromCartModal(${item.id}, ${item.is_session})" class="mt-2 text-gray-400 hover:text-red-500 transition-colors">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                            </div>
                        </div>
                    `;
                });
                itemsContainer.innerHTML = itemsHtml;
            } else {
                emptyMessage.classList.remove('hidden');
                itemsContainer.innerHTML = '';
                itemsContainer.appendChild(emptyMessage);
            }
        }
        
        function updateCartModalQuantity(itemId, newQuantity, isSession) {
            if (newQuantity < 1) {
                removeFromCartModal(itemId, isSession);
                return;
            }
            
            if (isSession) {
                // Session cart update
                fetch(`/cart/session/${itemId}/update`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ quantity: newQuantity })
                }).then(() => refreshCartModal());
            } else {
                // Database cart update
                fetch(`/cart/${itemId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ quantity: newQuantity })
                }).then(() => refreshCartModal());
            }
        }
        
        function removeFromCartModal(itemId, isSession) {
            const url = isSession ? `/cart/session/${itemId}` : `/cart/${itemId}`;
            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(() => refreshCartModal());
        }
        
        function toggleOrderNote() {
            const container = document.getElementById('order-note-container');
            container.classList.toggle('hidden');
        }
        
        // Add to cart with modal
        function addToCartWithModal(productId, quantity = 1) {
            const formData = new FormData();
            formData.append('quantity', quantity);
            formData.append('_token', '{{ csrf_token() }}');
            
            fetch(`/cart/${productId}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                openCartModal();
            })
            .catch(error => {
                console.error('Error:', error);
                openCartModal();
            });
        }
        
        // Quick Add to Cart (alias for product cards)
        function quickAddToCart(productId) {
            addToCartWithModal(productId, 1);
        }
    </script>
    @stack('scripts')
</body>
</html>