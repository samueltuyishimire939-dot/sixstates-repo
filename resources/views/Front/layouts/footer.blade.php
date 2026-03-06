{{-- resources/views/front/layouts/footer.blade.php --}}

<footer class="bg-primary text-white pt-16 pb-8">
    <div class="container mx-auto px-4">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">

            {{-- Brand --}}
            <div class="col-span-1">
                <a href="{{ url('/') }}" class="text-2xl font-bold text-white flex items-center gap-2 mb-4">
                    <span class="text-secondary text-3xl">Six</span> States LLC
                </a>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Professional interstate moving and transport services across New England. Reliable, safe, and efficient.
                </p>
            </div>

            {{-- Quick Links --}}
            <div>
                <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="{{ url('/') }}"          class="text-gray-300 hover:text-white transition-colors">Home</a></li>
                    <li><a href="#services"               class="text-gray-300 hover:text-white transition-colors">Services</a></li>
                    <li><a href="{{ url('/about') }}"     class="text-gray-300 hover:text-white transition-colors">About Us</a></li>
                    <li><a href="{{ url('/contact') }}"   class="text-gray-300 hover:text-white transition-colors">Contact</a></li>
                    <li><a href="{{ url('/book') }}"      class="text-gray-300 hover:text-white transition-colors">Get a Quote</a></li>
                </ul>
            </div>

            {{-- Services --}}
            <div>
                <h3 class="text-lg font-semibold mb-4">Services</h3>
                <ul class="space-y-2">
                    <li><a href="{{ url('/services/interstate-moving') }}"  class="text-gray-300 hover:text-white transition-colors">Interstate Moving</a></li>
                    <li><a href="{{ url('/services/relocation') }}"          class="text-gray-300 hover:text-white transition-colors">Residential Relocation</a></li>
                    <li><a href="{{ url('/services/luggage') }}"             class="text-gray-300 hover:text-white transition-colors">Luggage Transport</a></li>
                    <li><a href="{{ url('/services/cargo') }}"               class="text-gray-300 hover:text-white transition-colors">Light Cargo</a></li>
                </ul>
            </div>

            {{-- Contact + Social --}}
            <div>
                <h3 class="text-lg font-semibold mb-4">Contact</h3>
                <ul class="space-y-2 text-gray-300 text-sm">
                    <li>123 Moving Lane</li>
                    <li>Boston, MA 02108</li>
                    <li>
                        <a href="tel:+15551234567" class="hover:text-white transition-colors">(555) 123-4567</a>
                    </li>
                    <li>
                        <a href="mailto:info@sixstates.com" class="hover:text-white transition-colors">info@sixstates.com</a>
                    </li>
                </ul>

                {{-- Social Icons --}}
                <div class="flex gap-4 mt-6">
                    {{-- Facebook --}}
                    <a href="#" class="text-gray-300 hover:text-white transition-colors" aria-label="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                        </svg>
                    </a>
                    {{-- Instagram --}}
                    <a href="#" class="text-gray-300 hover:text-white transition-colors" aria-label="Instagram">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                        </svg>
                    </a>
                    {{-- Twitter / X --}}
                    <a href="#" class="text-gray-300 hover:text-white transition-colors" aria-label="Twitter">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>

        {{-- Bottom Bar --}}
        <div class="border-t border-gray-700 pt-8 text-center text-gray-400 text-sm">
            <p>&copy; {{ date('Y') }} Six States LLC. All rights reserved.</p>
        </div>

    </div>
</footer>