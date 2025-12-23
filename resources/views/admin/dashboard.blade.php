@extends('layouts.admin')

@section('title', 'Admin Dashboard - GiftShop')

@section('breadcrumb')
<li class="inline-flex items-center">
    <i class="fas fa-angle-right text-gray-400"></i>
    <span class="ml-1 text-sm text-gray-700">Dashboard</span>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Orders -->
        <div class="stat-card bg-white rounded-xl p-6 shadow-sm border">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-3xl font-bold text-gray-800">{{ $stats['total_orders'] }}</div>
                    <div class="text-gray-600 mt-1">Total Orders</div>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-shopping-bag text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm">
                    <span class="text-green-600 mr-2">
                        <i class="fas fa-arrow-up"></i> 12%
                    </span>
                    <span class="text-gray-600">from last month</span>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="stat-card bg-white rounded-xl p-6 shadow-sm border">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-3xl font-bold text-gray-800">${{ number_format($stats['total_revenue'], 2) }}</div>
                    <div class="text-gray-600 mt-1">Total Revenue</div>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm">
                    <span class="text-green-600 mr-2">
                        <i class="fas fa-arrow-up"></i> 18%
                    </span>
                    <span class="text-gray-600">from last month</span>
                </div>
            </div>
        </div>

        <!-- Total Products -->
        <div class="stat-card bg-white rounded-xl p-6 shadow-sm border">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-3xl font-bold text-gray-800">{{ $stats['total_products'] }}</div>
                    <div class="text-gray-600 mt-1">Products</div>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-box-open text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm">
                    @if($stats['low_stock'] > 0)
                    <span class="text-red-600 mr-2">
                        <i class="fas fa-exclamation-circle"></i> {{ $stats['low_stock'] }} low stock
                    </span>
                    @else
                    <span class="text-green-600 mr-2">
                        <i class="fas fa-check-circle"></i> All in stock
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="stat-card bg-white rounded-xl p-6 shadow-sm border">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-3xl font-bold text-gray-800">{{ $stats['total_users'] }}</div>
                    <div class="text-gray-600 mt-1">Customers</div>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-orange-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm">
                    <span class="text-green-600 mr-2">
                        <i class="fas fa-arrow-up"></i> 8%
                    </span>
                    <span class="text-gray-600">from last month</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Recent Orders -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue Chart -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold">Revenue Overview</h2>
                    <select class="border border-gray-300 rounded-lg px-3 py-1 text-sm">
                        <option>Last 7 days</option>
                        <option selected>Last 30 days</option>
                        <option>Last 90 days</option>
                    </select>
                </div>
                <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
                    <div class="text-center text-gray-500">
                        <i class="fas fa-chart-line text-4xl mb-4"></i>
                        <p>Revenue chart will be displayed here</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="space-y-6">
            <!-- Pending Orders -->
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-lg">Pending Orders</h3>
                    <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm font-medium">
                        {{ $stats['pending_orders'] }}
                    </span>
                </div>
                <div class="space-y-3">
                    @foreach($recentOrders->where('status', 'pending')->take(3) as $order)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <div class="font-medium">{{ $order->order_number }}</div>
                            <div class="text-sm text-gray-600">{{ $order->user->name }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-semibold">${{ number_format($order->total, 2) }}</div>
                            <div class="text-xs text-gray-500">{{ $order->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('admin.orders') }}" class="block text-center mt-4 text-purple-600 hover:text-purple-800 font-medium">
                    View All Orders →
                </a>
            </div>

            <!-- Low Stock Products -->
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-lg">Low Stock</h3>
                    @if($stats['low_stock'] > 0)
                    <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm font-medium">
                        {{ $stats['low_stock'] }}
                    </span>
                    @endif
                </div>
                <div class="space-y-3">
                    @foreach($lowStockProducts as $product)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="truncate">
                            <div class="font-medium truncate">{{ $product->name }}</div>
                            <div class="text-sm text-gray-600">SKU: {{ $product->sku }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-semibold text-red-600">{{ $product->stock_quantity }} left</div>
                            <a href="{{ route('admin.inventory') }}" class="text-xs text-purple-600 hover:text-purple-800">
                                Restock
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="bg-white rounded-xl shadow-sm border">
        <div class="p-6 border-b">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold">Recent Orders</h2>
                <a href="{{ route('admin.orders') }}" class="text-purple-600 hover:text-purple-800 font-medium">
                    View All →
                </a>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order #</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($recentOrders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-medium text-purple-600 hover:text-purple-800">
                                {{ $order->order_number }}
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $order->user->name }}</div>
                            <div class="text-sm text-gray-600">{{ $order->user->email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            {{ $order->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 font-semibold">
                            ${{ number_format($order->total, 2) }}
                        </td>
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
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.orders.show', $order) }}" 
                                   class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm">
                                    View
                                </a>
                                <a href="{{ route('orders.show', $order) }}" target="_blank"
                                   class="px-3 py-1 bg-purple-100 text-purple-600 rounded-lg hover:bg-purple-200 text-sm">
                                    Invoice
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection