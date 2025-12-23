@extends('layouts.app')

@section('title', 'GiftShop - Customized Gifting Products')

@section('content')
    <!-- Features Carousel Banner -->
    <div class="bg-white border-b border-gray-100 py-4 overflow-hidden group">
        <div class="container mx-auto px-4">
            <div class="relative px-10">
                <!-- Carousel Container - shows 4 items at once -->
                <div id="features-carousel" class="flex items-center overflow-hidden">
                    <div id="carousel-track" class="flex transition-transform duration-500 ease-in-out" style="gap: 0;">
                        <!-- Feature 1 -->
                        <div class="carousel-item flex items-center gap-3 flex-shrink-0 px-4" style="width: 25%;">
                            <div class="w-10 h-10 rounded-full bg-purple-50 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-star text-purple-500"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Gifts Made Simple</h4>
                                <p class="text-xs text-gray-500">Curated, personalized, perfect.</p>
                            </div>
                        </div>

                        <!-- Feature 2 -->
                        <div class="carousel-item flex items-center gap-3 flex-shrink-0 px-4" style="width: 25%;">
                            <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-gem text-blue-500"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Premium Quality</h4>
                                <p class="text-xs text-gray-500">Handcrafted with care.</p>
                            </div>
                        </div>

                        <!-- Feature 3 -->
                        <div class="carousel-item flex items-center gap-3 flex-shrink-0 px-4" style="width: 25%;">
                            <div class="w-10 h-10 rounded-full bg-pink-50 flex items-center justify-center flex-shrink-0">
                                <span class="text-pink-500 text-xs font-bold">NEW</span>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Fresh Arrivals</h4>
                                <p class="text-xs text-gray-500">Latest trends, delivered.</p>
                            </div>
                        </div>

                        <!-- Feature 4 -->
                        <div class="carousel-item flex items-center gap-3 flex-shrink-0 px-4" style="width: 25%;">
                            <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-heart text-green-500"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Loved by All</h4>
                                <p class="text-xs text-gray-500">Trusted, gentle, beloved.</p>
                            </div>
                        </div>

                        <!-- Feature 5 -->
                        <div class="carousel-item flex items-center gap-3 flex-shrink-0 px-4" style="width: 25%;">
                            <div class="w-10 h-10 rounded-full bg-yellow-50 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-shipping-fast text-yellow-500"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Fast Delivery</h4>
                                <p class="text-xs text-gray-500">Quick & reliable shipping.</p>
                            </div>
                        </div>

                        <!-- Feature 6 -->
                        <div class="carousel-item flex items-center gap-3 flex-shrink-0 px-4" style="width: 25%;">
                            <div class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-gift text-red-500"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Gift Wrapping</h4>
                                <p class="text-xs text-gray-500">Beautiful presentation.</p>
                            </div>
                        </div>

                        <!-- Feature 7 -->
                        <div class="carousel-item flex items-center gap-3 flex-shrink-0 px-4" style="width: 25%;">
                            <div class="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-palette text-indigo-500"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Custom Designs</h4>
                                <p class="text-xs text-gray-500">Personalize everything.</p>
                            </div>
                        </div>

                        <!-- Feature 8 -->
                        <div class="carousel-item flex items-center gap-3 flex-shrink-0 px-4" style="width: 25%;">
                            <div class="w-10 h-10 rounded-full bg-teal-50 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-shield-alt text-teal-500"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Secure Checkout</h4>
                                <p class="text-xs text-gray-500">100% safe payments.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Arrows -->
                <button id="carousel-prev" class=" opacity-0 group-hover:opacity-100 absolute left-0 top-2 -translate-y-1/2 w-8 h-8 bg-white shadow-lg border border-gray-200 rounded-full flex items-center justify-center text-gray-500 hover:text-gray-800 hover:bg-gray-50 z-10 transition-all ">
                    <i class="fas fa-chevron-left text-sm"></i>
                </button>
                <button id="carousel-next" class="opacity-0 group-hover:opacity-100 absolute right-0 top-2 -translate-y-1/2 w-8 h-8 bg-white shadow-lg border border-gray-200 rounded-full flex items-center justify-center text-gray-500 hover:text-gray-800 hover:bg-gray-50 z-10 transition-all ">
                    <i class="fas fa-chevron-right text-sm"></i>
                </button>
            </div>

            <!-- Dots Navigation -->
            <div id="carousel-dots" class="flex justify-center gap-2 mt-3">
                <span class="carousel-dot w-2 h-2 rounded-full bg-gray-900 cursor-pointer transition-colors" data-index="0"></span>
                <span class="carousel-dot w-2 h-2 rounded-full bg-gray-300 cursor-pointer transition-colors" data-index="1"></span>
               
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            const track = $('#carousel-track');
            const items = track.find('.carousel-item');
            const totalItems = items.length;
            const itemsPerPage = 4;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            let currentPage = 0;
            let autoScrollInterval;

            function slideTo(page) {
                // Clamp page between 0 and totalPages - 1
                currentPage = Math.max(0, Math.min(page, totalPages - 1));
                
                // Calculate translate percentage (100% = 4 items)
                const translateX = currentPage * -100;
                track.css('transform', `translateX(${translateX}%)`);
                
                updateDots();
            }

            function updateDots() {
                $('.carousel-dot').removeClass('bg-gray-900').addClass('bg-gray-300');
                $(`.carousel-dot[data-index="${currentPage}"]`).removeClass('bg-gray-300').addClass('bg-gray-900');
            }

            function startAutoScroll() {
                autoScrollInterval = setInterval(function() {
                    if (currentPage >= totalPages - 1) {
                        slideTo(0);
                    } else {
                        slideTo(currentPage + 1);
                    }
                }, 4000);
            }

            function stopAutoScroll() {
                clearInterval(autoScrollInterval);
            }

            // Navigation buttons
            $('#carousel-next').click(function() {
                stopAutoScroll();
                if (currentPage >= totalPages - 1) {
                    slideTo(0); // Loop back to start
                } else {
                    slideTo(currentPage + 1);
                }
                startAutoScroll();
            });

            $('#carousel-prev').click(function() {
                stopAutoScroll();
                if (currentPage <= 0) {
                    slideTo(totalPages - 1); // Loop to end
                } else {
                    slideTo(currentPage - 1);
                }
                startAutoScroll();
            });

            // Dots navigation
            $('.carousel-dot').click(function() {
                stopAutoScroll();
                slideTo($(this).data('index'));
                startAutoScroll();
            });

            // Pause on hover
            $('#features-carousel').hover(
                function() { stopAutoScroll(); },
                function() { startAutoScroll(); }
            );

            // Start auto-scroll
            startAutoScroll();
        });

        // Category filter button styling
        $('.category-filter-btn').click(function() {
            $('.category-filter-btn').removeClass('active bg-gray-900 text-white border-gray-900').addClass('text-gray-700 border-gray-300');
            $(this).addClass('active bg-gray-900 text-white border-gray-900').removeClass('text-gray-700 border-gray-300');
        });

        // Save Big Category Carousel
        const savebigTrack = $('#savebig-track');
        const savebigItems = $('.savebig-item');
        const savebigPrev = $('#savebig-prev');
        const savebigNext = $('#savebig-next');
        const savebigDots = $('.savebig-dot');
        let savebigPage = 0;
        const savebigItemsPerPage = 5;
        const savebigTotalPages = Math.ceil(savebigItems.length / savebigItemsPerPage);

        function savebigSlideTo(page) {
            const itemWidth = savebigItems.first().outerWidth(true);
            const offset = page * savebigItemsPerPage * itemWidth;
            savebigTrack.css('transform', `translateX(-${offset}px)`);
            
            savebigDots.removeClass('bg-gray-900').addClass('bg-gray-300');
            savebigDots.eq(page).removeClass('bg-gray-300').addClass('bg-gray-900');
        }

        savebigPrev.click(function() {
            savebigPage = savebigPage > 0 ? savebigPage - 1 : savebigTotalPages - 1;
            savebigSlideTo(savebigPage);
        });

        savebigNext.click(function() {
            savebigPage = savebigPage < savebigTotalPages - 1 ? savebigPage + 1 : 0;
            savebigSlideTo(savebigPage);
        });

        savebigDots.click(function() {
            savebigPage = $(this).data('index');
            savebigSlideTo(savebigPage);
        });
    </script>
    @endpush

    @push('styles')
    <style>
        .category-filter-btn.active {
            background-color: #111827;
            color: white;
            border-color: #111827;
        }
        
        /* Feature Panels Hover Effect - Fixed divs, only image scales */
        .feature-panels .feature-panel {
            width: 50%;
        }
        
        .feature-panels .feature-panel img {
            transition: transform 0.7s ease-in-out;
        }
        
        .feature-panels .feature-panel:hover img {
            transform: scale(1.3);
        }
    </style>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Hero Search Dropdown
            const heroSearchInput = document.getElementById('hero-search-input');
            const heroDropdown = document.getElementById('hero-search-dropdown');
            
            if (heroSearchInput && heroDropdown) {
                const searchForm = heroSearchInput.closest('form');
                
                // Show dropdown on focus
                heroSearchInput.addEventListener('focus', function() {
                    heroDropdown.classList.remove('hidden');
                    // Remove bottom rounding when dropdown is open
                    if (searchForm) {
                        searchForm.classList.remove('rounded-lg');
                        searchForm.classList.add('rounded-t-lg');
                    }
                });
                
                // Hide dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    const searchContainer = heroSearchInput.closest('.max-w-10xl');
                    if (!searchContainer.contains(e.target)) {
                        heroDropdown.classList.add('hidden');
                        // Restore full rounding when dropdown is closed
                        if (searchForm) {
                            searchForm.classList.remove('rounded-t-lg');
                            searchForm.classList.add('rounded-lg');
                        }
                    }
                });
            }
            
            // Hero Products Carousel
            const heroTrack = document.getElementById('hero-products-track');
            const heroDots = document.querySelectorAll('.hero-carousel-dot');
            const heroPrev = document.getElementById('hero-carousel-prev');
            const heroNext = document.getElementById('hero-carousel-next');
            let heroSlide = 0;
            const heroTotalSlides = heroDots.length;
            
            function updateHeroCarousel() {
                if (heroTrack) {
                    heroTrack.style.transform = `translateX(-${heroSlide * 100}%)`;
                }
                heroDots.forEach((dot, index) => {
                    if (index === heroSlide) {
                        dot.classList.remove('bg-gray-300');
                        dot.classList.add('bg-gray-900');
                    } else {
                        dot.classList.remove('bg-gray-900');
                        dot.classList.add('bg-gray-300');
                    }
                });
            }
            
            heroDots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    heroSlide = index;
                    updateHeroCarousel();
                });
            });
            
            if (heroPrev) {
                heroPrev.addEventListener('click', () => {
                    heroSlide = heroSlide > 0 ? heroSlide - 1 : heroTotalSlides - 1;
                    updateHeroCarousel();
                });
            }
            
            if (heroNext) {
                heroNext.addEventListener('click', () => {
                    heroSlide = heroSlide < heroTotalSlides - 1 ? heroSlide + 1 : 0;
                    updateHeroCarousel();
                });
            }
            
            // Custom Category Dropdown
            const categoryTrigger = document.getElementById('category-trigger');
            const categoryOptions = document.getElementById('category-options');
            const categorySelected = document.getElementById('category-selected');
            const categoryInput = document.getElementById('category-input');
            const categoryArrow = document.getElementById('category-arrow');
            const categoryContainer = document.getElementById('category-dropdown-container');
            
            if (categoryTrigger && categoryOptions) {
                // Toggle dropdown on click
                categoryTrigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    categoryOptions.classList.toggle('hidden');
                    categoryArrow.classList.toggle('rotate-180');
                });
                
                // Handle option selection
                document.querySelectorAll('.category-option').forEach(option => {
                    option.addEventListener('click', function(e) {
                        e.stopPropagation();
                        const value = this.dataset.value;
                        const name = this.dataset.name;
                        
                        categorySelected.textContent = name;
                        categoryInput.value = value;
                        categoryOptions.classList.add('hidden');
                        categoryArrow.classList.remove('rotate-180');
                    });
                });
                
                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!categoryContainer.contains(e.target)) {
                        categoryOptions.classList.add('hidden');
                        categoryArrow.classList.remove('rotate-180');
                    }
                });
            }
        });
    </script>
    @endpush

    <!-- Hero Section -->
    <div class="relative h-screen flex items-center justify-center" style="overflow: visible;" >
        <!-- Background Image -->
        <div class="absolute   inset-0 z-0" >
            <img src="{{ asset('assets/COXCOX Satin Ribbon.avif') }}" 
                 alt="Gift Background" 
                 class="w-full h-full object-cover ">
            <!-- Dark Overlay -->
            <div class="absolute inset-0 bg-black/70" style="background-color: rgba(0, 0, 0, 0.3);" ></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 text-center px-4 pt-16 max-w-10xl mx-auto" data-aos="fade-up">
            <!-- Heading -->
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4">
                <span class="italic" style="background: linear-gradient(135deg, #798bdbff 0%, #8e63b9ff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">GIFTS</span>
                <span class="text-gray-100"> AT YOUR</span>
                <br>
                <span class="text-gray-100">FINGERTIPS</span>
            </h1>

            <!-- Subtitle -->
            <p class="text-gray-100 text-lg mb-8 max-w-xl mx-auto">
                Explore a curated selection of customized gift products for effortless gifting and care.
            </p>

            <!-- Search Bar -->
            <div class="max-w-10xl mx-auto relative">
                <form action="{{ route('products.index') }}" method="GET" class="flex items-stretch bg-white rounded-lg shadow-lg">
                    <!-- Custom Category Dropdown -->
                    <div class="relative border-r border-gray-200" id="category-dropdown-container">
                        <div class="px-4 py-3 cursor-pointer" id="category-trigger">
                            <span class="block text-xs font-semibold text-gray-900 uppercase tracking-wide">Category</span>
                            <div class="flex items-center gap-2">
                                <span id="category-selected" class="text-gray-600 text-sm">All</span>
                                <i class="fas fa-chevron-down text-gray-400 text-xs transition-transform" id="category-arrow"></i>
                            </div>
                        </div>
                        
                        <!-- Dropdown Options Panel -->
                        <div id="category-options" class="hidden absolute top-full left-0 w-48 bg-white rounded-lg shadow-xl border border-gray-100 py-2 z-50" style="margin-top: 2px;">
                            <div class="category-option px-3 py-2 mx-2 rounded-lg hover:bg-purple-50 cursor-pointer text-sm text-gray-700 transition-colors" data-value="" data-name="All">
                                All Categories
                            </div>
                            @foreach($categories as $category)
                            <div class="category-option px-3 py-2 mx-2 rounded-lg hover:bg-purple-50 cursor-pointer text-sm text-gray-700 transition-colors" data-value="{{ $category->slug }}" data-name="{{ $category->name }}">
                                {{ $category->name }}
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Hidden input for form submission -->
                        <input type="hidden" name="category" id="category-input" value="">
                    </div>

                    <!-- Search Input -->
                    <input type="text" 
                           name="search" 
                           id="hero-search-input"
                           placeholder="Search 100+ customized gift products" 
                           class="flex-grow px-4 py-4 text-gray-700 placeholder-gray-400 focus:outline-none"
                           autocomplete="off">

                    <!-- Search Button -->
                    <button type="submit" class="bg-gray-900 text-white px-6 hover:bg-gray-800 transition-colors flex items-center justify-center rounded-r-lg">
                        <i class="fas fa-search text-lg"></i>
                    </button>
                </form>
                
                <!-- Hero Search Dropdown -->
                <div id="hero-search-dropdown" class="hidden overflow-y-auto absolute left-0 right-0 top-full bg-white rounded-b-2xl shadow-2xl p-6" style="z-index: 9999;">
                    <!-- Popular Searches -->
                    <div class="mb-6">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-3">Popular Searches</h3>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('products.index') }}?search=personalized" class="px-4 py-2 bg-gray-100 rounded-full text-sm text-gray-700 hover:bg-gray-200 transition-colors">Personalized Gifts</a>
                            <a href="{{ route('products.index') }}?search=mug" class="px-4 py-2 bg-gray-100 rounded-full text-sm text-gray-700 hover:bg-gray-200 transition-colors">Mugs</a>
                            <a href="{{ route('products.index') }}?search=frame" class="px-4 py-2 bg-gray-100 rounded-full text-sm text-gray-700 hover:bg-gray-200 transition-colors">Frames</a>
                            <a href="{{ route('products.index') }}?search=gift" class="px-4 py-2 bg-gray-100 rounded-full text-sm text-gray-700 hover:bg-gray-200 transition-colors">Gift Boxes</a>
                        </div>
                    </div>
                    
                    <!-- Popular Products -->
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-3">Popular Products</h3>
                        <div class="relative overflow-hidden group" id="hero-products-carousel">
                            <div class="flex transition-transform duration-300 ease-out" id="hero-products-track">
                                @php
                                    $heroProducts = $featuredProducts->take(10);
                                    $heroChunks = $heroProducts->chunk(5);
                                @endphp
                                
                                @foreach($heroChunks as $chunkIndex => $chunk)
                                <div class="flex-shrink-0 w-full grid grid-cols-5 gap-4">
                                    @foreach($chunk as $product)
                                    <a href="{{ route('products.show', $product->slug) }}" class="group/item">
                                        <div class="bg-gray-100 rounded-xl overflow-hidden h-32 mb-2">
                                            <img src="{{ $product->primaryImage?->image_url ?? asset('images/default-product.png') }}" 
                                                 alt="{{ $product->name }}" 
                                                 class="w-full h-full object-cover group-hover/item:scale-110 transition-transform duration-300">
                                        </div>
                                        <p class="font-medium text-sm text-gray-900">{{ Str::limit($product->name, 18) }}</p>
                                        <p class="text-gray-500 text-sm">${{ number_format($product->price, 2) }}</p>
                                    </a>
                                    @endforeach
                                </div>
                                @endforeach
                            </div>
                            
                            <!-- Arrow Navigation -->
                            <button id="hero-carousel-prev" class="absolute left-0 top-16 -translate-x-4 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-gray-100 transition-all z-10 opacity-0 group-hover:opacity-100">
                                <i class="fas fa-chevron-left text-gray-600 text-sm"></i>
                            </button>
                            <button id="hero-carousel-next" class="absolute right-0 top-16 translate-x-4 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-gray-100 transition-all z-10 opacity-0 group-hover:opacity-100">
                                <i class="fas fa-chevron-right text-gray-600 text-sm"></i>
                            </button>
                        </div>
                        
                        <!-- Pagination Dots -->
                        <div class="flex justify-center gap-2 mt-4" id="hero-carousel-dots">
                            @foreach($heroChunks as $index => $chunk)
                            <button class="hero-carousel-dot w-2 h-2 rounded-full transition-colors {{ $index === 0 ? 'bg-gray-900' : 'bg-gray-300' }}" 
                                    data-index="{{ $index }}"></button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="container mx-auto px-10">

    <!-- Hot Gift Picks Section (Category Based) -->
    <div class="my-16">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-8" data-aos="fade-up">
            <div class="mb-4 md:mb-0">
                <h2 class="text-2xl  text-gray-800 uppercase tracking-wide mb-2">Hot Gift Picks</h2>
                <p class="text-gray-500 max-w-md">
                    Shop our bestselling customized gifts for a perfect present, from personalized items to unique creations.
                </p>
            </div>
            <a href="{{ route('products.index') }}" 
               class="inline-flex items-center gap-2 bg-gray-900 text-white px-6 py-3 rounded-md font-medium hover:bg-gray-300 hover:text-black transition-colors self-start">
                Shop Bestsellers
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <!-- Category Filter Buttons -->
        <div class="flex flex-wrap gap-2 mb-8" data-aos="fade-up" data-aos-delay="100">
            <button class="category-filter-btn active px-4 py-2 rounded-full border border-gray-300 text-sm font-medium transition-colors hover:bg-gray-900 hover:text-white hover:border-gray-900" data-category="all">
                All
            </button>
            @foreach($categories as $category)
            <button class="category-filter-btn px-4 py-2 rounded-full border border-gray-300 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-900 hover:text-white hover:border-gray-900" data-category="{{ $category->slug }}">
                {{ $category->name }}
            </button>
            @endforeach
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-aos="fade-up" data-aos-delay="200">
            @foreach($featuredProducts as $index => $product)
            @php
                $bgColors = ['bg-amber-50', 'bg-slate-100', 'bg-emerald-50', 'bg-gray-100'];
                $bgColor = $bgColors[$index % 4];
            @endphp
            <x-product-card :product="$product" :bgColor="$bgColor" :showAddToCart="false" />
            @endforeach
        </div>
    </div>

    <!-- Featured Products -->
    <div class="my-12">
        <div class="flex justify-between items-center mb-8" data-aos="fade-up">
            <h2 class="text-xl text-gray-800 font-bold">Featured Products</h2>
            <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-gray-800 font-semibold">
                View All →
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" data-aos="fade-up" data-aos-delay="100">
            @foreach($featuredProducts as $index => $product)
            @php
                $bgColors = ['bg-amber-50', 'bg-slate-100', 'bg-emerald-50', 'bg-gray-100'];
                $bgColor = $bgColors[$index % 4];
            @endphp
            <x-product-card :product="$product" :bgColor="$bgColor" />
            @endforeach
        </div>
    </div>

 

      <!-- Save Big Section -->
    <div class="my-16 py-12 bg-gray-200  -mx-10 px-10 ">
        <!-- Header -->
        <div class="text-center mb-10" data-aos="zoom-in">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                UP TO 60% OFF
                <svg class="inline-block w-16 h-8 -mt-4 ml-2" viewBox="0 0 100 30" fill="none">
                    <path d="M5 25 Q 30 5, 50 15 T 95 5" stroke="#8B5CF6" stroke-width="4" fill="none" stroke-linecap="round"/>
                </svg>
            </h2>
            <p class="text-gray-600 max-w-lg mx-auto mb-6">
                Save big with discounts of up to 60%. Shop our top <span class="text-purple-600 font-medium">gift products</span> at unbeatable prices while supplies last.
            </p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-gray-900 text-white px-6 py-3 rounded-full font-medium hover:bg-gray-800 transition-colors">
                Shop Now
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <!-- Category Carousel -->
        <div class="relative px-8 group" data-aos="zoom-in">
            <!-- Carousel Navigation Arrows -->
            <button id="savebig-prev" class="absolute group-hover:opacity-100 opacity-0 left-0 top-10 -translate-y-1/2 z-10 w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-gray-100 transition-colors">
                <i class="fas fa-chevron-left text-gray-600"></i>
            </button>
            <button id="savebig-next" class="absolute group-hover:opacity-100 opacity-0 right-0 top-10 -translate-y-1/2 z-10 w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-gray-100 transition-colors">
                <i class="fas fa-chevron-right text-gray-600"></i>
            </button>

            <!-- Carousel Container -->
            <div class="overflow-hidden mx-6">
                <div id="savebig-track" class="flex gap-8 transition-transform duration-500">
                    @foreach($categories as $index => $category)
                    @php
                        $bgColors = [
                            'from-blue-200 to-purple-200',
                            'from-pink-200 to-rose-200', 
                            'from-purple-200 to-indigo-200',
                            'from-amber-200 to-orange-200',
                            'from-emerald-200 to-teal-200',
                            'from-rose-200 to-pink-200',
                            'from-cyan-200 to-blue-200',
                        ];
                        $bgColor = $bgColors[$index % count($bgColors)];
                    @endphp
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="savebig-item flex-shrink-0 text-center group" style="width: calc((100% - 224px) / 5);">
                        <div class="w-24 h-24 md:w-28 md:h-28 mx-auto rounded-full bg-gradient-to-br {{ $bgColor }} flex items-center justify-center mb-3 overflow-hidden transition-all duration-300 group-hover:scale-110 group-hover:shadow-lg">
                            @if($category->image)
                            <img src="{{ Str::startsWith($category->image, 'http') ? $category->image : Storage::url($category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover rounded-full">
                            @else
                            <i class="fas fa-gift text-3xl text-gray-600"></i>
                            @endif
                        </div>
                        <span class="text-sm font-medium text-gray-800 group-hover:text-purple-600 transition-colors uppercase tracking-wide block">{{ Str::limit($category->name, 10) }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
            
            <!-- Carousel Dots -->
            <div id="savebig-dots" class="flex justify-center mt-8 gap-2">
                <span class="savebig-dot w-2 h-2 rounded-full bg-gray-900 cursor-pointer" data-index="0"></span>
                <span class="savebig-dot w-2 h-2 rounded-full bg-gray-300 cursor-pointer" data-index="1"></span>
            </div>
        </div>
    </div>

    <!-- New Arrivals -->
    <div class="my-12">
        <div class="flex justify-between items-center mb-8" data-aos="fade-up">
            <h2 class="text-2xl  uppercase tracking-wide">New Arrivals</h2>
            <a href="{{ route('products.index') }}" class="text-purple-600 hover:text-purple-800 font-semibold">
                View All →
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" data-aos="fade-up" data-aos-delay="100">
            @foreach($newProducts as $index => $product)
            @php
                $bgColors = ['bg-rose-50', 'bg-sky-50', 'bg-lime-50', 'bg-orange-50'];
                $bgColor = $bgColors[$index % 4];
            @endphp
            <x-product-card :product="$product" :bgColor="$bgColor" />
            @endforeach
        </div>
    </div>
    
   <!-- Feature Banner - Two Panel Hover Effect -->
    <div class="my-16 -mx-10">
        <div class="flex h-[500px] overflow-hidden feature-panels">
            <!-- Left Panel -->
            <div class="feature-panel relative overflow-hidden group cursor-pointer" data-aos="fade-right">
                <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=800" 
                     alt="Glow Up and Shine" 
                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                <div class="absolute inset-0 flex flex-col justify-center items-center text-white p-8 panel-content">
                    <h3 class="text-2xl md:text-3xl font-bold uppercase tracking-wider mb-4 transition-all duration-300">Glow Up and Shine</h3>
                    <p class="text-sm md:text-base max-w-sm text-center opacity-0 panel-text transition-all duration-300 mb-4">
                        Transform your gifting game with products that bring out your thoughtful side.
                    </p>
                    <a href="{{ route('products.index') }}" class="opacity-0 panel-btn transition-all duration-300 bg-white text-gray-900 px-6 py-3 rounded-full font-medium hover:bg-gray-100 inline-flex items-center gap-2">
                        Shop Collection
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <!-- Right Panel -->
            <div class="feature-panel relative overflow-hidden group cursor-pointer" data-aos="fade-left">
                <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=800" 
                     alt="Fresh Face Forward" 
                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                <div class="absolute inset-0 flex flex-col justify-center items-center text-white p-8 panel-content">
                    <h3 class="text-2xl md:text-3xl font-bold uppercase tracking-wider mb-4 transition-all duration-300">Fresh Face Forward</h3>
                    <p class="text-sm md:text-base max-w-sm text-center opacity-0 panel-text transition-all duration-300 mb-4">
                        Discover personalized gifts that make every moment special and memorable.
                    </p>
                    <a href="{{ route('products.index') }}" class="opacity-0 panel-btn transition-all duration-300 bg-white text-gray-900 px-6 py-3 rounded-full font-medium hover:bg-gray-100 inline-flex items-center gap-2">
                        Shop Collection
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <script>
            document.querySelectorAll('.feature-panel').forEach(panel => {
                panel.addEventListener('mouseenter', function() {
                    document.querySelectorAll('.feature-panel').forEach(p => {
                        if (p === this) {
                            p.classList.add('expanded');
                            p.classList.remove('shrunk');
                            p.querySelector('.panel-text').style.opacity = '1';
                            p.querySelector('.panel-btn').style.opacity = '1';
                        } else {
                            p.classList.add('shrunk');
                            p.classList.remove('expanded');
                            p.querySelector('.panel-text').style.opacity = '0';
                            p.querySelector('.panel-btn').style.opacity = '0';
                        }
                    });
                });
                panel.addEventListener('mouseleave', function() {
                    // Check if mouse left the entire container
                });
            });
            
            document.querySelector('.feature-panels').addEventListener('mouseleave', function() {
                document.querySelectorAll('.feature-panel').forEach(p => {
                    p.classList.remove('expanded', 'shrunk');
                    p.querySelector('.panel-text').style.opacity = '0';
                    p.querySelector('.panel-btn').style.opacity = '0';
                });
            });
        </script>
    </div>

    <!-- About Us Section - Scroll Reveal -->
    <div class="my-20 py-16 bg-gray-100 -mx-10 px-10">
        <div class="flex flex-col md:flex-row items-center gap-12 max-w-7xl mx-auto">
            <!-- Left Side - Text -->
            <div class="md:w-1/2" data-aos="fade-right">
                <p class="text-2xl md:text-3xl lg:text-4xl font-bold uppercase leading-relaxed tracking-wide">
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">FALL</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">IN</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">LOVE</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">WITH</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">YOUR</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">GIFTS</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">EVERY</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">DAY.</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">OUR</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">GENTLE,</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">PERSONALIZED</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">GIFT</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">PRODUCTS</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">ARE</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">DESIGNED</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">TO</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">CELEBRATE</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">AND</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">CHERISH,</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">LEAVING</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">YOUR</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">LOVED</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">ONES</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">FEELING</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">SPECIAL,</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">APPRECIATED,</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">AND</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">DEEPLY</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">CARED</span>
                    <span class="scroll-reveal-word text-gray-300 transition-colors duration-500">FOR</span>
                </p>
                <a href="{{ route('about') }}" class="inline-block mt-8 text-purple-600 font-semibold border-b-2 border-purple-600 pb-1 hover:text-purple-800 hover:border-purple-800 transition-colors">
                    Our Story
                </a>
            </div>
            
            <!-- Right Side - Image -->
            <div class="md:w-1/2" data-aos="fade-left">
                <div class="rounded-2xl overflow-hidden shadow-xl">
                    <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=800" 
                         alt="About GiftShop" 
                         class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Scroll Reveal for About Section - Based on scroll position
        document.addEventListener('DOMContentLoaded', function() {
            const words = document.querySelectorAll('.scroll-reveal-word');
            const aboutSection = document.querySelector('.scroll-reveal-word')?.closest('.my-20');
            
            if (!aboutSection || words.length === 0) return;
            
            function updateWordsOnScroll() {
                const sectionRect = aboutSection.getBoundingClientRect();
                const windowHeight = window.innerHeight;
                
                // Calculate scroll progress through the section (0 to 1)
                const sectionTop = sectionRect.top;
                const sectionHeight = sectionRect.height;
                
                // Start revealing when section comes into view, complete when section is at top
                const scrollProgress = Math.max(0, Math.min(1, (windowHeight - sectionTop) / (windowHeight + sectionHeight * 0.5)));
                
                // Calculate how many words should be revealed based on scroll progress
                const wordsToReveal = Math.floor(scrollProgress * words.length);
                
                words.forEach((word, index) => {
                    if (index < wordsToReveal) {
                        word.classList.remove('text-gray-300');
                        word.classList.add('text-gray-900');
                    } else {
                        word.classList.remove('text-gray-900');
                        word.classList.add('text-gray-300');
                    }
                });
            }
            
            // Listen to scroll events
            window.addEventListener('scroll', updateWordsOnScroll);
            // Initial check
            updateWordsOnScroll();
        });
    </script>

    <!-- Shop Now Pay Later Banner -->
    <div class="my-16 -mx-10 relative overflow-hidden" data-aos="fade-up" style="background: linear-gradient(135deg, #be185d 0%, #dc2626 50%, #ea580c 100%);">
        <div class="flex items-center justify-between h-40 md:h-52 px-8 md:px-16 relative">
            <!-- Left Products -->
            <div class="flex items-center gap-4 z-10">
                <span class="text-yellow-300 text-3xl animate-pulse">✦</span>
                <div class="flex items-end gap-2">
                    <div class="w-20 h-20 md:w-28 md:h-28 rounded-lg overflow-hidden shadow-lg transform -rotate-6">
                        <img src="https://images.unsplash.com/photo-1627123424574-724758594e93?w=200" alt="Product" class="w-full h-full object-cover">
                    </div>
                    <div class="w-16 h-24 md:w-20 md:h-32 rounded-lg overflow-hidden shadow-lg transform rotate-12 -ml-4">
                        <img src="https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=200" alt="Product" class="w-full h-full object-cover">
                    </div>
                </div>
                <span class="text-yellow-300 text-2xl">✧</span>
            </div>
            
            <!-- Center Text -->
            <div class="absolute inset-0 flex items-center justify-center text-center z-20">
                <div>
                    <h2 class="text-3xl md:text-5xl font-bold">
                        <span class="text-white" style="font-family: 'Georgia', serif; font-style: italic;">Shop</span>
                        <span class="text-pink-200" style="font-family: 'Georgia', serif;">Now.</span>
                    </h2>
                    <h2 class="text-3xl md:text-5xl font-bold -mt-2">
                        <span class="text-white" style="font-family: 'Georgia', serif;">Pay</span>
                        <span class="text-yellow-300" style="font-family: 'Brush Script MT', cursive; font-size: 1.2em;">Later</span>
                        <span class="text-pink-200 text-lg">✦</span>
                    </h2>
                </div>
            </div>
            
            <!-- Right Products -->
            <div class="flex items-center gap-4 z-10">
                <div class="flex items-end gap-2">
                    <div class="w-16 h-24 md:w-20 md:h-32 rounded-lg overflow-hidden shadow-lg transform -rotate-12">
                        <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=200" alt="Product" class="w-full h-full object-cover">
                    </div>
                    <div class="w-20 h-20 md:w-28 md:h-28 rounded-full overflow-hidden shadow-lg transform rotate-6">
                        <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=200" alt="Product" class="w-full h-full object-cover">
                    </div>
                </div>
                <span class="text-yellow-300 text-2xl font-bold" style="font-family: 'Comic Sans MS', cursive;">POW!</span>
            </div>
        </div>
        
        <!-- Decorative sparkles -->
        <div class="absolute top-4 left-1/4 text-pink-200 text-xl opacity-50">✦</div>
        <div class="absolute bottom-4 right-1/3 text-pink-200 text-xl opacity-50">✧</div>
    </div>

    
    <!-- Excellence in Gifts Collection -->
    <div class="my-16 px-10" data-aos="fade-up">
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Left Side - Featured Image with Text -->
            <div class="lg:w-1/2 relative rounded-2xl overflow-hidden min-h-[500px]">
                <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=800" 
                     alt="Excellence Collection" 
                     class="w-full h-full object-cover absolute inset-0">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-8 text-white">
                    <h2 class="text-3xl md:text-4xl font-bold uppercase tracking-wide mb-4">Excellence in Gifts</h2>
                    <p class="text-gray-200 mb-6 max-w-md">
                        Our collection blends thoughtful designs and premium quality to deliver memorable gifting experiences.
                    </p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-white text-gray-900 px-6 py-3 rounded-full font-medium hover:bg-gray-100 transition-colors">
                        Shop Collection
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <!-- Right Side - 2x2 Product Grid -->
            <div class="lg:w-1/2 grid grid-cols-2 gap-4">
                @foreach($featuredProducts->take(4) as $product)
                <a href="{{ route('products.show', $product->slug) }}" class="group">
                    <div class="bg-gray-100 rounded-xl overflow-hidden h-48 relative">
                        <img src="{{ $product->primaryImage?->image_url ?? asset('images/default-product.png') }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    </div>
                    <div class="flex justify-between items-center mt-3 px-1">
                        <span class="text-sm text-purple-600 font-medium truncate">{{ $product->name }}</span>
                        <span class="text-sm font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Latest Collection - Mouse Following Carousel -->
    <div class="my-16 py-12 bg-gray-100 -mx-10 px-10 overflow-hidden">
        <h2 class="text-center text-xl uppercase tracking-widest text-gray-600 mb-8" data-aos="fade-up">Latest Collection</h2>
        
        <div id="mouse-carousel" class="relative overflow-x-hidden overflow-y-visible py-12" style="height: 400px;">
            <div id="mouse-carousel-track" class="flex gap-4 absolute transition-transform duration-150 ease-out" style="left: 50%; transform: translateX(-50%);">
                @php
                    $carouselProducts = $featuredProducts->take(8);
                    $centerIndex = 3;
                @endphp
                @foreach($carouselProducts as $index => $product)
                <div class="mouse-carousel-item flex-shrink-0 w-56 h-72 rounded-2xl overflow-hidden relative transition-all duration-300 hover:scale-125 hover:z-50 hover:shadow-2xl {{ $index == $centerIndex ? 'scale-110 z-20' : 'scale-95 opacity-100' }}" data-index="{{ $index }}">
                    <img src="{{ $product->primaryImage?->image_url ?? 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=400' }}" 
                         alt="{{ $product->name }}" 
                         class="w-full h-full object-cover">
                    
                    <!-- Hover overlay with text -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4">
                        <h3 class="text-white font-bold uppercase tracking-wider mb-2">{{ Str::limit($product->name, 15) }}</h3>
                        <a href="{{ route('products.show', $product->slug) }}" class="inline-flex items-center gap-2 bg-white text-gray-900 text-sm px-4 py-2 rounded-full font-medium hover:bg-gray-100 transition-colors w-fit">
                            Shop Collection
                            <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    
    
    <!-- Your Gift Journey Section -->
    <div class="my-16 px-10">
        <div class="flex flex-col lg:flex-row gap-12 items-center">
            <!-- Left Side - Image -->
            <div class="lg:w-1/2" data-aos="fade-right">
                <div class="rounded-3xl overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=800" 
                         alt="Your Gift Journey" 
                         class="w-full h-[500px] object-cover">
                </div>
            </div>
            
            <!-- Right Side - Features -->
            <div class="lg:w-1/2" data-aos="fade-left">
                <h2 class="text-xl md:text-4xl  uppercase tracking-wide mb-4">Your Gift Journey</h2>
                <p class="text-gray-600 mb-10">Embark on a memorable gift-giving experience.</p>
                
                <!-- Features Grid -->
                <div class="grid grid-cols-2 gap-8 mb-10">
                    <!-- Feature 1 -->
                     <div class="text-center">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br from-pink-200 to-purple-200 flex items-center justify-center shadow-lg" style="box-shadow: 0 0 20px rgba(223, 195, 71, 0.5);">
                            <i class="fas fa-heart text-orange-500 text-xl"></i>
                        </div>
                        <h4 class="font-bold uppercase text-sm tracking-wide mb-2">Personalized Touch</h4>
                        <p class="text-gray-500 text-xs">Add custom messages, names, and dates to make every gift uniquely special and heartfelt.</p>
                    </div>
                     <!-- <i class="fas fa-heart text-orange-500 text-xl"></i> -->
                    <!-- Feature 2 -->
                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br from-pink-200 to-purple-200 flex items-center justify-center shadow-lg" style="box-shadow: 0 0 20px rgba(168, 85, 247, 0.5);">
                            <i class="fas fa-star text-purple-500 text-xl"></i>
                        </div>
                        <h4 class="font-bold uppercase text-sm tracking-wide mb-2">Memorable Moments</h4>
                        <p class="text-gray-500 text-xs">Create lasting memories with gifts that celebrate life's most precious occasions.</p>
                    </div>
                    
                    <!-- Feature 3 -->
                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br from-yellow-200 to-green-200 flex items-center justify-center shadow-lg" style="box-shadow: 0 0 20px rgba(34, 197, 94, 0.5);">
                            <i class="fas fa-award text-green-500 text-xl"></i>
                        </div>
                        <h4 class="font-bold uppercase text-sm tracking-wide mb-2">Quality Assured</h4>
                        <p class="text-gray-500 text-xs">Premium materials and expert craftsmanship ensure every gift meets the highest standards.</p>
                    </div>
                    
                    <!-- Feature 4 -->
                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br from-purple-200 to-blue-200 flex items-center justify-center shadow-lg" style="box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);">
                            <i class="fas fa-gift text-blue-500 text-xl"></i>
                        </div>
                        <h4 class="font-bold uppercase text-sm tracking-wide mb-2">Curated Selection</h4>
                        <p class="text-gray-500 text-xs">Hand-picked collections designed to match every personality and special occasion.</p>
                    </div>
                </div>
                
                <!-- Shop Gifts Button -->
                <div class="text-center">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-gray-900 text-white px-8 py-3 rounded-full font-medium hover:bg-gray-800 transition-colors">
                        Shop Gifts
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- This Week's Favorite Section -->
    <div class="my-16 px-10" data-aos="fade-up">
        <div class="mb-8" data-aos="fade-up">
            <h2 class="text-2xl   uppercase tracking-wide">This Week's Favorite</h2>
            <p class="text-gray-600 mt-2">Check out our spotlight product of the week. It's handpicked<br>for its <span class="text-purple-600">quality</span>, <span class="text-purple-600">style</span>, and <span class="text-purple-600">popularity</span>.</p>
        </div>
        
        @php
            $favoriteProduct = $featuredProducts->first();
        @endphp
        
        @if($favoriteProduct)
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Side - Product Images -->
            <div class="lg:w-2/3 flex gap-4">
                <!-- Main Product Image -->
                <div class="w-1/2 bg-gray-50 rounded-2xl overflow-hidden h-[450px]">
                    <img src="{{ $favoriteProduct->primaryImage?->image_url ?? 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=400' }}" 
                         alt="{{ $favoriteProduct->name }}" 
                         class="w-full h-full object-cover">
                </div>
                <!-- Secondary Image -->
                <div class="w-1/2 bg-gray-50 rounded-2xl overflow-hidden h-[450px]">
                    <img src="{{ $favoriteProduct->primaryImage?->image_url ?? 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=400' }}" 
                         alt="{{ $favoriteProduct->name }}" 
                         class="w-full h-full object-cover">
                </div>
            </div>
            
            <!-- Right Side - Product Details -->
            <div class="lg:w-1/3">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-xl font-bold uppercase">{{ $favoriteProduct->name }}</h3>
                    @if($favoriteProduct->created_at->diffInDays(now()) < 30)
                    <span class="text-pink-500 text-sm font-medium">NEW</span>
                    @endif
                </div>
                
                <p class="text-gray-500 text-sm mb-4">{{ Str::limit($favoriteProduct->description, 50) ?? 'Premium quality gift for every occasion.' }}</p>
                
                <div class="flex justify-between items-center mb-6">
                    <span class="text-2xl font-bold">${{ number_format($favoriteProduct->price, 2) }}</span>
                    <span class="text-gray-400 text-sm">SKU: {{ $favoriteProduct->sku }}</span>
                </div>
                
                <!-- Choose Your Design -->
                <div class="mb-4">
                    <p class="text-sm font-semibold uppercase mb-2">Choose Your Design</p>
                    <div class="border border-gray-200 rounded-lg p-3 flex items-center justify-between cursor-pointer hover:border-gray-400 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-gray-100 rounded flex items-center justify-center">
                                <i class="fas fa-box text-gray-400"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium">Size</p>
                                <p class="text-xs text-gray-500">Standard</p>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400"></i>
                    </div>
                </div>
                
                <!-- Stock Status -->
                <div class="flex items-center gap-2 mb-6">
                    <i class="fas fa-check-circle text-green-500"></i>
                    <span class="text-sm font-medium">{{ $favoriteProduct->stock_quantity }} IN STOCK</span>
                </div>
                
                <!-- Quantity and Add to Cart -->
                <div class="flex gap-4 mb-6">
                    <div class="flex items-center border border-gray-200 rounded-lg">
                        <button class="px-4 py-3 hover:bg-gray-100 transition-colors" onclick="this.nextElementSibling.stepDown()">−</button>
                        <input type="number" value="1" min="1" max="{{ $favoriteProduct->stock_quantity }}" class="w-12 text-center border-0 focus:ring-0">
                        <button class="px-4 py-3 hover:bg-gray-100 transition-colors" onclick="this.previousElementSibling.stepUp()">+</button>
                    </div>
                    <form action="{{ route('cart.add', $favoriteProduct) }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="w-full bg-gray-900 text-white py-3 px-6 rounded-lg font-medium hover:bg-gray-800 transition-colors flex items-center justify-center gap-2">
                            Add to Cart
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </form>
                </div>
                
                <!-- View Full Details -->
                <a href="{{ route('products.show', $favoriteProduct->slug) }}" class="inline-block text-sm font-semibold border-b-2 border-gray-900 pb-1 hover:text-gray-600 hover:border-gray-600 transition-colors">
                    View Full Details
                </a>
            </div>
        </div>
        @endif
    </div>

    <!-- Customer Reviews Section -->
    <div class="my-16 mx-auto px-10">
        <div class="mb-8" data-aos="fade-up">
            <h2 class="text-2xl   uppercase tracking-wide">Customer Reviews</h2>
            <p class="text-gray-600 mt-2">Hear directly from our satisfied customers. Read their<br>feedback and discover why our products are loved.</p>
        </div>
        
        <!-- Auto-scrolling Reviews Container -->
        <div class="overflow-hidden" id="reviews-container">
            <div class="flex gap-6 animate-scroll" id="reviews-track">
                @php
                    $reviews = [
                        [
                            'text' => 'Absolutely love this gift! The quality is amazing and it arrived beautifully packaged. My friend was so happy when she received it. Perfect for any special occasion.',
                            'product' => $featuredProducts[0] ?? null
                        ],
                        [
                            'text' => 'This personalized item exceeded my expectations! The craftsmanship is incredible and the customization was exactly what I asked for. Highly recommend!',
                            'product' => $featuredProducts[1] ?? null
                        ],
                        [
                            'text' => 'Amazing customer service and fast delivery. The gift was so unique and special. It made my mom cry happy tears on her birthday!',
                            'product' => $featuredProducts[2] ?? null
                        ],
                        [
                            'text' => 'Best gift shop ever! The attention to detail is outstanding. Every gift I\'ve purchased has been a hit with my family and friends.',
                            'product' => $featuredProducts[3] ?? null
                        ],
                        [
                            'text' => 'Beautiful quality and the personalization options are fantastic. This is my go-to shop for all special occasions now!',
                            'product' => $featuredProducts[4] ?? null
                        ],
                        [
                            'text' => 'Absolutely stunning! The recipient was thrilled. Will definitely be ordering again for future celebrations.',
                            'product' => $featuredProducts[5] ?? null
                        ],
                    ];
                @endphp
                
                @foreach($reviews as $review)
                <div class="review-card flex-shrink-0 w-96 bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-shadow">
                    <!-- Quote Icon -->
                    <div class="text-gray-300 text-4xl font-serif mb-4">"</div>
                    
                    <!-- Review Text -->
                    <p class="text-gray-700 text-sm leading-relaxed mb-6">{{ $review['text'] }}</p>
                    
                    <!-- Product Info -->
                    @if($review['product'])
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                        <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden">
                            <img src="{{ $review['product']->primaryImage?->image_url ?? 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=100' }}" 
                                 alt="{{ $review['product']->name }}" 
                                 class="w-full h-full object-cover">
                        </div>
                        <div>
                            <p class="font-semibold text-sm">{{ $review['product']->name }}</p>
                            <p class="text-gray-500 text-xs">${{ number_format($review['product']->price, 2) }}</p>
                        </div>
                    </div>
                    @endif
                </div>
                @endforeach
                
                <!-- Duplicate for seamless loop -->
                @foreach($reviews as $review)
                <div class="review-card flex-shrink-0 w-[500px] bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-lg transition-shadow">
                    <div class="text-gray-300 text-4xl font-serif mb-4">"</div>
                    <p class="text-gray-700 text-sm leading-relaxed mb-6">{{ $review['text'] }}</p>
                    @if($review['product'])
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                        <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden">
                            <img src="{{ $review['product']->primaryImage?->image_url ?? 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=100' }}" 
                                 alt="{{ $review['product']->name }}" 
                                 class="w-full h-full object-cover">
                        </div>
                        <div>
                            <p class="font-semibold text-sm">{{ $review['product']->name }}</p>
                            <p class="text-gray-500 text-xs">${{ number_format($review['product']->price, 2) }}</p>
                        </div>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <style>
        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        
        .animate-scroll {
            animation: scroll 30s linear infinite;
        }
        
        #reviews-container:hover .animate-scroll {
            animation-play-state: paused;
        }
    </style>

    <x-have-questions />
    
    <script>
        // Mouse Following Carousel
        document.addEventListener('DOMContentLoaded', function() {
            const carousel = document.getElementById('mouse-carousel');
            const track = document.getElementById('mouse-carousel-track');
            const items = document.querySelectorAll('.mouse-carousel-item');
            
            if (!carousel || !track || items.length === 0) return;
            
            const itemWidth = 240; // width + gap
            const totalWidth = items.length * itemWidth;
            const maxOffset = Math.min((totalWidth / 2) - (carousel.offsetWidth / 2), 300); // Limit max offset to 300px
            
            let isMoving = false;
            
            carousel.addEventListener('mousemove', function(e) {
                if (isMoving) return; // Throttle
                isMoving = true;
                
                requestAnimationFrame(() => {
                    const rect = carousel.getBoundingClientRect();
                    const mouseX = e.clientX - rect.left;
                    const carouselWidth = rect.width;
                    
                    // Calculate position ratio (-1 to 1, where 0 is center)
                    const ratio = Math.max(-1, Math.min(1, (mouseX / carouselWidth - 0.5) * 2));
                    
                    // Calculate offset based on mouse position (clamped)
                    const offset = Math.max(-maxOffset, Math.min(maxOffset, ratio * maxOffset));
                    
                    track.style.transform = `translateX(calc(-50% - ${offset}px))`;
                    
                    isMoving = false;
                });
            });
            
            // Card pop-up on hover
            items.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.25)';
                    this.style.zIndex = '50';
                    this.style.boxShadow = '0 25px 50px -12px rgba(0, 0, 0, 0.25)';
                    this.classList.remove('opacity-80');
                });
                item.addEventListener('mouseleave', function() {
                    this.style.transform = '';
                    this.style.zIndex = '';
                    this.style.boxShadow = '';
                });
            });
        });
    </script>

    <!-- Why Choose Us -->
    <div class="my-12">
        <h2 class="text-3xl font-bold mb-8 text-center">Why Choose GiftShop?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-palette text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Fully Customizable</h3>
                <p class="text-gray-600">Add personal touches with names, dates, and special messages</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-shipping-fast text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Fast Shipping</h3>
                <p class="text-gray-600">Free shipping on orders over $35. Delivery in 3-5 business days</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-award text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Premium Quality</h3>
                <p class="text-gray-600">High-quality materials and craftsmanship for lasting memories</p>
            </div>
        </div>
    </div>
</div>
@endsection