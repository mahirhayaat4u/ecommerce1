@extends('layouts.app')

@section('title', 'My Orders - GiftShop')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">My Orders</h1>

    @if($orders->count() > 0)
    <div class="bg-white rounded-xl card-shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-gray-900">Order Number</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-900">Date</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-900">Total</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-900">Status</th>
                        <th class="px6 py-4 text-left font-semibold text-gray-900">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($orders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-medium text-purple-600">{{ $order->order_number }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div>{{ $order->created_at->format('M d, Y') }}</div>
                            <div class="text-sm text-gray-600">{{ $order->created_at->format('h:i A') }}</div>
                        </td>
                        <td class="px-6 py-4 font-semibold">${{ number_format($order->total, 2) }}</td>
                        <td class="px-6 py-4">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'processing' => 'bg-blue-100 text-blue-800',
                                    'shipped' => 'bg-purple-100 text-purple-800',
                                    'delivered' => 'bg-green-100 text-green-800',
                                    'cancelled' => 'bg-red-100 text-red-800'
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$order->status] }}">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <a href="{{ route('orders.show', $order) }}" 
                                   class="px-4 py-2 bg-purple-100 text-purple-600 rounded-lg hover:bg-purple-200 transition">
                                    View Details
                                </a>
                                @if(in_array($order->status, ['pending', 'processing']))
                                <form action="{{ route('orders.cancel', $order) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to cancel this order?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" 
                                            class="px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition">
                                        Cancel Order
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $orders->links() }}
    </div>
    @else
    <!-- Empty Orders -->
    <div class="text-center py-16">
        <div class="w-32 h-32 mx-auto mb-6 text-gray-300">
            <i class="fas fa-shopping-bag text-9xl"></i>
        </div>
        <h2 class="text-2xl font-bold mb-4">No orders yet</h2>
        <p class="text-gray-600 mb-8">You haven't placed any orders with us yet.</p>
        <a href="{{ route('products.index') }}" 
           class="inline-block gradient-bg text-white px-8 py-3 rounded-lg font-semibold hover:opacity-90 transition">
            Start Shopping
        </a>
    </div>
    @endif
</div>
@endsection