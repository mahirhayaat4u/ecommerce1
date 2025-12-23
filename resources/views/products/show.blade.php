@extends('layouts.app')

@section('title', $product->name . ' - GiftShop')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Product Images -->
        <div>
            <!-- Main Image -->
            <div class="bg-gray-50 rounded-2xl overflow-hidden mb-4" style="height: 500px; width: 100%;">
                <img id="main-image" 
                     src="{{ $product->main_image_url }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-full object-cover object-center"
                     style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            
            <!-- Thumbnails -->
            @if($product->images->count() > 1)
            <div class="grid grid-cols-4 gap-3">
                @foreach($product->images as $image)
                <div class="bg-gray-50 rounded-xl overflow-hidden cursor-pointer border-2 border-transparent hover:border-gray-900 transition-colors"
                     style="height: 100px; width: 100%;"
                     onclick="document.getElementById('main-image').src = '{{ $image->image_url }}'">
                    <img src="{{ $image->image_url }}" 
                         alt="{{ $product->name }}" 
                         class="w-full h-full object-cover object-center"
                         style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Product Details -->
        <div class="lg:pl-8">
            <!-- Product Name with NEW badge -->
            <div class="flex items-start justify-between mb-2">
                <h1 class="text-2xl font-bold uppercase tracking-wide text-gray-900">{{ $product->name }}</h1>
                @if($product->created_at >= now()->subDays(30))
                <span class="text-green-600 font-semibold text-sm uppercase tracking-wide">NEW</span>
                @endif
            </div>

            <!-- Short Description -->
            <p class="text-gray-500 mb-4">{{ Str::limit($product->description, 60) }}</p>

            <!-- Price -->
            <div class="mb-4">
                <span class="text-2xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                @if($product->compare_price)
                <span class="text-gray-400 line-through text-lg ml-2">${{ number_format($product->compare_price, 2) }}</span>
                @endif
            </div>

            <!-- Stock Status -->
            <div class="flex items-center gap-2 mb-8">
                @if($product->stock_quantity > 0)
                <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                <span class="text-green-700 font-medium text-sm uppercase tracking-wide">{{ $product->stock_quantity }} IN STOCK</span>
                @else
                <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                <span class="text-red-600 font-medium text-sm uppercase tracking-wide">OUT OF STOCK</span>
                @endif
            </div>

            <!-- How to Get It Section -->
            <div class="mb-8">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">How to Get It</h3>
                
                <!-- Delivery Option -->
                <button onclick="openPanel('delivery-panel')" class="w-full flex items-center justify-between p-4 border border-gray-200 rounded-xl mb-3 hover:border-gray-400 transition-colors group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 flex items-center justify-center">
                            <i class="fas fa-box text-gray-600 text-xl"></i>
                        </div>
                        <span class="font-medium text-gray-900">Delivery</span>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400 group-hover:text-gray-600 transition-colors"></i>
                </button>

                <!-- In Store Option -->
                <button onclick="openPanel('instore-panel')" class="w-full flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:border-gray-400 transition-colors group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 flex items-center justify-center">
                            <i class="fas fa-store text-gray-600 text-xl"></i>
                        </div>
                        <span class="font-medium text-gray-900">In Store</span>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400 group-hover:text-gray-600 transition-colors"></i>
                </button>
            </div>

            <!-- Delivery Slide-in Panel -->
            <div id="delivery-panel" class="fixed inset-0 z-50 pointer-events-none">
                <!-- Overlay -->
                <div class="panel-overlay absolute inset-0 bg-black bg-opacity-0 transition-all duration-300"></div>
                <!-- Panel -->
                <div class="panel-content absolute right-0 top-0 h-full w-full max-w-md bg-white shadow-2xl transform translate-x-full transition-transform duration-300 ease-out">
                    <!-- Header -->
                    <div class="flex items-center justify-between p-6 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-box text-gray-600 text-xl"></i>
                            <h3 class="text-lg font-bold uppercase tracking-wide">Delivery</h3>
                        </div>
                        <button onclick="closePanel('delivery-panel')" class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors">
                            <i class="fas fa-times text-gray-500 text-xl"></i>
                        </button>
                    </div>
                    <!-- Content -->
                    <div class="p-6">
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-900 mb-2">Standard Delivery</h4>
                            <p class="text-gray-600 text-sm mb-1">3-5 business days</p>
                            <p class="text-green-600 font-medium">FREE on orders over $35</p>
                        </div>
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-900 mb-2">Express Delivery</h4>
                            <p class="text-gray-600 text-sm mb-1">1-2 business days</p>
                            <p class="text-gray-900 font-medium">$9.99</p>
                        </div>
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-900 mb-2">Next Day Delivery</h4>
                            <p class="text-gray-600 text-sm mb-1">Order before 2PM</p>
                            <p class="text-gray-900 font-medium">$14.99</p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-xl">
                            <p class="text-sm text-gray-600"><i class="fas fa-info-circle mr-2 text-gray-400"></i>Delivery times may vary during peak seasons and holidays.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- In Store Slide-in Panel -->
            <div id="instore-panel" class="fixed inset-0 z-50 pointer-events-none">
                <!-- Overlay -->
                <div class="panel-overlay absolute inset-0 bg-black bg-opacity-0 transition-all duration-300"></div>
                <!-- Panel -->
                <div class="panel-content absolute right-0 top-0 h-full w-full max-w-md bg-white shadow-2xl transform translate-x-full transition-transform duration-300 ease-out">
                    <!-- Header -->
                    <div class="flex items-center justify-between p-6 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-store text-gray-600 text-xl"></i>
                            <h3 class="text-lg font-bold uppercase tracking-wide">In Store Pickup</h3>
                        </div>
                        <button onclick="closePanel('instore-panel')" class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors">
                            <i class="fas fa-times text-gray-500 text-xl"></i>
                        </button>
                    </div>
                    <!-- Content -->
                    <div class="p-6">
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-900 mb-2">Check Store Availability</h4>
                            <p class="text-gray-600 text-sm mb-4">Enter your location to find stores near you</p>
                            <div class="relative">
                                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" placeholder="Enter city, state or zip code" class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                            </div>
                        </div>
                        <div class="border-t border-gray-100 pt-6">
                            <h4 class="font-semibold text-gray-900 mb-4">Popular Locations</h4>
                            <div class="space-y-3">
                                <div class="p-4 border border-gray-200 rounded-xl hover:border-gray-400 cursor-pointer transition-colors">
                                    <p class="font-medium text-gray-900">Downtown Store</p>
                                    <p class="text-sm text-gray-500">123 Main Street</p>
                                    <p class="text-sm text-green-600 mt-1">Available for pickup</p>
                                </div>
                                <div class="p-4 border border-gray-200 rounded-xl hover:border-gray-400 cursor-pointer transition-colors">
                                    <p class="font-medium text-gray-900">Mall Location</p>
                                    <p class="text-sm text-gray-500">456 Shopping Center</p>
                                    <p class="text-sm text-green-600 mt-1">Available for pickup</p>
                                </div>
                                <div class="p-4 border border-gray-200 rounded-xl hover:border-gray-400 cursor-pointer transition-colors">
                                    <p class="font-medium text-gray-900">Westside Branch</p>
                                    <p class="text-sm text-gray-500">789 West Avenue</p>
                                    <p class="text-sm text-orange-600 mt-1">Limited stock</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customization Options -->
            @php
                $customizationOptions = $product->customization_options_array;
            @endphp
            
            @if($product->is_giftable && !empty($customizationOptions))
            <div class="mb-6 p-4 bg-purple-50 rounded-xl">
                <h3 class="font-semibold text-sm uppercase tracking-wide mb-3 text-purple-800">
                    <i class="fas fa-magic mr-2"></i>Customize This Gift
                </h3>
                @foreach($customizationOptions as $option)
                <div class="mb-3">
                    <label class="block text-gray-700 text-sm mb-1">{{ $option['label'] ?? 'Option' }}</label>
                    @if(($option['type'] ?? 'text') == 'text')
                    <input type="text" 
                           name="customizations[{{ $option['key'] ?? 'option_' . $loop->index }}]" 
                           placeholder="{{ $option['placeholder'] ?? '' }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @elseif(($option['type'] ?? '') == 'select')
                    <select name="customizations[{{ $option['key'] ?? 'option_' . $loop->index }}]" 
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Select {{ $option['label'] ?? 'Option' }}</option>
                        @if(isset($option['options']) && is_array($option['options']))
                            @foreach($option['options'] as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        @endif
                    </select>
                    @elseif(($option['type'] ?? '') == 'textarea')
                    <textarea name="customizations[{{ $option['key'] ?? 'option_' . $loop->index }}]" 
                              placeholder="{{ $option['placeholder'] ?? '' }}"
                              rows="3"
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
                    @else
                    <input type="text" 
                           name="customizations[{{ $option['key'] ?? 'option_' . $loop->index }}]" 
                           placeholder="{{ $option['placeholder'] ?? '' }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            <!-- Add to Cart Form -->
            <form action="{{ route('cart.add', $product) }}" method="POST" id="add-to-cart-form">
                @csrf
                <input type="hidden" name="customizations" id="customizations-input">
                
                <!-- Quantity and Add to Cart Row -->
                <div class="flex items-center gap-4 mb-4">
                    <!-- Quantity Selector -->
                    <div class="flex items-center bg-gray-100 rounded-xl">
                        <button type="button" onclick="updateQuantity(-1)" 
                                class="w-12 h-12 flex items-center justify-center text-gray-600 hover:text-gray-900 transition-colors">
                            <i class="fas fa-minus text-sm"></i>
                        </button>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" 
                               class="w-12 h-12 text-center bg-transparent border-0 focus:ring-0 font-medium text-gray-900">
                        <button type="button" onclick="updateQuantity(1)" 
                                class="w-12 h-12 flex items-center justify-center text-gray-600 hover:text-gray-900 transition-colors">
                            <i class="fas fa-plus text-sm"></i>
                        </button>
                    </div>

                    <!-- Add to Cart Button -->
                    @if($product->stock_quantity > 0)
                    <button type="button" onclick="addToCart()"
                            class="flex-1 flex items-center justify-between px-6 py-3 border-2 border-gray-900 rounded-xl font-medium text-gray-900 hover:bg-gray-100 transition-colors">
                        <span>Add to Cart</span>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    @else
                    <button type="button" 
                            class="flex-1 flex items-center justify-between px-6 py-3 border-2 border-gray-300 rounded-xl font-medium text-gray-400 cursor-not-allowed">
                        <span>Out of Stock</span>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    @endif
                </div>

                <!-- Buy it Now Button -->
                @if($product->stock_quantity > 0)
                <button type="button" onclick="buyNow()" 
                   class="w-full flex items-center justify-between px-6 py-3 bg-gray-900 text-white rounded-xl font-medium hover:bg-gray-800 transition-colors mb-6">
                    <span>Buy it now</span>
                    <i class="fas fa-chevron-right"></i>
                </button>
                @endif
            </form>

            <!-- Share -->
            <div class="flex items-center gap-2 text-gray-500 hover:text-gray-700 cursor-pointer transition-colors">
                <span class="text-sm font-medium uppercase tracking-wide">Share</span>
                <i class="fas fa-share-alt"></i>
            </div>

            <!-- Accordion Sections -->
            <div class="mt-8 border-t border-gray-200">
                <!-- Product Details -->
                <details class="border-b border-gray-200">
                    <summary class="py-4 cursor-pointer flex items-center justify-between font-medium text-gray-900">
                        <span>Product Details</span>
                        <i class="fas fa-plus text-gray-400"></i>
                    </summary>
                    <div class="pb-4 text-gray-600">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                </details>

                <!-- Shipping & Returns -->
                <details class="border-b border-gray-200">
                    <summary class="py-4 cursor-pointer flex items-center justify-between font-medium text-gray-900">
                        <span>Shipping & Returns</span>
                        <i class="fas fa-plus text-gray-400"></i>
                    </summary>
                    <div class="pb-4 text-gray-600">
                        <p class="mb-2"><strong>Free shipping</strong> on orders over $35</p>
                        <p class="mb-2">Estimated delivery: 3-5 business days</p>
                        <p><strong>Easy returns</strong> - 30-day return policy</p>
                    </div>
                </details>

                <!-- Care Instructions -->
                <details class="border-b border-gray-200">
                    <summary class="py-4 cursor-pointer flex items-center justify-between font-medium text-gray-900">
                        <span>Care Instructions</span>
                        <i class="fas fa-plus text-gray-400"></i>
                    </summary>
                    <div class="pb-4 text-gray-600">
                        <p>Handle with care. Store in a cool, dry place.</p>
                    </div>
                </details>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mt-20">
        <h2 class="text-2xl font-bold uppercase tracking-wide mb-8">You May Also Like</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($relatedProducts as $index => $relatedProduct)
            @php
                $bgColors = ['bg-amber-50', 'bg-slate-100', 'bg-emerald-50', 'bg-gray-100'];
                $bgColor = $bgColors[$index % 4];
            @endphp
            <x-product-card :product="$relatedProduct" :bgColor="$bgColor" />
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
    function updateQuantity(change) {
        const input = document.getElementById('quantity');
        let value = parseInt(input.value) + change;
        if (value < 1) value = 1;
        input.value = value;
    }

    document.getElementById('add-to-cart-form').addEventListener('submit', function(e) {
        // Collect customization data
        const customizations = {};
        const inputs = this.querySelectorAll('[name^="customizations"]');
        inputs.forEach(input => {
            const match = input.name.match(/\[(.*?)\]/);
            if (match) {
                const key = match[1];
                customizations[key] = input.value;
            }
        });
        
        // Only set if there are customizations
        if (Object.keys(customizations).length > 0) {
            document.getElementById('customizations-input').value = JSON.stringify(customizations);
        }
    });

    // Toggle accordion icons
    document.querySelectorAll('details').forEach(detail => {
        detail.addEventListener('toggle', function() {
            const icon = this.querySelector('summary i');
            if (this.open) {
                icon.classList.remove('fa-plus');
                icon.classList.add('fa-minus');
            } else {
                icon.classList.remove('fa-minus');
                icon.classList.add('fa-plus');
            }
        });
    });

    // Add to Cart function
    function addToCart() {
        const form = document.getElementById('add-to-cart-form');
        const formData = new FormData(form);
        
        // Collect customizations
        const customizations = {};
        const inputs = form.querySelectorAll('[name^="customizations"]');
        inputs.forEach(input => {
            const match = input.name.match(/\[(.*?)\]/);
            if (match) {
                const key = match[1];
                customizations[key] = input.value;
            }
        });
        
        if (Object.keys(customizations).length > 0) {
            formData.set('customizations', JSON.stringify(customizations));
        }
        
        // Submit via AJAX
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            // Open the cart modal
            if (typeof openCartModal === 'function') {
                openCartModal();
            } else {
                window.location.href = '{{ route("cart.index") }}';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (typeof openCartModal === 'function') {
                openCartModal();
            }
        });
    }

    // Panel functions
    function openPanel(panelId) {
        const panel = document.getElementById(panelId);
        const overlay = panel.querySelector('.panel-overlay');
        const content = panel.querySelector('.panel-content');
        
        panel.classList.remove('pointer-events-none');
        document.body.style.overflow = 'hidden';
        
        setTimeout(() => {
            overlay.classList.remove('bg-opacity-0');
            overlay.classList.add('bg-opacity-50');
            content.classList.remove('translate-x-full');
            content.classList.add('translate-x-0');
        }, 10);
    }
    
    function closePanel(panelId) {
        const panel = document.getElementById(panelId);
        const overlay = panel.querySelector('.panel-overlay');
        const content = panel.querySelector('.panel-content');
        
        overlay.classList.remove('bg-opacity-50');
        overlay.classList.add('bg-opacity-0');
        content.classList.remove('translate-x-0');
        content.classList.add('translate-x-full');
        
        setTimeout(() => {
            panel.classList.add('pointer-events-none');
            document.body.style.overflow = '';
        }, 300);
    }
    
    // Close panel when clicking overlay
    document.querySelectorAll('.panel-overlay').forEach(overlay => {
        overlay.addEventListener('click', function() {
            const panel = this.closest('[id$="-panel"]');
            if (panel) {
                closePanel(panel.id);
            }
        });
    });
    
    // Close panel on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('[id$="-panel"]').forEach(panel => {
                if (!panel.classList.contains('pointer-events-none')) {
                    closePanel(panel.id);
                }
            });
        }
    });

    // Buy Now function - adds to cart then redirects to checkout
    function buyNow() {
        // Create a form to add to cart first
        const form = document.getElementById('add-to-cart-form');
        const formData = new FormData(form);
        
        // Submit via fetch to add to cart
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(response => {
            // Redirect to checkout (will redirect to login if not authenticated)
            window.location.href = '{{ route("checkout.create") }}';
        }).catch(error => {
            console.error('Error:', error);
            // Still try to redirect
            window.location.href = '{{ route("checkout.create") }}';
        });
    }
</script>
@endsection