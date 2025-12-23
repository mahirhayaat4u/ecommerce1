@extends('layouts.app')

@section('title', 'Explore Gift Ideas - GiftShop')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Hero Section -->
    <div class="relative rounded-3xl overflow-hidden mb-12 h-[300px] shadow-lg" data-aos="fade-up">
        <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=1600" 
             alt="Gift Ideas" 
             class="w-full h-full object-cover" >
        <div class="absolute inset-0" style="background-color: rgba(0, 0, 0, 0.3);"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-purple-900/80 to-transparent flex items-center p-8 lg:p-16">
            <div class="max-w-xl text-white">
                <span class="uppercase tracking-widest text-sm font-semibold mb-2 block text-purple-200">Curated Collection</span>
                <h1 class="text-4xl lg:text-5xl font-bold mb-4">Explore Gift Ideas</h1>
                <p class="text-lg text-purple-100">Discover our hand-picked selection of perfect gifts for your loved ones. Make every moment special with a personalized touch.</p>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="mb-16">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Featured Gifts</h2>
            <span class="text-gray-500">{{ $products->total() }} items</span>
        </div>

        @if($products->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" data-aos="fade-up">
                @foreach($products as $index => $product)
                @php
                    $bgColors = ['bg-amber-50', 'bg-slate-100', 'bg-emerald-50', 'bg-gray-100'];
                    $bgColor = $bgColors[$index % 4];
                @endphp
                <x-product-card :product="$product" :bgColor="$bgColor" />
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-16 bg-gray-50 rounded-2xl">
                <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-gift text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">No gifts found</h3>
                <p class="text-gray-500 mb-6">Check back later for our latest gift collection.</p>
                <a href="{{ route('products.index') }}" class="inline-block bg-purple-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-purple-700 transition">
                    Browse All Products
                </a>
            </div>
        @endif
    </div>
    
    <!-- Have Questions Section -->
    <x-have-questions />
</div>
@endsection
