@props(['product', 'bgColor' => 'bg-gray-100', 'showAddToCart' => false])

<style>
    .product-card-wrapper:hover .product-card-img {
        transform: scale(1.25);
    }
</style>

<div class="product-card-wrapper group">
    <!-- Product Image Card -->
    <div class="{{ $bgColor }} rounded-2xl h-80 flex items-center justify-center relative overflow-hidden">
        <a href="{{ route('products.show', $product->slug) }}" class="block w-full h-full">
            <img src="{{ $product->primaryImage?->image_url ?? asset('images/default-product.png') }}" 
                 alt="{{ $product->name }}" 
                 class="product-card-img w-full h-full object-cover transition-transform duration-500">
        </a>
        
        <!-- @if($product->is_giftable)
        <span class="absolute top-3 left-3 bg-purple-500 text-white text-xs px-2 py-1 rounded-full z-10">
            <i class="fas fa-gift mr-1"></i> Giftable
        </span>
        @endif -->

        <!-- Quick Add Button - slides up from bottom on hover -->
        @if($product->stock_quantity > 0)
        <div class="absolute bottom-0 left-0 right-0 translate-y-full group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300 flex justify-center pb-4">
            <button type="button" 
                    onclick="quickAddToCart({{ $product->id }})" 
                    class="px-6 py-2 bg-gray-900 text-white font-medium hover:bg-gray-100 hover:text-black hover:border-gray-100 transition-colors rounded-lg shadow-lg">
                Quick Add
            </button>
        </div>
        @else
        <div class="absolute bottom-0 left-0 right-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <span class="block w-full bg-gray-400 text-white py-3 font-medium text-center">
                Out of Stock
            </span>
        </div>
        @endif
    </div>
    
    <!-- Product Info -->
    <div class="flex items-start justify-between gap-2 mt-4">
        <div class="flex-grow">
            <a href="{{ route('products.show', $product->slug) }}">
                <h3 class="font-medium text-gray-900 mb-1 hover:text-purple-600 transition-colors line-clamp-2">{{ $product->name }}</h3>
            </a>
            <div class="flex items-center gap-2">
                <span class="text-gray-900 font-semibold">${{ number_format($product->price, 2) }}</span>
                @if($product->compare_price)
                <span class="text-gray-400 line-through text-sm">${{ number_format($product->compare_price, 2) }}</span>
                @endif
            </div>
        </div>
        
        <!-- Tag -->
        @if($product->compare_price)
        <span class="text-xs font-semibold text-red-600 uppercase tracking-wide flex-shrink-0">Sale</span>
        @elseif($product->created_at->diffInDays(now()) < 30)
        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide flex-shrink-0">New</span>
        @endif
    </div>

    @if($showAddToCart && $product->stock_quantity > 0)
    <div class="mt-3">
        <button type="button" onclick="quickAddToCart({{ $product->id }})" class="w-full bg-purple-100 text-purple-600 py-2 rounded-lg font-medium hover:bg-purple-200 transition-colors">
            <i class="fas fa-cart-plus mr-2"></i> Add to Cart
        </button>
    </div>
    @elseif($showAddToCart && $product->stock_quantity <= 0)
    <div class="mt-3">
        <span class="block text-center text-red-500 text-sm font-medium py-2">Out of Stock</span>
    </div>
    @endif
</div>
