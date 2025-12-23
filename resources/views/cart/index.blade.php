@extends('layouts.app')

@section('title', 'Shopping Cart - GiftShop')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Shopping Cart</h1>

    @if($cartItems->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl card-shadow p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold">{{ $cartItems->count() }} items in your cart</h2>
                    @auth
                    <button onclick="clearCart()" class="text-red-600 hover:text-red-800 font-medium">
                        <i class="fas fa-trash-alt mr-2"></i>Clear Cart
                    </button>
                    @endauth
                </div>

                @foreach($cartItems as $item)
                @php
                    // Handle both session and database cart items
                    $isSession = is_array($item) && isset($item['is_session']);
                    $product = $isSession ? $item['product'] : $item->product;
                    $quantity = $isSession ? $item['quantity'] : $item->quantity;
                    $customizations = $isSession ? ($item['customizations'] ?? null) : $item->customizations;
                    $itemId = $isSession ? $item['id'] : $item->id;
                    $itemTotal = $product->price * $quantity;
                @endphp
                <div class="flex items-center border-b border-gray-200 py-6">
                    <!-- Product Image -->
                    <div class="w-24 h-24 flex-shrink-0">
                        <img src="{{ $product->primaryImage?->image_url ?? asset('images/default-product.png') }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-cover rounded-lg">
                    </div>

                    <!-- Product Details -->
                    <div class="ml-6 flex-grow">
                        <div class="flex justify-between">
                            <div>
                                <a href="{{ route('products.show', $product->slug) }}" 
                                   class="font-semibold text-lg hover:text-purple-600">
                                    {{ $product->name }}
                                </a>
                                @if($customizations)
                                <div class="mt-2 text-sm text-gray-600">
                                    @php
                                        $customData = is_string($customizations) ? json_decode($customizations, true) : $customizations;
                                    @endphp
                                    @if(is_array($customData))
                                        @foreach($customData as $key => $value)
                                        <div>{{ ucfirst($key) }}: {{ $value }}</div>
                                        @endforeach
                                    @endif
                                </div>
                                @endif
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold mb-2">${{ number_format($itemTotal, 2) }}</div>
                                <div class="text-gray-600">${{ number_format($product->price, 2) }} each</div>
                            </div>
                        </div>

                        <!-- Quantity Controls -->
                        <div class="flex items-center justify-between mt-4">
                            @if($isSession)
                            <!-- Session cart - simpler controls -->
                            <div class="flex items-center border border-gray-300 rounded-lg">
                                <span class="px-4 py-1">{{ $quantity }}</span>
                            </div>
                            <form action="{{ route('cart.remove.session', $product->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash mr-1"></i>Remove
                                </button>
                            </form>
                            @else
                            <!-- Database cart - full controls -->
                            <div class="flex items-center border border-gray-300 rounded-lg">
                                <button onclick="updateQuantity({{ $itemId }}, -1)" 
                                        class="px-3 py-1 text-gray-600 hover:text-gray-900">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span id="quantity-{{ $itemId }}" class="px-4">{{ $quantity }}</span>
                                <button onclick="updateQuantity({{ $itemId }}, 1)" 
                                        class="px-3 py-1 text-gray-600 hover:text-gray-900">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <form action="{{ route('cart.remove', $item) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash mr-1"></i>Remove
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Order Summary -->
        <div>
            <div class="bg-white rounded-xl card-shadow p-6 sticky top-24">
                <h2 class="text-xl font-semibold mb-6">Order Summary</h2>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold">${{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-semibold">
                            @if($shipping == 0)
                                <span class="text-green-600">FREE</span>
                            @else
                                ${{ number_format($shipping, 2) }}
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax</span>
                        <span class="font-semibold">${{ number_format($tax, 2) }}</span>
                    </div>
                    <hr>
                    <div class="flex justify-between text-xl font-bold">
                        <span>Total</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <!-- Coupon Code -->
                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">Coupon Code</label>
                    <div class="flex">
                        <input type="text" placeholder="Enter code" 
                               class="flex-grow px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <button class="bg-gray-200 px-4 py-2 rounded-r-lg hover:bg-gray-300">
                            Apply
                        </button>
                    </div>
                </div>

                <!-- Checkout Button -->
                @auth
                <a href="{{ route('checkout.create') }}" 
                   class="block w-full gradient-bg text-white text-center py-3 rounded-lg font-semibold hover:opacity-90 transition mb-4">
                    Proceed to Checkout
                </a>
                @else
                <a href="{{ route('login') }}" 
                   class="block w-full gradient-bg text-white text-center py-3 rounded-lg font-semibold hover:opacity-90 transition mb-4">
                    Login to Checkout
                </a>
                <p class="text-sm text-gray-500 text-center mb-4">
                    Don't have an account? <a href="{{ route('register') }}" class="text-purple-600 hover:underline">Register</a>
                </p>
                @endauth

                <!-- Continue Shopping -->
                <a href="{{ route('products.index') }}" 
                   class="block w-full border-2 border-purple-600 text-purple-600 text-center py-3 rounded-lg font-semibold hover:bg-purple-50 transition">
                    Continue Shopping
                </a>

                <!-- Free Shipping Message -->
                @if($shipping == 0)
                <div class="mt-4 p-3 bg-green-50 text-green-700 rounded-lg text-sm">
                    <i class="fas fa-check-circle mr-2"></i>
                    You qualify for FREE shipping!
                </div>
                @else
                <div class="mt-4 p-3 bg-yellow-50 text-yellow-700 rounded-lg text-sm">
                    <i class="fas fa-info-circle mr-2"></i>
                    Add ${{ number_format(35 - $subtotal, 2) }} more to get FREE shipping!
                </div>
                @endif
            </div>
        </div>
    </div>
    @else
    <!-- Empty Cart -->
    <div class="text-center py-16">
        <div class="w-32 h-32 mx-auto mb-6 text-gray-300">
            <i class="fas fa-shopping-cart text-9xl"></i>
        </div>
        <h2 class="text-2xl font-bold mb-4">Your cart is empty</h2>
        <p class="text-gray-600 mb-8">Looks like you haven't added any products to your cart yet.</p>
        <a href="{{ route('products.index') }}" 
           class="inline-block gradient-bg text-white px-8 py-3 rounded-lg font-semibold hover:opacity-90 transition">
            Start Shopping
        </a>
    </div>
    @endif
</div>

<script>
    function updateQuantity(itemId, change) {
        const quantitySpan = document.getElementById(`quantity-${itemId}`);
        let currentQuantity = parseInt(quantitySpan.textContent);
        let newQuantity = currentQuantity + change;
        
        if (newQuantity < 1) newQuantity = 1;
        
        // Update via AJAX
        fetch(`/cart/${itemId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ quantity: newQuantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                quantitySpan.textContent = newQuantity;
                location.reload(); // Reload to update totals
            }
        });
    }

    function clearCart() {
        if (confirm('Are you sure you want to clear your cart?')) {
            fetch('{{ route("cart.clear") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(() => location.reload());
        }
    }
</script>
@endsection