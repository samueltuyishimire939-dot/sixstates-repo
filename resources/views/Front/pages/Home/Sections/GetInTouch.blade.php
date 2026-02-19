<section class="py-20 bg-gray-50" id="contact">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12">
            
            <!-- Contact Info -->
            <div>
                <h2 class="text-3xl font-bold text-[#23305d] mb-6">Get In Touch</h2>
                <p class="text-lg text-gray-600 mb-8">
                    Have questions about your move? Contact us directly or fill out the form and we'll get back to you shortly.
                </p>
                
                <div class="space-y-6">
                    <!-- Phone -->
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-white rounded-lg shadow-sm">
                            <svg class="w-6 h-6 text-[#c72928]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-[#23305d] mb-1">Phone</h3>
                            <p class="text-gray-600 hover:text-[#23305d] transition-colors cursor-pointer">(555) 123-4567</p>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-white rounded-lg shadow-sm">
                            <svg class="w-6 h-6 text-[#c72928]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-[#23305d] mb-1">Email</h3>
                            <p class="text-gray-600 hover:text-[#23305d] transition-colors cursor-pointer">info@sixstates.com</p>
                        </div>
                    </div>
                    
                    <!-- Business Hours -->
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-white rounded-lg shadow-sm">
                            <svg class="w-6 h-6 text-[#c72928]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-[#23305d] mb-1">Business Hours</h3>
                            <p class="text-gray-600">Mon - Fri: 8:00 AM - 6:00 PM</p>
                            <p class="text-gray-600">Sat: 9:00 AM - 4:00 PM</p>
                        </div>
                    </div>

                    <!-- Service Area -->
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-white rounded-lg shadow-sm">
                            <svg class="w-6 h-6 text-[#c72928]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-[#23305d] mb-1">Service Area</h3>
                            <p class="text-gray-600">All 6 New England States</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-xl font-bold text-[#23305d] mb-6">Send us a Message</h3>
                <form class="space-y-4" onsubmit="event.preventDefault();">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="name" class="text-sm font-medium text-gray-700">Name</label>
                            <input 
                                type="text" 
                                id="name" 
                                placeholder="John Doe" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#23305d] focus:border-transparent"
                            />
                        </div>
                        <div class="space-y-2">
                            <label for="phone" class="text-sm font-medium text-gray-700">Phone</label>
                            <input 
                                type="tel" 
                                id="phone" 
                                placeholder="(555) 123-4567" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#23305d] focus:border-transparent"
                            />
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label for="email" class="text-sm font-medium text-gray-700">Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            placeholder="john@example.com" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#23305d] focus:border-transparent"
                        />
                    </div>
                    
                    <div class="space-y-2">
                        <label for="message" class="text-sm font-medium text-gray-700">Message</label>
                        <textarea 
                            id="message" 
                            placeholder="How can we help you?" 
                            rows="5"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#23305d] focus:border-transparent min-h-[120px] resize-y"
                        ></textarea>
                    </div>

                    <button 
                        type="submit" 
                        class="w-full px-6 py-3 bg-[#23305d] hover:bg-[#23305d]/90 text-white rounded-md font-medium transition-colors"
                    >
                        Send Message
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</section>