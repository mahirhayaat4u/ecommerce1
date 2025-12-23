@extends('layouts.admin')

@section('title', 'Order Details - GiftShop')

@section('breadcrumb')
<li class="inline-flex items-center">
    <i class="fas fa-angle-right text-gray-400"></i>
    <a href="{{ route('admin.orders') }}" class="ml-1 text-sm text-gray-700 hover:text-purple-600">Orders</a>
</li>
<li class="inline-flex items-center">
    <i class="fas fa-angle-right text-gray-400"></i>
    <span class="ml-1 text-sm text-gray-700">{{ $order->order_number }}</span>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Order Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold">Order #{{ $order->order_number }}</h2>
            <p class="text-gray-600">Placed on {{ $order->created_at->format('F d, Y \\a\\t h:i A') }}</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('orders.show', $order) }}" target="_blank"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                <i class="fas fa-file-invoice mr-2"></i> View Invoice
            </a>
            <button onclick="printOrder()"
                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                <i class="fas fa-print mr-2"></i> Print
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Items -->
            <div class="bg-white rounded-xl shadow-sm border">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold">Order Items ({{ $order->items->count() }})</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                        <div class="flex items-center border border-gray-200 rounded-lg p-4">
                            <div class="w-16 h-16 flex-shrink-0">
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
                                <div class="text-sm text-gray-500 mt-1">
                                    SKU: {{ $item->product->sku }}
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold">${{ number_format($item->price, 2) }}</div>
                                <div class="text-gray-600">Qty: {{ $item->quantity }}</div>
                                <div class="font-bold mt-1">${{ number_format($item->total, 2) }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Order Summary -->
                    <div class="mt-8 pt-6 border-t">
                        <div class="max-w-md ml-auto space-y-3">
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
                            <hr class="my-2">
                            <div class="flex justify-between text-lg font-bold">
                                <span>Total</span>
                                <span>${{ number_format($order->total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping & Billing -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Shipping Address -->
                <div class="bg-white rounded-xl shadow-sm border">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold">Shipping Address</h3>
                    </div>
                    <div class="p-6">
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
                </div>

                <!-- Billing Address -->
                <div class="bg-white rounded-xl shadow-sm border">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold">Billing Address</h3>
                    </div>
                    <div class="p-6">
                        @if($order->billing_address)
                        <div class="text-gray-700">
                            <div class="font-medium mb-1">{{ $order->billing_address['full_name'] }}</div>
                            <div>{{ $order->billing_address['address'] }}</div>
                            <div>{{ $order->billing_address['city'] }}, {{ $order->billing_address['state'] }} {{ $order->billing_address['zip_code'] }}</div>
                            <div class="mt-2">
                                <i class="fas fa-phone mr-2"></i>{{ $order->billing_address['phone'] }}
                            </div>
                            <div>
                                <i class="fas fa-envelope mr-2"></i>{{ $order->billing_address['email'] }}
                            </div>
                        </div>
                        @else
                        <div class="text-gray-500 italic">
                            Same as shipping address
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Actions & Status -->
        <div class="space-y-6">
            <!-- Order Status -->
            <div class="bg-white rounded-xl shadow-sm border">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold">Order Status</h3>
                </div>
                <div class="p-6">
                    <!-- Current Status -->
                    <div class="mb-6">
                        <div class="text-sm text-gray-600 mb-2">Current Status</div>
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'processing' => 'bg-blue-100 text-blue-800',
                                'shipped' => 'bg-purple-100 text-purple-800',
                                'delivered' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800'
                            ];
                        @endphp
                        <span class="px-4 py-2 rounded-lg text-lg font-medium {{ $statusColors[$order->status] }}">
                            {{ $order->status_label }}
                        </span>
                    </div>

                    <!-- Update Status -->
                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Update Status</label>
                            <select name="status" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" {{ $order->status == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" 
                                class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium">
                            Update Status
                        </button>
                    </form>
                </div>
            </div>

            <!-- Payment Status -->
            <div class="bg-white rounded-xl shadow-sm border">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold">Payment Status</h3>
                </div>
                <div class="p-6">
                    <!-- Current Payment Status -->
                    <div class="mb-6">
                        <div class="text-sm text-gray-600 mb-2">Current Status</div>
                        @if($order->payment_status == 'paid')
                        <span class="px-4 py-2 bg-green-100 text-green-800 rounded-lg text-lg font-medium">
                            Paid
                        </span>
                        @else
                        <span class="px-4 py-2 bg-red-100 text-red-800 rounded-lg text-lg font-medium">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                        @endif
                        <div class="mt-2 text-sm text-gray-500">
                            Method: {{ strtoupper($order->payment_method) }}
                        </div>
                        @if($order->payment_id)
                        <div class="mt-1 text-sm text-gray-500">
                            ID: {{ $order->payment_id }}
                        </div>
                        @endif
                    </div>

                    <!-- Update Payment Status -->
                    <form action="{{ route('admin.orders.update-payment-status', $order) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Update Payment Status</label>
                            <select name="payment_status" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                @foreach($paymentStatuses as $key => $label)
                                <option value="{{ $key }}" {{ $order->payment_status == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" 
                                class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium">
                            Update Payment Status
                        </button>
                    </form>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="bg-white rounded-xl shadow-sm border">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold">Customer Information</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-purple-600"></i>
                        </div>
                        <div class="ml-3">
                            <div class="font-semibold">{{ $order->user->name }}</div>
                            <div class="text-sm text-gray-600">{{ $order->user->email }}</div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center text-sm">
                            <i class="fas fa-phone text-gray-400 mr-3 w-5"></i>
                            <span>{{ $order->user->phone ?? 'Not provided' }}</span>
                        </div>
                        <div class="flex items-center text-sm">
                            <i class="fas fa-calendar text-gray-400 mr-3 w-5"></i>
                            <span>Joined {{ $order->user->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <a href="{{ route('admin.customers.show', $order->user) }}" 
                       class="block mt-4 text-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        View Customer Profile
                    </a>
                </div>
            </div>

            <!-- Order Notes -->
            <div class="bg-white rounded-xl shadow-sm border">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold">Order Notes</h3>
                </div>
                <div class="p-6">
                    @if($order->notes)
                    <div class="text-gray-700">
                        {{ $order->notes }}
                    </div>
                    @else
                    <div class="text-gray-500 italic">
                        No notes for this order
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function printOrder() {
        window.print();
    }
</script>
@endpush