@extends('layouts.admin')

@section('title', 'Inventory Management - GiftShop')

@section('breadcrumb')
<li class="inline-flex items-center">
    <i class="fas fa-angle-right text-gray-400"></i>
    <span class="ml-1 text-sm text-gray-700">Inventory</span>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold">Inventory Management</h2>
            <p class="text-gray-600">Track and manage product stock levels</p>
        </div>
        <button onclick="openBulkUpdateModal()" 
                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium">
            <i class="fas fa-edit mr-2"></i> Bulk Update
        </button>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm border p-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Product name or SKU"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Stock Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Stock Status</label>
                <select name="stock_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">All</option>
                    <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Low Stock (< 10)</option>
                    <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Out of Stock</option>
                    <option value="in" {{ request('stock_status') == 'in' ? 'selected' : '' }}>In Stock</option>
                </select>
            </div>

            <!-- Sort -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="stock_low" {{ request('sort') == 'stock_low' ? 'selected' : '' }}>Stock (Low to High)</option>
                    <option value="stock_high" {{ request('sort') == 'stock_high' ? 'selected' : '' }}>Stock (High to Low)</option>
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Product Name</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-end space-x-2">
                <button type="submit" 
                        class="flex-1 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium">
                    <i class="fas fa-filter mr-2"></i> Filter
                </button>
                <a href="{{ route('admin.inventory') }}" 
                   class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Inventory Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-boxes text-green-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold">
                        {{ $products->where('stock_quantity', '>', 10)->count() }}
                    </div>
                    <div class="text-gray-600">In Stock</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold">
                        {{ $products->where('stock_quantity', '>', 0)->where('stock_quantity', '<=', 10)->count() }}
                    </div>
                    <div class="text-gray-600">Low Stock</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold">
                        {{ $products->where('stock_quantity', '=', 0)->count() }}
                    </div>
                    <div class="text-gray-600">Out of Stock</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold">Products Inventory</h3>
            <p class="text-gray-600">Total: {{ $products->total() }} products</p>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 flex-shrink-0">
                                    <img src="{{ $product->primaryImage?->image_url ?? asset('images/default-product.png') }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-10 h-10 rounded object-cover">
                                </div>
                                <div class="ml-4">
                                    <div class="font-medium text-gray-900">{{ $product->name }}</div>
                                    <div class="text-sm text-gray-500">${{ number_format($product->price, 2) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <code class="text-sm bg-gray-100 px-2 py-1 rounded">{{ $product->sku }}</code>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs">
                                {{ $product->category->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-24 mr-3">
                                    <div class="text-lg font-bold {{ $product->stock_quantity < 10 ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $product->stock_quantity }}
                                    </div>
                                    @if($product->stock_quantity < 10 && $product->stock_quantity > 0)
                                    <div class="text-xs text-red-600">Low stock</div>
                                    @elseif($product->stock_quantity == 0)
                                    <div class="text-xs text-red-600">Out of stock</div>
                                    @endif
                                </div>
                                <div class="flex space-x-1">
                                    <button onclick="updateStock({{ $product->id }}, -1)"
                                            class="w-8 h-8 flex items-center justify-center bg-gray-100 text-gray-600 rounded hover:bg-gray-200">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <button onclick="updateStock({{ $product->id }}, 1)"
                                            class="w-8 h-8 flex items-center justify-center bg-gray-100 text-gray-600 rounded hover:bg-gray-200">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($product->stock_quantity > 10)
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                                In Stock
                            </span>
                            @elseif($product->stock_quantity > 0)
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">
                                Low Stock
                            </span>
                            @else
                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm">
                                Out of Stock
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <button onclick="openStockModal({{ $product->id }}, '{{ $product->name }}', {{ $product->stock_quantity }})"
                                        class="px-3 py-1 bg-purple-100 text-purple-600 rounded-lg hover:bg-purple-200 text-sm">
                                    Update
                                </button>
                                <a href="{{ route('products.show', $product->slug) }}" target="_blank"
                                   class="px-3 py-1 bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 text-sm">
                                    View
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-box-open text-3xl mb-3"></i>
                            <p class="text-lg">No products found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
        <div class="px-6 py-4 border-t">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Stock Update Modal -->
<div id="stockModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md">
            <div class="p-6 border-b">
                <h3 class="text-xl font-bold" id="stockModalTitle">Update Stock</h3>
            </div>
            
            <form id="stockForm" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stock Quantity</label>
                    <input type="number" name="stock_quantity" id="stockQuantity" min="0" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeStockModal()"
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                        Update Stock
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Update Modal -->
<div id="bulkUpdateModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-2xl">
            <div class="p-6 border-b">
                <h3 class="text-xl font-bold">Bulk Stock Update</h3>
                <p class="text-gray-600 text-sm mt-1">Update multiple products at once</p>
            </div>
            
            <form id="bulkUpdateForm" action="{{ route('admin.inventory.bulk-update') }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-semibold">Selected Products</h4>
                        <button type="button" onclick="selectAllProducts()" class="text-sm text-purple-600 hover:text-purple-800">
                            Select All
                        </button>
                    </div>
                    
                    <div class="max-h-64 overflow-y-auto border border-gray-300 rounded-lg p-4">
                        @foreach($products as $product)
                        <div class="flex items-center justify-between py-2 border-b last:border-0">
                            <div class="flex items-center">
                                <input type="checkbox" name="products[{{ $loop->index }}][id]" 
                                       value="{{ $product->id }}" id="product-{{ $product->id }}"
                                       class="mr-3 text-purple-600">
                                <label for="product-{{ $product->id }}" class="cursor-pointer">
                                    <div class="font-medium">{{ $product->name }}</div>
                                    <div class="text-sm text-gray-600">Current: {{ $product->stock_quantity }}</div>
                                </label>
                            </div>
                            <div class="w-32">
                                <input type="number" name="products[{{ $loop->index }}][stock_quantity]" 
                                       value="{{ $product->stock_quantity }}" min="0"
                                       class="w-full px-3 py-1 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeBulkUpdateModal()"
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                        Update All
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Stock Modal Functions
    let currentProductId = null;
    
    function openStockModal(productId, productName, currentStock) {
        currentProductId = productId;
        document.getElementById('stockModalTitle').textContent = `Update Stock: ${productName}`;
        document.getElementById('stockQuantity').value = currentStock;
        document.getElementById('stockForm').action = `/admin/inventory/${productId}`;
        document.getElementById('stockModal').classList.remove('hidden');
    }
    
    function closeStockModal() {
        document.getElementById('stockModal').classList.add('hidden');
        currentProductId = null;
    }
    
    function openBulkUpdateModal() {
        document.getElementById('bulkUpdateModal').classList.remove('hidden');
    }
    
    function closeBulkUpdateModal() {
        document.getElementById('bulkUpdateModal').classList.add('hidden');
    }
    
    // Quick stock update with +/- buttons
    function updateStock(productId, change) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/inventory/${productId}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'PUT';
        
        const quantity = document.createElement('input');
        quantity.type = 'hidden';
        quantity.name = 'stock_quantity';
        
        // We need to fetch current stock first
        fetch(`/api/products/${productId}/stock`)
            .then(response => response.json())
            .then(data => {
                quantity.value = Math.max(0, data.stock_quantity + change);
                
                form.appendChild(csrfToken);
                form.appendChild(method);
                form.appendChild(quantity);
                document.body.appendChild(form);
                form.submit();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to update stock');
            });
    }
    
    // Select all products for bulk update
    function selectAllProducts() {
        const checkboxes = document.querySelectorAll('#bulkUpdateForm input[type="checkbox"]');
        const allChecked = Array.from(checkboxes).every(checkbox => checkbox.checked);
        
        checkboxes.forEach(checkbox => {
            checkbox.checked = !allChecked;
        });
    }
    
    // Close modals on outside click
    document.addEventListener('click', function(event) {
        if (event.target === document.getElementById('stockModal')) {
            closeStockModal();
        }
        if (event.target === document.getElementById('bulkUpdateModal')) {
            closeBulkUpdateModal();
        }
    });
</script>
@endpush