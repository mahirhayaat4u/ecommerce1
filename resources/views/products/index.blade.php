@extends('layouts.app')

@section('title', 'Shop - GiftShop')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Hero Section -->
    <div class="gradient-bg text-white rounded-2xl p-8 mb-8">
        <div class="max-w-2xl">
            <h1 class="text-4xl font-bold mb-4">Find Perfect Gifts</h1>
            <p class="text-xl mb-6">Customized products for every occasion. Personalize with names, messages, and photos.</p>
            <a href="{{ route('products.gifts') }}" class="inline-block bg-white text-purple-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition">
                Explore Gift Ideas
            </a>
        </div>
    </div>

    <!-- Categories -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold mb-6">Shop by Category</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
            @foreach($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
               class="category-btn bg-white rounded-xl p-4 text-center hover-scale card-shadow">
                <div class="w-12 h-12 mx-auto mb-2 rounded-full bg-purple-100 flex items-center justify-center">
                    <i class="fas fa-gift text-purple-600"></i>
                </div>
                <span class="font-medium">{{ $category->name }}</span>
            </a>
            @endforeach
        </div>
    </div>

    <!-- Filter Button -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-4">
            <button onclick="openFilterModal()" 
                    class="inline-flex items-center gap-2 bg-gray-900 text-white px-6 py-3 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                <i class="fas fa-sliders-h"></i>
                All Filters
            </button>
            <span class="text-gray-500">{{ $products->total() }} products</span>
        </div>
        <div class="hidden md:flex items-center gap-2">
            <span class="text-gray-500 text-sm">Sort by:</span>
            <select onchange="window.location.href=this.value" class="bg-white border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                <option value="{{ request()->fullUrlWithQuery(['sort' => 'popular']) }}" {{ request('sort') == 'popular' ? 'selected' : '' }}>Popular</option>
            </select>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($products as $index => $product)
        @php
            $bgColors = ['bg-amber-50', 'bg-slate-100', 'bg-emerald-50', 'bg-gray-100'];
            $bgColor = $bgColors[$index % 4];
        @endphp
        <x-product-card :product="$product" :bgColor="$bgColor" />
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $products->links() }}
    </div>
</div>

<!-- Filter Modal -->
<div id="filter-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeFilterModal()"></div>
    <div class="absolute left-0 top-0 h-full w-full max-w-md bg-white shadow-2xl transform -translate-x-full transition-transform duration-300" id="filter-modal-content">
        <div class="h-full flex flex-col">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-xl font-bold uppercase tracking-wide">Filter</h3>
                <button onclick="closeFilterModal()" class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center transition-colors">
                    <i class="fas fa-times text-gray-500"></i>
                </button>
            </div>
            
            <!-- Filter Content -->
            <div class="flex-1 overflow-y-auto">
                <!-- Sort By -->
                <details class="border-b" open>
                    <summary class="flex items-center justify-between p-6 cursor-pointer">
                        <span class="font-semibold uppercase tracking-wide text-sm">Sort By (Latest)</span>
                        <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
                    </summary>
                    <div class="px-6 pb-6 space-y-3">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="radio" name="sort" value="latest" class="w-4 h-4 text-purple-600" {{ request('sort', 'latest') == 'latest' ? 'checked' : '' }}>
                            <span class="text-gray-700">Latest</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="radio" name="sort" value="popular" class="w-4 h-4 text-purple-600" {{ request('sort') == 'popular' ? 'checked' : '' }}>
                            <span class="text-gray-700">Best Selling</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="radio" name="sort" value="price_low" class="w-4 h-4 text-purple-600" {{ request('sort') == 'price_low' ? 'checked' : '' }}>
                            <span class="text-gray-700">Price: Low to High</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="radio" name="sort" value="price_high" class="w-4 h-4 text-purple-600" {{ request('sort') == 'price_high' ? 'checked' : '' }}>
                            <span class="text-gray-700">Price: High to Low</span>
                        </label>
                    </div>
                </details>
                
                <!-- Availability -->
                <details class="border-b">
                    <summary class="flex items-center justify-between p-6 cursor-pointer">
                        <span class="font-semibold uppercase tracking-wide text-sm">Availability</span>
                        <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
                    </summary>
                    <div class="px-6 pb-6 space-y-3">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="in_stock" class="w-4 h-4 rounded text-purple-600" {{ request('in_stock') ? 'checked' : '' }}>
                            <span class="text-gray-700">In Stock</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="out_of_stock" class="w-4 h-4 rounded text-purple-600">
                            <span class="text-gray-700">Out of Stock</span>
                        </label>
                    </div>
                </details>
                
                <!-- Category -->
                <details class="border-b">
                    <summary class="flex items-center justify-between p-6 cursor-pointer">
                        <span class="font-semibold uppercase tracking-wide text-sm">Category</span>
                        <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
                    </summary>
                    <div class="px-6 pb-6 space-y-3">
                        @foreach($categories as $category)
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="categories[]" value="{{ $category->slug }}" class="w-4 h-4 rounded text-purple-600" {{ request('category') == $category->slug ? 'checked' : '' }}>
                            <span class="text-gray-700">{{ $category->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </details>
                
                <!-- Price Range -->
                <details class="border-b">
                    <summary class="flex items-center justify-between p-6 cursor-pointer">
                        <span class="font-semibold uppercase tracking-wide text-sm">Price Range</span>
                        <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
                    </summary>
                    <div class="px-6 pb-6 space-y-3">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="price[]" value="0-500" class="w-4 h-4 rounded text-purple-600">
                            <span class="text-gray-700">Under ₹500</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="price[]" value="500-1000" class="w-4 h-4 rounded text-purple-600">
                            <span class="text-gray-700">₹500 - ₹1000</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="price[]" value="1000-2000" class="w-4 h-4 rounded text-purple-600">
                            <span class="text-gray-700">₹1000 - ₹2000</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="price[]" value="2000+" class="w-4 h-4 rounded text-purple-600">
                            <span class="text-gray-700">Above ₹2000</span>
                        </label>
                    </div>
                </details>
                
                <!-- Gift Type -->
                <details class="border-b">
                    <summary class="flex items-center justify-between p-6 cursor-pointer">
                        <span class="font-semibold uppercase tracking-wide text-sm">Gift Type</span>
                        <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
                    </summary>
                    <div class="px-6 pb-6 space-y-3">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="type[]" value="personalized" class="w-4 h-4 rounded text-purple-600">
                            <span class="text-gray-700">Personalized</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="type[]" value="birthday" class="w-4 h-4 rounded text-purple-600">
                            <span class="text-gray-700">Birthday</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="type[]" value="anniversary" class="w-4 h-4 rounded text-purple-600">
                            <span class="text-gray-700">Anniversary</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="type[]" value="wedding" class="w-4 h-4 rounded text-purple-600">
                            <span class="text-gray-700">Wedding</span>
                        </label>
                    </div>
                </details>
                
                <!-- Occasion -->
                <details class="border-b">
                    <summary class="flex items-center justify-between p-6 cursor-pointer">
                        <span class="font-semibold uppercase tracking-wide text-sm">Occasion</span>
                        <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
                    </summary>
                    <div class="px-6 pb-6 space-y-3">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="occasion[]" value="christmas" class="w-4 h-4 rounded text-purple-600">
                            <span class="text-gray-700">Christmas</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="occasion[]" value="valentines" class="w-4 h-4 rounded text-purple-600">
                            <span class="text-gray-700">Valentine's Day</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="occasion[]" value="mothers_day" class="w-4 h-4 rounded text-purple-600">
                            <span class="text-gray-700">Mother's Day</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="occasion[]" value="fathers_day" class="w-4 h-4 rounded text-purple-600">
                            <span class="text-gray-700">Father's Day</span>
                        </label>
                    </div>
                </details>
            </div>
            
            <!-- Footer Actions -->
            <div class="p-6 border-t bg-white flex items-center gap-4">
                <button onclick="applyFilters()" 
                        class="flex-1 inline-flex items-center justify-center gap-2 bg-gray-900 text-white px-6 py-3 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                    Apply Filters
                    <i class="fas fa-arrow-right"></i>
                </button>
                <button onclick="clearFilters()" class="text-gray-900 font-medium underline">
                    Clear All
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Filter Modal Functions
    function openFilterModal() {
        const modal = document.getElementById('filter-modal');
        const content = document.getElementById('filter-modal-content');
        
        if (modal && content) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            setTimeout(() => {
                content.style.transform = 'translateX(0)';
            }, 10);
        }
    }
    
    function closeFilterModal() {
        const modal = document.getElementById('filter-modal');
        const content = document.getElementById('filter-modal-content');
        
        if (modal && content) {
            content.style.transform = 'translateX(-100%)';
            
            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }, 300);
        }
    }
    
    function applyFilters() {
        // Collect all filter values
        const params = new URLSearchParams(window.location.search);
        
        // Sort
        const sort = document.querySelector('input[name="sort"]:checked');
        if (sort) params.set('sort', sort.value);
        
        // In Stock
        const inStock = document.querySelector('input[name="in_stock"]:checked');
        if (inStock) params.set('in_stock', '1');
        else params.delete('in_stock');
        
        // Categories
        const categories = document.querySelectorAll('input[name="categories[]"]:checked');
        if (categories.length > 0) {
            params.set('category', categories[0].value);
        }
        
        window.location.href = window.location.pathname + '?' + params.toString();
    }
    
    function clearFilters() {
        window.location.href = window.location.pathname;
    }
    
    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeFilterModal();
        }
    });
</script>
@endsection