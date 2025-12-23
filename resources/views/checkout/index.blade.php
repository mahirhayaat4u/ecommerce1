@extends('layouts.app')

@section('title', 'Checkout - GiftShop')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Shipping Information -->
        <div class="lg:col-span-2">
            <form action="{{ route('orders.store') }}" method="POST" id="checkout-form">
                @csrf
                
                <div class="bg-white rounded-xl card-shadow p-6 mb-6">
                    <h2 class="text-xl font-semibold mb-6">Shipping Information</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 mb-2">Full Name *</label>
                            <input type="text" name="shipping_address[full_name]" 
                                   value="{{ Auth::user()->name }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Email *</label>
                            <input type="email" name="shipping_address[email]" 
                                   value="{{ Auth::user()->email }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Phone *</label>
                        <input type="tel" name="shipping_address[phone]" 
                               value="{{ Auth::user()->phone }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Address *</label>
                        <input type="text" name="shipping_address[address]" required
                               placeholder="Street address, apartment, etc."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 mb-2">City *</label>
                            <input type="text" name="shipping_address[city]" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">State *</label>
                            <input type="text" name="shipping_address[state]" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">ZIP Code *</label>
                            <input type="text" name="shipping_address[zip_code]" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white rounded-xl card-shadow p-6 mb-6">
                    <h2 class="text-xl font-semibold mb-6">Payment Method</h2>
                    
                    <div class="space-y-3">
                        <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="payment_method" value="razorpay" checked 
                                   class="mr-3 text-purple-600 focus:ring-purple-500">
                            <div>
                                <div class="font-medium">Credit/Debit Card (Razorpay)</div>
                                <div class="text-sm text-gray-600">Pay securely with your card</div>
                            </div>
                            <i class="fas fa-credit-card ml-auto text-gray-400"></i>
                        </label>
                        
                        <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="payment_method" value="cod"
                                   class="mr-3 text-purple-600 focus:ring-purple-500">
                            <div>
                                <div class="font-medium">Cash on Delivery</div>
                                <div class="text-sm text-gray-600">Pay when you receive your order</div>
                            </div>
                            <i class="fas fa-money-bill-wave ml-auto text-gray-400"></i>
                        </label>
                    </div>
                </div>

                <!-- Billing Address (Optional) -->
                <div class="bg-white rounded-xl card-shadow p-6">
                    <div class="flex items-center mb-4">
                        <input type="checkbox" id="same-as-shipping" checked
                               class="mr-2 text-purple-600 focus:ring-purple-500">
                        <label for="same-as-shipping" class="font-medium">Same as shipping address</label>
                    </div>
                    
                    <div id="billing-address" class="hidden">
                        <h3 class="text-lg font-semibold mb-4">Billing Address</h3>
                        <!-- Add billing address fields here -->
                    </div>
                </div>
            </form>
        </div>

        <!-- Order Summary -->
        <div>
            <div class="bg-white rounded-xl card-shadow p-6 sticky top-24">
                <h2 class="text-xl font-semibold mb-6">Order Summary</h2>
                
                <!-- Order Items -->
                <div class="mb-6">
                    @foreach($cartItems as $item)
                    <div class="flex items-center mb-4 pb-4 border-b border-gray-200">
                        <div class="w-16 h-16 flex-shrink-0">
                            <img src="{{ $item->product->primaryImage?->image_url ?? asset('images/default-product.png') }}" 
                                 alt="{{ $item->product->name }}" 
                                 class="w-full h-full object-cover rounded">
                        </div>
                        <div class="ml-4 flex-grow">
                            <div class="font-medium">{{ $item->product->name }}</div>
                            <div class="text-sm text-gray-600">Qty: {{ $item->quantity }}</div>
                        </div>
                        <div class="font-semibold">${{ number_format($item->total, 2) }}</div>
                    </div>
                    @endforeach
                </div>

                <!-- Price Breakdown -->
                <div class="space-y-3 mb-6">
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

                <!-- Place Order Button -->
                <button type="submit" form="checkout-form"
                        class="w-full gradient-bg text-white py-3 rounded-lg font-semibold hover:opacity-90 transition mb-4">
                    <i class="fas fa-lock mr-2"></i>Place Order
                </button>

                <!-- Security Message -->
                <div class="text-center text-sm text-gray-600">
                    <i class="fas fa-shield-alt mr-1"></i>
                    Your payment information is secure
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle billing address
    document.getElementById('same-as-shipping').addEventListener('change', function() {
        const billingAddress = document.getElementById('billing-address');
        if (this.checked) {
            billingAddress.classList.add('hidden');
        } else {
            billingAddress.classList.remove('hidden');
        }
    });

    // Form validation
    document.getElementById('checkout-form').addEventListener('submit', function(e) {
        const requiredFields = this.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('border-red-500');
            } else {
                field.classList.remove('border-red-500');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
    });
</script>
@endsection