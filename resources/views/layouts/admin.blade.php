<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - GiftShop')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            transition: all 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        .sidebar-collapsed {
            width: 70px;
        }
        .sidebar-mobile-hidden {
            transform: translateX(-100%);
        }
        .sidebar-mobile-visible {
            transform: translateX(0);
        }
        .main-content {
            margin-left: 260px;
            transition: all 0.3s ease;
            min-height: 100vh;
        }
        .main-content-expanded {
            margin-left: 70px;
        }
        .main-content-full {
            margin-left: 0;
        }
        .active-menu {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stat-card {
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .table-hover tbody tr:hover {
            background-color: #f9fafb;
        }
        
        /* Mobile specific styles */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
            }
            .sidebar-mobile-visible {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            .main-content-expanded {
                margin-left: 0;
            }
        }
        
        /* Scrollbar styling */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }
        
        /* Overlay for mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }
        .sidebar-overlay-visible {
            display: block;
        }
        
        /* Mobile menu button */
        .mobile-menu-btn {
            display: none;
        }
        @media (max-width: 1024px) {
            .mobile-menu-btn {
                display: flex;
            }
        }
        
        /* Sidebar content container */
        .sidebar-content {
            flex: 1;
            overflow-y: auto;
        }
        
        /* Logout section - normal position */
        .sidebar-logout {
            margin-top: auto;
            padding: 1rem;
            border-top: 1px solid #e5e7eb;
            background: white;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Mobile Overlay -->
    <div id="sidebar-overlay" class="sidebar-overlay" onclick="closeSidebar()"></div>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar bg-white shadow-lg">
        <!-- Sidebar Content (Scrollable) -->
        <div class="sidebar-content">
            <!-- Logo -->
            <div class="p-4 md:p-6 border-b">
                <div class="flex items-center justify-between">
                    <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-purple-600 flex items-center">
                        <i class="fas fa-gift mr-2 text-xl"></i>
                        <span id="logo-text" class="whitespace-nowrap">GiftShop Admin</span>
                    </a>
                    <button id="toggle-sidebar" class="text-gray-600 hover:text-purple-600 md:hidden">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- User Info -->
            <div class="p-4 border-b">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user-cog text-purple-600"></i>
                    </div>
                    <div class="ml-3 overflow-hidden" id="user-info">
                        <div class="font-semibold truncate">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-gray-600 truncate">Administrator</div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="p-4">
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" 
                           class="flex items-center p-3 rounded-lg hover:bg-purple-50 hover:text-purple-600 {{ request()->routeIs('admin.dashboard') ? 'active-menu' : 'text-gray-700' }}">
                            <i class="fas fa-tachometer-alt w-6 flex-shrink-0"></i>
                            <span id="menu-dashboard" class="ml-3 truncate">Dashboard</span>
                        </a>
                    </li>
                    
                    <li class="mt-4">
                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider ml-3 mb-2 truncate" id="menu-store-label">Store Management</div>
                    </li>
                    
                    <li>
                        <a href="{{ route('admin.products') }}" 
                           class="flex items-center p-3 rounded-lg hover:bg-purple-50 hover:text-purple-600 {{ request()->routeIs('admin.products*') ? 'active-menu' : 'text-gray-700' }}">
                            <i class="fas fa-box w-6 flex-shrink-0"></i>
                            <span id="menu-products" class="ml-3 truncate">Products</span>
                            <span class="ml-auto bg-purple-100 text-purple-600 text-xs px-2 py-1 rounded-full flex-shrink-0">
                                {{ App\Models\Product::count() }}
                            </span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="{{ route('admin.categories') }}" 
                           class="flex items-center p-3 rounded-lg hover:bg-purple-50 hover:text-purple-600 {{ request()->routeIs('admin.categories*') ? 'active-menu' : 'text-gray-700' }}">
                            <i class="fas fa-tags w-6 flex-shrink-0"></i>
                            <span id="menu-categories" class="ml-3 truncate">Categories</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="{{ route('admin.inventory') }}" 
                           class="flex items-center p-3 rounded-lg hover:bg-purple-50 hover:text-purple-600 {{ request()->routeIs('admin.inventory*') ? 'active-menu' : 'text-gray-700' }}">
                            <i class="fas fa-boxes w-6 flex-shrink-0"></i>
                            <span id="menu-inventory" class="ml-3 truncate">Inventory</span>
                        </a>
                    </li>
                    
                    <li class="mt-4">
                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider ml-3 mb-2 truncate" id="menu-sales-label">Sales</div>
                    </li>
                    
                    <li>
                        <a href="{{ route('admin.orders') }}" 
                           class="flex items-center p-3 rounded-lg hover:bg-purple-50 hover:text-purple-600 {{ request()->routeIs('admin.orders*') ? 'active-menu' : 'text-gray-700' }}">
                            <i class="fas fa-shopping-bag w-6 flex-shrink-0"></i>
                            <span id="menu-orders" class="ml-3 truncate">Orders</span>
                            <span class="ml-auto bg-yellow-100 text-yellow-600 text-xs px-2 py-1 rounded-full flex-shrink-0">
                                {{ App\Models\Order::where('status', 'pending')->count() }}
                            </span>
                        </a>
                    </li>
                    
                    <li class="mt-4">
                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider ml-3 mb-2 truncate" id="menu-users-label">Users</div>
                    </li>
                    
                    <li>
                        <a href="{{ route('admin.customers') }}" 
                           class="flex items-center p-3 rounded-lg hover:bg-purple-50 hover:text-purple-600 {{ request()->routeIs('admin.customers*') ? 'active-menu' : 'text-gray-700' }}">
                            <i class="fas fa-users w-6 flex-shrink-0"></i>
                            <span id="menu-customers" class="ml-3 truncate">Customers</span>
                            <span class="ml-auto bg-green-100 text-green-600 text-xs px-2 py-1 rounded-full flex-shrink-0">
                                {{ App\Models\User::where('role', 'user')->count() }}
                            </span>
                        </a>
                    </li>
                    
                    <li class="mt-4">
                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider ml-3 mb-2 truncate" id="menu-system-label">System</div>
                    </li>
                    
                    <li>
                        <a href="{{ route('admin.settings') }}" 
                           class="flex items-center p-3 rounded-lg hover:bg-purple-50 hover:text-purple-600 {{ request()->routeIs('admin.settings*') ? 'active-menu' : 'text-gray-700' }}">
                            <i class="fas fa-cog w-6 flex-shrink-0"></i>
                            <span id="menu-settings" class="ml-3 truncate">Settings</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Logout Section (Always at bottom) -->
        <div class="sidebar-logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="flex items-center w-full p-3 text-gray-700 rounded-lg hover:bg-red-50 hover:text-red-600 transition-colors">
                    <i class="fas fa-sign-out-alt w-6 flex-shrink-0"></i>
                    <span id="menu-logout" class="ml-3 truncate">Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div id="main-content" class="main-content">
        <!-- Top Navigation -->
        <nav class="bg-white shadow-sm border-b sticky top-0 z-50">
            <div class="px-4 md:px-6 py-3 md:py-4">
                <div class="flex items-center justify-between">
                    <!-- Left Side: Menu Button and Breadcrumb -->
                    <div class="flex items-center">
                        <!-- Mobile Menu Button -->
                        <button id="mobile-menu-btn" class="mobile-menu-btn mr-3 text-gray-600 hover:text-purple-600">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        
                        <!-- Desktop Toggle Button (only on desktop) -->
                        <button id="desktop-toggle-sidebar" class="hidden md:flex text-gray-600 hover:text-purple-600 mr-3">
                            <i class="fas fa-bars"></i>
                        </button>
                        
                        <!-- Breadcrumb -->
                        <div>
                            <h1 class="text-lg md:text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                            <nav class="flex" aria-label="Breadcrumb">
                                <ol class="inline-flex items-center space-x-1 md:space-x-3 text-sm">
                                    <li class="inline-flex items-center">
                                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-gray-700 hover:text-purple-600">
                                            <i class="fas fa-home mr-1 md:mr-2"></i>
                                            <span class="hidden sm:inline">Admin</span>
                                        </a>
                                    </li>
                                    @yield('breadcrumb')
                                </ol>
                            </nav>
                        </div>
                    </div>

                    <!-- Right Side -->
                    <div class="flex items-center space-x-2 md:space-x-4">
                        <!-- Notifications -->
                        <div class="relative group">
                            <button class="relative p-2 text-gray-600 hover:text-purple-600">
                                <i class="fas fa-bell text-lg md:text-xl"></i>
                                <span class="absolute top-1 right-1 bg-red-500 text-white text-xs rounded-full h-4 w-4 md:h-5 md:w-5 flex items-center justify-center">
                                    <span class="text-[10px] md:text-xs">3</span>
                                </span>
                            </button>
                            <div class="absolute right-0 mt-2 w-72 md:w-80 bg-white rounded-lg shadow-lg py-2 hidden group-hover:block z-50">
                                <div class="px-4 py-2 border-b">
                                    <h3 class="font-semibold">Notifications</h3>
                                </div>
                                <div class="max-h-64 overflow-y-auto">
                                    <!-- Notification items -->
                                    <div class="px-4 py-3 border-b hover:bg-gray-50">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-shopping-cart text-green-500"></i>
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-medium">New order received</p>
                                                <p class="text-xs text-gray-500">2 minutes ago</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-4 py-3 border-b hover:bg-gray-50">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-box text-yellow-500"></i>
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-medium">Low stock alert</p>
                                                <p class="text-xs text-gray-500">1 hour ago</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <a href="{{ route('home') }}" target="_blank" 
                           class="hidden sm:inline px-3 py-1 md:px-4 md:py-2 bg-purple-100 text-purple-600 rounded-lg hover:bg-purple-200 font-medium text-sm md:text-base">
                            <i class="fas fa-external-link-alt mr-1 md:mr-2"></i>
                            <span class="hidden md:inline">View Store</span>
                            <span class="md:hidden">Store</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Content -->
        <main class="p-4 md:p-6">
            <!-- Flash Messages -->
            @if(session('success'))
            <div class="mb-4 md:mb-6 p-3 md:p-4 bg-green-100 text-green-700 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2 md:mr-3"></i>
                    <span class="text-sm md:text-base">{{ session('success') }}</span>
                </div>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-4 md:mb-6 p-3 md:p-4 bg-red-100 text-red-700 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2 md:mr-3"></i>
                    <span class="text-sm md:text-base">{{ session('error') }}</span>
                </div>
            </div>
            @endif

            <!-- Page Content -->
            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // Check if mobile
        function isMobile() {
            return window.innerWidth <= 1024;
        }
        
        // Toggle Sidebar for Desktop
        $('#desktop-toggle-sidebar').click(function() {
            if (!isMobile()) {
                $('#sidebar').toggleClass('sidebar-collapsed');
                $('#main-content').toggleClass('main-content-expanded');
                
                // Toggle text visibility
                $('#logo-text, #user-info, #menu-dashboard, #menu-products, #menu-categories, #menu-inventory, #menu-orders, #menu-customers, #menu-settings, #menu-logout, #menu-store-label, #menu-sales-label, #menu-users-label, #menu-system-label').toggleClass('hidden');
            }
        });

        // Mobile Menu Button
        $('#mobile-menu-btn').click(function() {
            $('#sidebar').addClass('sidebar-mobile-visible');
            $('#sidebar-overlay').addClass('sidebar-overlay-visible');
        });

        // Close Sidebar Button (inside sidebar)
        $('#toggle-sidebar').click(function() {
            closeSidebar();
        });

        // Close Sidebar Function
        function closeSidebar() {
            $('#sidebar').removeClass('sidebar-mobile-visible');
            $('#sidebar-overlay').removeClass('sidebar-overlay-visible');
        }

        // Close sidebar when clicking outside on mobile
        $('#sidebar-overlay').click(function() {
            closeSidebar();
        });

        // Close sidebar on escape key
        $(document).keydown(function(e) {
            if (e.key === 'Escape') {
                closeSidebar();
            }
        });

        // Initialize Select2
        $(document).ready(function() {
            $('.select2').select2({
                theme: 'classic',
                width: '100%',
                dropdownAutoWidth: true
            });
        });

        // Auto-hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);

        // Confirm before delete
        function confirmDelete(event, message = 'Are you sure you want to delete this item?') {
            if (!confirm(message)) {
                event.preventDefault();
            }
        }

        // Handle window resize
        $(window).resize(function() {
            if (!isMobile()) {
                // On desktop, ensure sidebar is visible
                $('#sidebar').removeClass('sidebar-mobile-visible');
                $('#sidebar-overlay').removeClass('sidebar-overlay-visible');
            } else {
                // On mobile, ensure sidebar is hidden by default
                if (!$('#sidebar').hasClass('sidebar-mobile-visible')) {
                    $('#sidebar').removeClass('sidebar-collapsed');
                    $('#main-content').removeClass('main-content-expanded');
                    $('#logo-text, #user-info, #menu-dashboard, #menu-products, #menu-categories, #menu-inventory, #menu-orders, #menu-customers, #menu-settings, #menu-logout, #menu-store-label, #menu-sales-label, #menu-users-label, #menu-system-label').removeClass('hidden');
                }
            }
        });

        // Initialize on page load
        $(document).ready(function() {
            if (isMobile()) {
                // On mobile, show all text initially
                $('#logo-text, #user-info, #menu-dashboard, #menu-products, #menu-categories, #menu-inventory, #menu-orders, #menu-customers, #menu-settings, #menu-logout, #menu-store-label, #menu-sales-label, #menu-users-label, #menu-system-label').removeClass('hidden');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>