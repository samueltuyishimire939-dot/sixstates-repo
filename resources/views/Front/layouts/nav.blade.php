<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Six States LLC – Header</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary:    '#0c2b49',
            secondary:  '#2ab0e5',
            accent:     '#f0f9ff',
            foreground: '#1e293b',
            border:     '#e2e8f0',
          }
        }
      }
    }
  </script>
</head>
<body class="pt-20 bg-gray-50">

<!-- ============================================================
     HEADER
============================================================ -->
<header
  class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm border-b border-border shadow-sm"
  x-data="{ isOpen: false, servicesOpen: false, mobileServicesOpen: false }"
>
  <div class="container mx-auto px-4 py-4">
    <div class="flex items-center justify-between">

      <!-- ── Logo ── -->
      <a href="/" class="flex items-center">
        <img src='assets/img/logo.png' alt="Six States LLC" class="h-12 w-auto" />
      </a>

      <!-- ── Desktop Navigation ── -->
      <nav class="hidden md:flex items-center gap-8">

        <!-- Services Dropdown -->
        <div
          class="relative"
          @mouseenter="servicesOpen = true"
          @mouseleave="servicesOpen = false"
        >
          <a
            href="/services"
            class="flex items-center gap-1 text-foreground/80 hover:text-primary transition-colors text-sm font-medium"
          >
            Services
            <svg
              class="w-4 h-4 transition-transform duration-200"
              :class="servicesOpen ? 'rotate-180' : 'rotate-0'"
              fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
            >
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
          </a>

          <!-- Dropdown Panel -->
          <div
            x-show="servicesOpen"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 translate-y-1"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-1"
            class="absolute top-full left-0 pt-2 z-[60]"
            style="display:none;"
          >
            <div class="bg-white rounded-lg shadow-xl border border-border py-2 w-56">

              <a href="front/pages/services/sections/interstatemoving"
                 class="flex items-center gap-3 px-4 py-2.5 text-sm text-foreground/80 hover:bg-accent hover:text-primary transition-colors">
                <svg class="w-4 h-4 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M1 3h13v13H1zM14 8h4l3 3v5h-7V8z"/>
                  <circle cx="5.5" cy="18.5" r="1.5"/><circle cx="18.5" cy="18.5" r="1.5"/>
                </svg>
                Interstate Moving
              </a>

              <a href="/services/relocation"
                 class="flex items-center gap-3 px-4 py-2.5 text-sm text-foreground/80 hover:bg-accent hover:text-primary transition-colors">
                <svg class="w-4 h-4 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 12L12 3l9 9"/>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
                </svg>
                Relocation Services
              </a>

              <a href="/services/luggage"
                 class="flex items-center gap-3 px-4 py-2.5 text-sm text-foreground/80 hover:bg-accent hover:text-primary transition-colors">
                <svg class="w-4 h-4 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <rect x="6" y="7" width="12" height="13" rx="1"/>
                  <path stroke-linecap="round" d="M9 7V5a2 2 0 0 1 4 0v2"/>
                  <circle cx="8" cy="21" r="1"/><circle cx="16" cy="21" r="1"/>
                </svg>
                Luggage Transportation
              </a>

              <a href="#"
                 class="flex items-center gap-3 px-4 py-2.5 text-sm text-foreground/80 hover:bg-accent hover:text-primary transition-colors">
                <svg class="w-4 h-4 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                  <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                  <line x1="12" y1="22.08" x2="12" y2="12"/>
                </svg>
                Cargo &amp; Freight
              </a>

              <div class="border-t border-border mt-1 pt-1">
                <a href="/services"
                   class="block px-4 py-2 text-sm font-medium text-primary hover:bg-accent transition-colors">
                  View All Services
                </a>
              </div>

            </div>
          </div>
        </div><!-- /Services Dropdown -->

        <a href="/About"   class="text-foreground/80 hover:text-primary transition-colors text-sm font-medium">About</a>
        <a href="{{ route('contact') }}" class="text-foreground/80 hover:text-primary transition-colors text-sm font-medium">Contact</a>
      </nav>

      <!-- ── Right side: CTA + Hamburger ── -->
      <div class="flex items-center gap-3">

        <!-- Desktop CTA -->
        <a href="{{ route('request') }}"
           class="hidden md:inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary/90 text-white text-sm font-medium rounded-md transition-colors">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3.08 4.18 2 2 0 0 1 5.09 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L9.91 9.91a16 16 0 0 0 6.18 6.18l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
          </svg>
          Get a Quote
        </a>

        <!-- Mobile Hamburger -->
        <button
          class="md:hidden text-primary focus:outline-none"
          @click="isOpen = !isOpen"
          aria-label="Toggle menu"
        >
          <svg x-show="!isOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:inline;">
            <line x1="3" y1="6"  x2="21" y2="6"/>
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
          </svg>
          <svg x-show="isOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:none;">
            <line x1="18" y1="6"  x2="6"  y2="18"/>
            <line x1="6"  y1="6"  x2="18" y2="18"/>
          </svg>
        </button>

      </div>
    </div>

    <!-- ── Mobile Navigation ── -->
    <nav
      x-show="isOpen"
      x-transition:enter="transition ease-out duration-200"
      x-transition:enter-start="opacity-0 -translate-y-2"
      x-transition:enter-end="opacity-100 translate-y-0"
      x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="opacity-100 translate-y-0"
      x-transition:leave-end="opacity-0 -translate-y-2"
      class="md:hidden pt-4 pb-2 flex flex-col gap-1 border-t border-border mt-4"
      style="display:none;"
    >

      <!-- Mobile Services Accordion -->
      <button
        @click="mobileServicesOpen = !mobileServicesOpen"
        class="flex items-center justify-between w-full text-lg font-medium p-2 hover:bg-accent rounded-md"
      >
        Services
        <svg
          class="w-4 h-4 transition-transform duration-200"
          :class="mobileServicesOpen ? 'rotate-180' : 'rotate-0'"
          fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
        </svg>
      </button>

      <div
        x-show="mobileServicesOpen"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="pl-4 flex flex-col gap-1"
        style="display:none;"
      >
        <a href="/services/interstate-moving" @click="isOpen = false"
           class="flex items-center gap-2 p-2 text-base text-foreground/80 hover:bg-accent rounded-md">
          <svg class="w-4 h-4 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M1 3h13v13H1zM14 8h4l3 3v5h-7V8z"/>
            <circle cx="5.5" cy="18.5" r="1.5"/><circle cx="18.5" cy="18.5" r="1.5"/>
          </svg>
          Interstate Moving
        </a>

        <a href="/services/relocation" @click="isOpen = false"
           class="flex items-center gap-2 p-2 text-base text-foreground/80 hover:bg-accent rounded-md">
          <svg class="w-4 h-4 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12L12 3l9 9"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
          </svg>
          Relocation Services
        </a>

        <a href="/services/luggage" @click="isOpen = false"
           class="flex items-center gap-2 p-2 text-base text-foreground/80 hover:bg-accent rounded-md">
          <svg class="w-4 h-4 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <rect x="6" y="7" width="12" height="13" rx="1"/>
            <path stroke-linecap="round" d="M9 7V5a2 2 0 0 1 4 0v2"/>
            <circle cx="8" cy="21" r="1"/><circle cx="16" cy="21" r="1"/>
          </svg>
          Luggage Transportation
        </a>

        <a href="/services/cargo" @click="isOpen = false"
           class="flex items-center gap-2 p-2 text-base text-foreground/80 hover:bg-accent rounded-md">
          <svg class="w-4 h-4 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
            <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
            <line x1="12" y1="22.08" x2="12" y2="12"/>
          </svg>
          Cargo &amp; Freight
        </a>

        <a href="/services" @click="isOpen = false"
           class="p-2 text-sm font-medium text-primary hover:bg-accent rounded-md">
          View All Services
        </a>
      </div>

      <a href="/about"   @click="isOpen = false" class="text-lg font-medium p-2 hover:bg-accent rounded-md">About</a>
      <a href="/contact" @click="isOpen = false" class="text-lg font-medium p-2 hover:bg-accent rounded-md">Contact</a>

      <!-- Mobile CTA -->
      <a href="/book" @click="isOpen = false"
         class="flex items-center justify-center gap-2 w-full px-4 py-2.5 bg-primary hover:bg-primary/90 text-white text-sm font-medium rounded-md mt-2 transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3.08 4.18 2 2 0 0 1 5.09 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L9.91 9.91a16 16 0 0 0 6.18 6.18l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
        </svg>
        Get a Quote
      </a>

    </nav>
  </div>
</header>

</body>
</html>