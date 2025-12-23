@extends('layouts.app')

@section('title', 'About Us - GiftShop')

@section('content')
<style>
    .animate-letter {
        opacity: 0;
        display: inline-block;
        animation: letterFadeIn 0.3s ease forwards;
        animation-delay: calc(var(--delay) * 0.08s);
    }
    
    @keyframes letterFadeIn {
        0% {
            opacity: 0;
            transform: translateY(20px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>


<!-- Hero Section - Two Column Layout with Images -->
<section class="w-full">
    <div class="grid grid-cols-1 lg:grid-cols-2" style="min-height: 600px;">
        <!-- Left Panel - Image with Text Overlay -->
        <div class="relative overflow-hidden" style="min-height: 500px;">
            <!-- Background Image -->
            <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=800" 
                 alt="Gift wrapping" 
                 class="absolute inset-0 w-full h-full object-cover">
            
            <!-- Gradient Overlay - Dark from bottom -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-black/10" style="background-color: rgba(0, 0, 0, 0.3);"></div>
            
            <!-- Text Overlay -->
            <div class="relative z-10 h-full flex flex-col justify-end p-8 lg:p-12">
                <span class="text-white text-sm uppercase tracking-widest mb-3" data-aos="fade-up">Our Story</span>
                <h1 class="text-4xl lg:text-5xl font-bold text-white uppercase leading-tight mb-4" id="hero-title">
                    <span class="animate-letter" style="--delay: 0">C</span><span class="animate-letter" style="--delay: 1">R</span><span class="animate-letter" style="--delay: 2">A</span><span class="animate-letter" style="--delay: 3">F</span><span class="animate-letter" style="--delay: 4">T</span><span class="animate-letter" style="--delay: 5">I</span><span class="animate-letter" style="--delay: 6">N</span><span class="animate-letter" style="--delay: 7">G</span><span class="animate-letter" style="--delay: 8"> </span><span class="animate-letter" style="--delay: 9">P</span><span class="animate-letter" style="--delay: 10">E</span><span class="animate-letter" style="--delay: 11">R</span><span class="animate-letter" style="--delay: 12">F</span><span class="animate-letter" style="--delay: 13">E</span><span class="animate-letter" style="--delay: 14">C</span><span class="animate-letter" style="--delay: 15">T</span><br>
                    <span class="animate-letter" style="--delay: 16">G</span><span class="animate-letter" style="--delay: 17">I</span><span class="animate-letter" style="--delay: 18">F</span><span class="animate-letter" style="--delay: 19">T</span><span class="animate-letter" style="--delay: 20">S</span>
                </h1>
                <p class="text-white max-w-md text-lg" data-aos="fade-up">
                    We've been dedicated to offering personalized, high-quality gifts that create lasting memories and bring joy to every occasion.
                </p>
            </div>
        </div>

        <!-- Right Panel - Since Year with Image Background -->
        <div class="relative overflow-hidden flex items-center justify-center" style="min-height: 500px;">
            <!-- Background Image -->
            <img src="https://images.unsplash.com/photo-1513885535751-8b9238bd345a?w=800" 
                 alt="Gifts" 
                 class="absolute inset-0 w-full h-full object-cover">
            
            <!-- Dark Tint Overlay -->
            <div class="absolute inset-0" style="background-color: rgba(0, 0, 0, 0.3);"></div>
            
            <!-- Since Year Text -->
            <div class="text-center relative z-10 p-8">
                <span class="text-5xl lg:text-7xl font-bold italic bg-gradient-to-r from-pink-500 via-purple-500 to-pink-400 bg-clip-text text-transparent drop-shadow-lg">
                    Since
                </span>
                <div class="text-7xl lg:text-9xl font-bold italic text-white" style="text-shadow: 3px 3px 0 #f472b6, 6px 6px 0 rgba(0,0,0,0.1);">
                    2012
                </div>
                <!-- Decorative Stars -->
                <div class="flex justify-center gap-3 mt-4">
                    <span class="text-yellow-400 text-2xl animate-pulse">✦</span>
                    <span class="text-yellow-400 text-xl animate-pulse" style="animation-delay: 0.2s;">✦</span>
                    <span class="text-yellow-400 text-2xl animate-pulse" style="animation-delay: 0.4s;">✦</span>
                </div>
            </div>
            
            <!-- Decorative Lines -->
            <div class="absolute top-16 right-24 text-yellow-400 text-4xl transform rotate-45">✧</div>
            <div class="absolute top-28 right-12 text-yellow-400 text-2xl">✧</div>
            <div class="absolute bottom-20 left-16 text-yellow-400 text-3xl transform -rotate-12">✧</div>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="mb-12" data-aos="fade-up">
            <h2 class="text-xl font-bold text-gray-900 uppercase tracking-wide mb-2">Benefits</h2>
            <p class="text-gray-500 text-lg">Experience the perfect blend of thoughtfulness & quality.</p>
        </div>
        
        <!-- Benefits Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8" data-aos="fade-up">
            <!-- Benefit 1 - Personalized Gifts -->
            <div class="group">
                <div class="overflow-hidden rounded-2xl mb-5" style="height: 350px;">
                    <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=600" 
                         alt="Personalized gifts" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <p class="text-gray-700 leading-relaxed">
                    Every gift can be uniquely personalized with names, dates, or heartfelt messages, making each present one-of-a-kind and truly special.
                </p>
            </div>
            
            <!-- Benefit 2 - Premium Quality -->
            <div class="group">
                <div class="overflow-hidden rounded-2xl mb-5" style="height: 350px;">
                    <img src="https://images.unsplash.com/photo-1513885535751-8b9238bd345a?w=600" 
                         alt="Premium quality" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <p class="text-gray-700 leading-relaxed">
                    We source only the finest materials and work with skilled artisans, ensuring every gift meets our high standards for lasting memories.
                </p>
            </div>
            
            <!-- Benefit 3 - Perfect for Every Occasion -->
            <div class="group">
                <div class="overflow-hidden rounded-2xl mb-5" style="height: 350px;">
                    <img src="https://images.unsplash.com/photo-1607469256872-48074e807b0e?w=600" 
                         alt="Every occasion" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <p class="text-gray-700 leading-relaxed">
                    From birthdays to anniversaries, weddings to holidays, our curated collection has the perfect gift for every special moment in life.
                </p>
            </div>
        </div>
    </div>
</section>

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
                <!-- <a href="{{ route('about') }}" class="inline-block mt-8 text-purple-600 font-semibold border-b-2 border-purple-600 pb-1 hover:text-purple-800 hover:border-purple-800 transition-colors">
                    Our Story
                </a> -->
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

    <!-- Have Any Questions Section -->
    <x-have-questions />


    <!-- Why Choose Us Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Why Gift With Us?</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">We make gift-giving effortless and memorable</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <!-- Feature 1 -->
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-gift text-purple-600 text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Gift Wrapping</h3>
                <p class="text-gray-500 text-sm">Beautiful packaging included free</p>
            </div>
            
            <!-- Feature 2 -->
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-pink-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-truck text-pink-600 text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Fast Delivery</h3>
                <p class="text-gray-500 text-sm">Express shipping available</p>
            </div>
            
            <!-- Feature 3 -->
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-orange-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-heart text-orange-600 text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Made with Love</h3>
                <p class="text-gray-500 text-sm">Handcrafted with care</p>
            </div>
            
            <!-- Feature 4 -->
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-undo text-green-600 text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Easy Returns</h3>
                <p class="text-gray-500 text-sm">30-day hassle-free returns</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-gray-900 text-white" data-aos="fade-left">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl lg:text-5xl font-bold mb-2">12+</div>
                <div class="text-gray-400">Years of Joy</div>
            </div>
            <div>
                <div class="text-4xl lg:text-5xl font-bold mb-2">50K+</div>
                <div class="text-gray-400">Happy Recipients</div>
            </div>
            <div>
                <div class="text-4xl lg:text-5xl font-bold mb-2">1000+</div>
                <div class="text-gray-400">Unique Gifts</div>
            </div>
            <div>
                <div class="text-4xl lg:text-5xl font-bold mb-2">99%</div>
                <div class="text-gray-400">Smiles Delivered</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-purple-600 to-pink-600" data-aos="fade-right">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl lg:text-4xl font-bold text-white mb-6">Ready to Make Someone's Day?</h2>
        <p class="text-white/80 text-lg max-w-2xl mx-auto mb-8">
            Explore our curated collection of unique, customizable gifts that will create unforgettable moments.
        </p>
        <a href="{{ route('products.index') }}" 
           class="inline-flex items-center gap-2 bg-white text-purple-600 px-8 py-4 rounded-xl font-bold hover:bg-gray-100 transition-colors">
            Shop Now
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Scroll Reveal Animation for About Page
    document.addEventListener('DOMContentLoaded', function() {
        const words = document.querySelectorAll('.scroll-reveal-word');
        const section = document.querySelector('.scroll-reveal-word')?.closest('div');
        
        if (!words.length || !section) return;
        
        function updateWords() {
            const sectionRect = section.getBoundingClientRect();
            const windowHeight = window.innerHeight;
            
            // Calculate how far through the section we've scrolled
            const sectionTop = sectionRect.top;
            const sectionHeight = sectionRect.height;
            
            // Start revealing when section enters viewport, complete when it's mostly visible
            const scrollProgress = Math.max(0, Math.min(1, 
                (windowHeight - sectionTop) / (windowHeight + sectionHeight * 0.5)
            ));
            
            // Calculate how many words should be revealed based on scroll progress
            const totalWords = words.length;
            const wordsToReveal = Math.floor(scrollProgress * totalWords * 1.5);
            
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
        
        // Update on scroll
        window.addEventListener('scroll', updateWords);
        
        // Initial check
        updateWords();
    });
</script>
@endpush
