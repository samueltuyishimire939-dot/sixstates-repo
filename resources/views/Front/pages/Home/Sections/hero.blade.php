<section class="relative pt-24 pb-12 lg:pt-32 lg:pb-20 overflow-hidden min-h-[600px] flex items-center" 
    x-data="{ 
        currentImage: 0, 
        heroImages: [
            '{{ asset('assets/img/hero-family.jpg') }}',
            '{{ asset('assets/img/hero-movers.jpg') }}',
            '{{ asset('assets/img/hero-truck.jpg') }}'
        ] 
    }" 
    x-init="setInterval(() => { currentImage = (currentImage + 1) % heroImages.length }, 5000)">
    
    <!-- Sliding Background Images -->
    <template x-for="(img, index) in heroImages" :key="index">
        <div 
            x-show="index === currentImage"
            x-transition:enter="transition-opacity duration-1000 ease-in-out"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-1000 ease-in-out"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 z-0">
            <!-- Dark overlay for better text contrast -->
            <div class="absolute inset-0 bg-black/40 z-10"></div>
            <img
                :src="img"
                :alt="'Moving scene ' + (index + 1)"
                class="w-full h-full object-cover">
        </div>
    </template>
    
    <div class="container mx-auto px-4 relative z-20">
        <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-8">
            
            <!-- Text Content -->
            <div class="flex-1 text-center lg:text-left space-y-6 text-white">
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 backdrop-blur-sm text-white border border-white/30 text-sm font-medium mb-2">
                    <span class="flex h-2 w-2 rounded-full bg-[#c72928] mr-2 animate-pulse"></span>
                    Reliable Interstate Moving
                </div>
                
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold tracking-tight leading-tight drop-shadow-md">
                    Moving Across <br class="hidden lg:block">
                    <span class="text-[#c72928] drop-shadow-md">New England</span> Made Simple
                </h1>
                
                <p class="text-xl text-white/90 max-w-2xl mx-auto lg:mx-0 drop-shadow-sm">
                    Professional interstate moving for people, luggage, and household goods. 
                    Safe, reliable, and on-time transport across all six states.
                </p>
                
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-4">
                    <a href="#quote" class="inline-flex items-center justify-center px-6 py-3 bg-[#c72928] hover:bg-[#c72928]/90 text-white min-w-[160px] h-12 text-lg rounded-md font-medium border-none shadow-lg hover:shadow-xl transition-all">
                        Get a Quote
                    </a>
                    <a href="#" class="inline-flex items-center justify-center px-6 py-3 min-w-[160px] h-12 text-lg rounded-md font-medium group bg-white/10 text-white border border-white/30 hover:bg-white/20 backdrop-blur-sm transition-all">
                        Contact Us
                        <!-- Arrow Right Icon -->
                        <svg class="ml-2 h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>

                <div class="pt-8 flex items-center justify-center lg:justify-start gap-8 text-sm text-white/80">
                    <div class="flex items-center gap-2">
                        <!-- Truck Icon -->
                        <svg class="w-5 h-5 text-[#c72928]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                        </svg>
                        <span class="font-medium">Interstate Transport</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="h-5 w-5 rounded-full bg-green-500/20 flex items-center justify-center text-green-400 font-bold border border-green-500/30">✓</div>
                        <span class="font-medium">Fully Insured</span>
                    </div>
                </div>
            </div>

            <!-- Form Container -->
            <div class="flex-1 w-full max-w-xl lg:max-w-none" id="quote">
                <div class="w-full bg-[#23305d] backdrop-blur-md rounded-xl shadow-2xl p-6 md:p-8 border border-white/10">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-white mb-2">Request a Quote</h3>
                        <p class="text-white/70">Fill out the form below and we'll get back to you within 24 hours.</p>
                    </div>

                    <form action="#" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Service Type -->
                            <div class="space-y-2">
                                <label for="serviceType" class="block text-sm font-medium text-white/90">Service Type</label>
                                <select 
                                    id="serviceType" 
                                    name="serviceType" 
                                    required
                                    class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#c72928] focus:border-transparent"
                                >
                                    <option value="">Select service</option>
                                    <option value="Interstate Moving">Interstate Moving</option>
                                    <option value="Residential Relocation">Residential Relocation</option>
                                    <option value="Luggage & Load Transport">Luggage & Load Transport</option>
                                    <option value="Scheduled Transport">Scheduled Transport</option>
                                </select>
                            </div>

                            <!-- Preferred Date -->
                            <div class="space-y-2">
                                <label for="departureDate" class="block text-sm font-medium text-white/90">Preferred Date</label>
                                <input 
                                    type="date" 
                                    id="departureDate" 
                                    name="departureDate" 
                                    required
                                    class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#c72928] focus:border-transparent"
                                />
                            </div>

                            <!-- Moving From -->
                            <div class="space-y-2">
                                <label for="departureState" class="block text-sm font-medium text-white/90">Moving From</label>
                                <select 
                                    id="departureState" 
                                    name="departureState" 
                                    required
                                    class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#c72928] focus:border-transparent"
                                >
                                    <option value="">Select state</option>
                                    <option value="Massachusetts">Massachusetts</option>
                                    <option value="Connecticut">Connecticut</option>
                                    <option value="Rhode Island">Rhode Island</option>
                                    <option value="New Hampshire">New Hampshire</option>
                                    <option value="Vermont">Vermont</option>
                                    <option value="Maine">Maine</option>
                                </select>
                            </div>

                            <!-- Moving To -->
                            <div class="space-y-2">
                                <label for="destinationState" class="block text-sm font-medium text-white/90">Moving To</label>
                                <select 
                                    id="destinationState" 
                                    name="destinationState" 
                                    required
                                    class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#c72928] focus:border-transparent"
                                >
                                    <option value="">Select state</option>
                                    <option value="Massachusetts">Massachusetts</option>
                                    <option value="Connecticut">Connecticut</option>
                                    <option value="Rhode Island">Rhode Island</option>
                                    <option value="New Hampshire">New Hampshire</option>
                                    <option value="Vermont">Vermont</option>
                                    <option value="Maine">Maine</option>
                                </select>
                            </div>

                            <!-- Full Name -->
                            <div class="space-y-2">
                                <label for="name" class="block text-sm font-medium text-white/90">Full Name</label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    placeholder="John Doe" 
                                    required
                                    class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#c72928] focus:border-transparent"
                                />
                            </div>

                            <!-- Phone Number -->
                            <div class="space-y-2">
                                <label for="phone" class="block text-sm font-medium text-white/90">Phone Number</label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    placeholder="(555) 123-4567" 
                                    required
                                    class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#c72928] focus:border-transparent"
                                />
                            </div>
                        </div>

                        <!-- Email Address -->
                        <div class="space-y-2">
                            <label for="email" class="block text-sm font-medium text-white/90">Email Address</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                placeholder="john@example.com" 
                                required
                                class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#c72928] focus:border-transparent"
                            />
                        </div>

                        <!-- Additional Details -->
                        <div class="space-y-2">
                            <label for="message" class="block text-sm font-medium text-white/90">Additional Details (Optional)</label>
                            <textarea 
                                id="message" 
                                name="message" 
                                rows="4"
                                placeholder="Tell us more about your move (e.g., stairs, large items, specific time constraints)"
                                class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#c72928] focus:border-transparent resize-none"
                            ></textarea>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-4">
                            <button 
                                type="submit" 
                                class="w-full sm:w-2/3 bg-[#c72928] hover:bg-[#c72928]/90 text-white font-bold h-12 text-lg rounded-md transition-colors"
                            >
                                Submit Request
                            </button>
                            <a 
                                href="https://wa.me/1234567890" 
                                target="_blank"
                                class="w-full sm:w-1/3 inline-flex items-center justify-center border-2 border-green-600 text-green-600 hover:bg-green-50 h-12 rounded-md font-medium transition-colors"
                            >
                                WhatsApp Us
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</section>