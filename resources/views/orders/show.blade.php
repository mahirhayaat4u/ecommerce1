@extends('layouts.app')

@section('title', 'Order Details - GiftShop')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Order Confirmation -->
    <div class="bg-gradient-to-r from-green-50 to-green-100 border border-green-200 rounded-xl p-6 mb-8">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                <i class="fas fa-check-circle text-green-600 text-2xl"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-green-800">Order Confirmed!</h2>
                <p class="text-green-700">Thank you for your purchase. Your order has been received.</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Details -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl card-shadow p-6 mb-6">
                <h2 class="text-xl font-semibold mb-6">Order Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <div class="text-gray-600 text-sm mb-1">ORDER NUMBER</div>
                        <div class="font-bold text-lg">{{ $order->order_number }}</div>
                    </div>
                    <div>
                        <div class="text-gray-600 text-sm mb-1">ORDER DATE</div>
                        <div class="font-bold">{{ $order->created_at->format('F d, Y') }}</div>
                        <div class="text-gray-600 text-sm">{{ $order->created_at->format('h:i A') }}</div>
                    </div>
                    <div>
                        <div class="text-gray-600 text-sm mb-1">PAYMENT METHOD</div>
                        <div class="font-bold uppercase">{{ $order->payment_method }}</div>
                    </div>
                </div>

                <!-- Order Status Timeline -->
                <div class="mb-8">
                    <h3 class="font-semibold mb-4">Order Status</h3>
                    <div class="flex items-center justify-between">
                        @php
                            $statuses = ['pending', 'processing', 'shipped', 'delivered'];
                            $currentIndex = array_search($order->status, $statuses);
                        @endphp
                        
                        @foreach($statuses as $index => $status)
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center mb-2 
                                      {{ $index <= $currentIndex ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-400' }}">
                                @switch($status)
                                    @case('pending') <i class="fas fa-clock"></i> @break
                                    @case('processing') <i class="fas fa-cog"></i> @break
                                    @case('shipped') <i class="fas fa-shipping-fast"></i> @break
                                    @case('delivered') <i class="fas fa-check"></i> @break
                                @endswitch
                            </div>
                            <div class="text-sm font-medium capitalize">{{ $status }}</div>
                        </div>
                        @if($index < count($statuses) - 1)
                        <div class="flex-grow h-1 mx-2 
                                  {{ $index < $currentIndex ? 'bg-purple-600' : 'bg-gray-200' }}"></div>
                        @endif
                        @endforeach
                    </div>
                </div>

                <!-- Order Items -->
                <div>
                    <h3 class="font-semibold mb-4">Order Items ({{ $order->items->count() }})</h3>
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                        <div class="flex items-center border border-gray-200 rounded-lg p-4">
                            <div class="w-20 h-20 flex-shrink-0">
                                <img src="{{ $item->product->primaryImage?->image_url ?? asset('images/default-product.png') }}" 
                                     alt="{{ $item->product_name }}" 
                                     class="w-full h-full object-cover rounded">
                            </div>
                            <div class="ml-4 flex-grow">
                                <div class="font-semibold">{{ $item->product_name }}</div>
                                @if($item->customizations)
                                <div class="text-sm text-gray-600 mt-1">
                                    @foreach(json_decode($item->customizations, true) as $key => $value)
                                    <span class="mr-3">{{ ucfirst($key) }}: {{ $value }}</span>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                            <div class="text-right">
                                <div class="font-semibold">${{ number_format($item->price, 2) }}</div>
                                <div class="text-gray-600">Qty: {{ $item->quantity }}</div>
                                <div class="font-bold mt-1">${{ number_format($item->total, 2) }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary & Shipping -->
        <div class="space-y-6">
            <!-- Order Summary -->
            <div class="bg-white rounded-xl card-shadow p-6">
                <h3 class="font-semibold mb-4">Order Summary</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold">${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-semibold">
                            @if($order->shipping == 0)
                                <span class="text-green-600">FREE</span>
                            @else
                                ${{ number_format($order->shipping, 2) }}
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax</span>
                        <span class="font-semibold">${{ number_format($order->tax, 2) }}</span>
                    </div>
                    <hr>
                    <div class="flex justify-between text-lg font-bold">
                        <span>Total</span>
                        <span>${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="bg-white rounded-xl card-shadow p-6">
                <h3 class="font-semibold mb-4">Shipping Address</h3>
                <div class="text-gray-700">
                    <div class="font-medium mb-1">{{ $order->shipping_address['full_name'] }}</div>
                    <div>{{ $order->shipping_address['address'] }}</div>
                    <div>{{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['zip_code'] }}</div>
                    <div class="mt-2">
                        <i class="fas fa-phone mr-2"></i>{{ $order->shipping_address['phone'] }}
                    </div>
                    <div>
                        <i class="fas fa-envelope mr-2"></i>{{ $order->shipping_address['email'] }}
                    </div>
                </div>
            </div>

            <!-- Payment Details -->
            <div class="bg-white rounded-xl card-shadow p-6">
                <h3 class="font-semibold mb-4">Payment Details</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Payment Status</span>
                        @php
                            $paymentStatusColors = [
                                'pending' => 'text-yellow-600',
                                'paid' => 'text-green-600',
                                'failed' => 'text-red-600'
                            ];
                        @endphp
                        <span class="font-semibold {{ $paymentStatusColors[$order->payment_status] }}">
                            {{ $order->payment_status_label }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Payment Method</span>
                        <span class="font-semibold uppercase">{{ $order->payment_method }}</span>
                    </div>
                    @if($order->payment_id)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Payment ID</span>
                        <span class="font-mono text-sm">{{ $order->payment_id }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-xl card-shadow p-6">
                @if(in_array($order->status, ['pending', 'processing']))
                <form action="{{ route('orders.cancel', $order) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to cancel this order?')">
                    @csrf
                    @method('PUT')
                    <button type="submit" 
                            class="w-full bg-red-100 text-red-600 py-3 rounded-lg font-semibold hover:bg-red-200 transition mb-3">
                        <i class="fas fa-times-circle mr-2"></i>Cancel Order
                    </button>
                </form>
                @endif
                
                <a href="{{ route('products.index') }}" 
                   class="block w-full border-2 border-purple-600 text-purple-600 py-3 rounded-lg font-semibold text-center hover:bg-purple-50 transition">
                    <i class="fas fa-shopping-cart mr-2"></i>Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>
@endsection