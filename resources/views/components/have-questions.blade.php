<!-- Have Any Questions Section -->
<div class="my-16 px-10" data-aos="fade-up">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Left Side - FAQ Links -->
        <div class="lg:w-1/2">
            <h2 class="text-2xl font-bold uppercase tracking-wide mb-2">Have Any Questions?</h2>
            <p class="text-gray-600 mb-8">Find all the information you need, gathered in one<br>convenient spot.</p>
            
            <!-- FAQ Link -->
            <button onclick="openInfoModal('faq')" class="w-full flex items-center justify-between p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition-all mb-4 group text-left">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-info-circle text-gray-500"></i>
                    </div>
                    <div>
                        <p class="font-semibold">FAQs</p>
                        <p class="text-gray-500 text-sm">Find answers to your questions.</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-gray-400 group-hover:translate-x-1 transition-transform"></i>
            </button>
            
            <!-- Contact Us Link -->
            <button onclick="openInfoModal('contact')" class="w-full flex items-center justify-between p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition-all mb-4 group text-left">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-envelope text-gray-500"></i>
                    </div>
                    <div>
                        <p class="font-semibold">Contact Us</p>
                        <p class="text-gray-500 text-sm">Get in touch with us.</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-gray-400 group-hover:translate-x-1 transition-transform"></i>
            </button>
            
            <!-- Call Us Link -->
            <button onclick="openInfoModal('call')" class="w-full flex items-center justify-between p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition-all group text-left">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-phone text-orange-500"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-orange-500">Call Us</p>
                        <p class="text-gray-500 text-sm">Call us for quick assistance.</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-gray-400 group-hover:translate-x-1 transition-transform"></i>
            </button>
        </div>
        
        <!-- Right Side - Image -->
        <div class="lg:w-1/2">
            <div class="rounded-3xl overflow-hidden h-[400px]" style="background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);">
                <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=600" 
                     alt="Gift Products" 
                     class="w-full h-full object-cover mix-blend-multiply opacity-90">
            </div>
        </div>
    </div>
</div>

<!-- FAQ Modal -->
<div id="faq-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeInfoModal('faq')"></div>
    <div class="absolute right-0 top-0 h-full w-full max-w-md bg-white shadow-2xl transform translate-x-full transition-transform duration-300" id="faq-modal-content">
        <div class="h-full flex flex-col">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-xl font-bold">Frequently Asked Questions</h3>
                <button onclick="closeInfoModal('faq')" class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center transition-colors">
                    <i class="fas fa-times text-gray-500"></i>
                </button>
            </div>
            <!-- Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="space-y-4">
                    <details class="bg-gray-50 rounded-xl p-4">
                        <summary class="font-semibold cursor-pointer">How can I customize my gift?</summary>
                        <p class="mt-3 text-gray-600">You can customize your gift during checkout. Add personalized text, choose colors, and upload images for select products.</p>
                    </details>
                    <details class="bg-gray-50 rounded-xl p-4">
                        <summary class="font-semibold cursor-pointer">What is the delivery time?</summary>
                        <p class="mt-3 text-gray-600">Standard delivery takes 3-5 business days. Express delivery is available for 1-2 business days in select areas.</p>
                    </details>
                    <details class="bg-gray-50 rounded-xl p-4">
                        <summary class="font-semibold cursor-pointer">Can I return a personalized item?</summary>
                        <p class="mt-3 text-gray-600">Personalized items can only be returned if there's a manufacturing defect. Please contact us within 7 days of receiving.</p>
                    </details>
                    <details class="bg-gray-50 rounded-xl p-4">
                        <summary class="font-semibold cursor-pointer">Do you offer gift wrapping?</summary>
                        <p class="mt-3 text-gray-600">Yes! All our products come with complimentary gift wrapping. Premium wrapping options are also available.</p>
                    </details>
                    <details class="bg-gray-50 rounded-xl p-4">
                        <summary class="font-semibold cursor-pointer">How do I track my order?</summary>
                        <p class="mt-3 text-gray-600">Once your order ships, you'll receive an email with tracking information. You can also check order status in your account.</p>
                    </details>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Contact Modal -->
<div id="contact-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeInfoModal('contact')"></div>
    <div class="absolute right-0 top-0 h-full w-full max-w-md bg-white shadow-2xl transform translate-x-full transition-transform duration-300" id="contact-modal-content">
        <div class="h-full flex flex-col">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-xl font-bold">Contact Us</h3>
                <button onclick="closeInfoModal('contact')" class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center transition-colors">
                    <i class="fas fa-times text-gray-500"></i>
                </button>
            </div>
            <!-- Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-purple-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-1">Email Us</h4>
                            <p class="text-gray-600">support@giftshop.com</p>
                            <p class="text-gray-500 text-sm mt-1">We'll respond within 24 hours</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fab fa-whatsapp text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-1">WhatsApp</h4>
                            <p class="text-gray-600">+1 234 567 890</p>
                            <p class="text-gray-500 text-sm mt-1">Chat with us instantly</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-1">Visit Us</h4>
                            <p class="text-gray-600">123 Gift Street, Creative District</p>
                            <p class="text-gray-500 text-sm mt-1">Mon-Sat: 10AM - 8PM</p>
                        </div>
                    </div>
                    <hr class="my-6">
                    <form class="space-y-4">
                        <h4 class="font-semibold">Send us a message</h4>
                        <input type="text" placeholder="Your Name" class="w-full px-4 py-3 bg-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <input type="email" placeholder="Your Email" class="w-full px-4 py-3 bg-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <textarea placeholder="Your Message" rows="4" class="w-full px-4 py-3 bg-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 resize-none"></textarea>
                        <button type="button" class="w-full bg-purple-600 text-white py-3 rounded-xl font-semibold hover:bg-purple-700 transition-colors">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Call Us Modal -->
<div id="call-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeInfoModal('call')"></div>
    <div class="absolute right-0 top-0 h-full w-full max-w-md bg-white shadow-2xl transform translate-x-full transition-transform duration-300" id="call-modal-content">
        <div class="h-full flex flex-col">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-xl font-bold">Call Us</h3>
                <button onclick="closeInfoModal('call')" class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center transition-colors">
                    <i class="fas fa-times text-gray-500"></i>
                </button>
            </div>
            <!-- Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="text-center mb-8">
                    <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-phone text-orange-500 text-3xl"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-900 mb-2">We're here to help!</h4>
                    <p class="text-gray-600">Our support team is available to assist you.</p>
                </div>
                
                <div class="space-y-4">
                    <a href="tel:+1234567890" class="flex items-center justify-between p-4 bg-orange-50 rounded-xl hover:bg-orange-100 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-phone text-white"></i>
                            </div>
                            <div>
                                <p class="font-semibold">Main Line</p>
                                <p class="text-orange-600">+1 234 567 890</p>
                            </div>
                        </div>
                        <i class="fas fa-arrow-right text-orange-500"></i>
                    </a>
                    
                    <a href="tel:+1234567891" class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-gray-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-headset text-white"></i>
                            </div>
                            <div>
                                <p class="font-semibold">Customer Support</p>
                                <p class="text-gray-600">+1 234 567 891</p>
                            </div>
                        </div>
                        <i class="fas fa-arrow-right text-gray-500"></i>
                    </a>
                    
                    <a href="tel:+1234567892" class="flex items-center justify-between p-4 bg-purple-50 rounded-xl hover:bg-purple-100 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-shopping-bag text-white"></i>
                            </div>
                            <div>
                                <p class="font-semibold">Orders & Tracking</p>
                                <p class="text-purple-600">+1 234 567 892</p>
                            </div>
                        </div>
                        <i class="fas fa-arrow-right text-purple-500"></i>
                    </a>
                </div>
                
                <div class="mt-8 p-4 bg-gray-100 rounded-xl">
                    <h5 class="font-semibold mb-2">Business Hours</h5>
                    <div class="text-sm text-gray-600 space-y-1">
                        <p>Monday - Friday: 9:00 AM - 8:00 PM</p>
                        <p>Saturday: 10:00 AM - 6:00 PM</p>
                        <p>Sunday: Closed</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Info Modal Functions
    function openInfoModal(type) {
        const modal = document.getElementById(type + '-modal');
        const content = document.getElementById(type + '-modal-content');
        
        if (modal && content) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Trigger slide-in animation
            setTimeout(() => {
                content.style.transform = 'translateX(0)';
            }, 10);
        }
    }
    
    function closeInfoModal(type) {
        const modal = document.getElementById(type + '-modal');
        const content = document.getElementById(type + '-modal-content');
        
        if (modal && content) {
            content.style.transform = 'translateX(100%)';
            
            // Wait for animation to complete before hiding
            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }, 300);
        }
    }
    
    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeInfoModal('faq');
            closeInfoModal('contact');
            closeInfoModal('call');
        }
    });
</script>
@endpush
