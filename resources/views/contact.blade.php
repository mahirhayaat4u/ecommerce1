@extends('layouts.app')

@section('title', 'Contact Us - GiftShop')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-6xl">
    <!-- Header -->
    <div class="text-center mb-12" data-aos="fade-up">
        <h1 class="text-4xl font-bold text-gray-900 uppercase tracking-wide mb-4">Contact Us</h1>
        <p class="text-gray-600 max-w-xl mx-auto">Get in touch with us for any questions or support. We're here to help.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
        <!-- Left Side - Form -->
        <div data-aos="fade-right">
            <h2 class="text-2xl font-bold uppercase tracking-wide mb-8">Fill The Form</h2>
            
            <form action="#" method="POST" class="space-y-6">
                @csrf
                
                <!-- Name -->
                <div>
                    <label class="block text-sm text-gray-600 mb-2">Name</label>
                    <input type="text" name="name" placeholder="Name" 
                           class="w-full px-4 py-3 bg-gray-100 rounded-lg border-0 focus:ring-2 focus:ring-purple-500 focus:bg-white transition-all">
                </div>
                
                <!-- Email -->
                <div>
                    <label class="block text-sm text-gray-600 mb-2">E-mail</label>
                    <input type="email" name="email" placeholder="E-mail" 
                           class="w-full px-4 py-3 bg-gray-100 rounded-lg border-0 focus:ring-2 focus:ring-purple-500 focus:bg-white transition-all">
                </div>
                
                <!-- Phone Number -->
                <div>
                    <label class="block text-sm text-gray-600 mb-2">Phone Number</label>
                    <input type="tel" name="phone" placeholder="Phone Number" 
                           class="w-full px-4 py-3 bg-gray-100 rounded-lg border-0 focus:ring-2 focus:ring-purple-500 focus:bg-white transition-all">
                </div>
                
                <!-- Message -->
                <div>
                    <label class="block text-sm text-gray-600 mb-2">Message</label>
                    <textarea name="message" rows="5" placeholder="Message" 
                              class="w-full px-4 py-3 bg-gray-100 rounded-lg border-0 focus:ring-2 focus:ring-purple-500 focus:bg-white transition-all resize-none"></textarea>
                </div>
                
                <!-- Terms Checkbox -->
                <div class="flex items-center gap-3">
                    <input type="checkbox" id="terms" name="terms" 
                           class="w-5 h-5 rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                    <label for="terms" class="text-sm text-gray-600">
                        I have read and are agreeing to our <a href="#" class="text-gray-900 underline font-medium">Terms of Use</a> *
                    </label>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" 
                        class="inline-flex items-center gap-2 bg-gray-900 text-white px-8 py-3 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                    Send Request
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>
        </div>
        
        <!-- Right Side - Contact Info -->
        <div class="lg:pl-12" data-aos="fade-left">
            <p class="text-gray-600 italic mb-12">
                Get in touch with us for any questions or support. We're here to help.
            </p>
            
            <!-- Our Address -->
            <div class="mb-8">
                <h3 class="text-sm font-bold uppercase tracking-wide text-gray-900 mb-2">Our Address</h3>
                <p class="text-gray-600">
                    123 Gift Street, Creative District<br>
                    Mumbai, Maharashtra, India
                </p>
            </div>
            
            <!-- Phone Number -->
            <div class="mb-8">
                <h3 class="text-sm font-bold uppercase tracking-wide text-gray-900 mb-2">Phone Number</h3>
                <a href="tel:+919876543210" class="text-gray-600 hover:text-purple-600 transition-colors">
                    +91 98765 43210
                </a>
            </div>
            
            <!-- Email -->
            <div class="mb-8">
                <h3 class="text-sm font-bold uppercase tracking-wide text-gray-900 mb-2">Email</h3>
                <a href="mailto:support@giftshop.com" class="text-gray-600 hover:text-purple-600 transition-colors">
                    support@giftshop.com
                </a>
            </div>
            
            <!-- Social Media -->
            <div>
                <p class="text-gray-600 mb-4">You can write us in any social media.</p>
                <div class="flex items-center gap-4">
                    <a href="#" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-900 hover:text-white transition-all">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-900 hover:text-white transition-all">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-900 hover:text-white transition-all">
                        <i class="fab fa-pinterest-p"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-900 hover:text-white transition-all">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Map Section (Optional) -->
<div class="w-full h-96 bg-gray-200 mt-16" data-aos="fade-up">
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d448194.8211962483!2d77.0932314!3d28.6440837!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd5b347eb62d%3A0x37205b715389640!2sDelhi!5e0!3m2!1sen!2sin!4v1766482076667!5m2!1sen!2sin" 
        width="100%" 
        height="100%" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>

<!-- Have Questions Component -->
<x-have-questions />
@endsection
