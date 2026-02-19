<header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm border-b shadow-sm" x-data="{ isOpen: false }">
    <div class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
            <a href="/" class="text-2xl font-bold text-[#23305d] flex items-center gap-2">
                <span class="text-[#c72928] text-3xl">Six</span> States LLC
            </a>
            
            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ route('services') }}" class="text-gray-600 hover:text-[#23305d] transition-colors">Services</a>
                <a href="{{ route('About') }}" class="text-gray-600 hover:text-[#23305d] transition-colors">About</a>
                <a href="{{ route('servicearea') }}" class="text-gray-600 hover:text-[#23305d] transition-colors">Service Area</a>
                <a href="{{ route('contacty') }}" class="text-gray-600 hover:text-[#23305d] transition-colors">Contact</a>
                <button class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-[#23305d] hover:bg-[#23305d]/90 text-white font-medium transition-colors">
                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    Get a Quote
                </button>
            </nav>
            
            <!-- Mobile Menu Button -->
            <button @click="isOpen = !isOpen" class="md:hidden text-[#23305d]">
                <!-- Menu Icon -->
                <svg x-show="!isOpen" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <!-- Close Icon -->
                <svg x-show="isOpen" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <!-- Mobile Navigation -->
        <nav x-show="isOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="md:hidden pt-4 pb-2 flex flex-col gap-4">
            <a href="/services" @click="isOpen = false" class="text-lg font-medium p-2 hover:bg-accent rounded-md">Services</a>
            <a href="/about" @click="isOpen = false" class="text-lg font-medium p-2 hover:bg-accent rounded-md">About</a>
            <a href="/service-area" @click="isOpen = false" class="text-lg font-medium p-2 hover:bg-accent rounded-md">Service Area</a>
            <a href="/contact" @click="isOpen = false" class="text-lg font-medium p-2 hover:bg-accent rounded-md">Contact</a>
            <button @click="isOpen = false" class="w-full inline-flex items-center justify-center px-4 py-2 rounded-md bg-[#23305d] text-white font-medium">
                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                Call Now
            </button>
        </nav>
    </div>
</header>