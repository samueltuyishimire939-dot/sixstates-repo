{{-- resources/views/front/services/luggage.blade.php --}}

@php
$features = [
    'Door-to-door or hotel-to-hotel delivery',
    'Secure hub storage & sorting',
    'Port-based handling (where applicable)',
    'Lightweight, trackable containers',
    'Same-day/next-day local delivery options',
];

$idealFor = [
    'Students',
    'Travelers',
    'Seasonal workers',
    'Relocating professionals',
    'Hotel guests',
];
@endphp

{{-- ── Hero Section ── --}}
<section class="pt-28 pb-12 bg-primary text-white">
    <div class="container mx-auto px-4 text-center">

        {{-- Icon --}}
        <div class="w-16 h-16 rounded-2xl bg-secondary/20 flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <rect x="6" y="7" width="12" height="13" rx="1"/>
                <path stroke-linecap="round" d="M9 7V5a2 2 0 0 1 4 0v2"/>
                <circle cx="8" cy="21" r="1"/><circle cx="16" cy="21" r="1"/>
            </svg>
        </div>

        <h1 class="text-4xl md:text-5xl font-bold mb-4">Luggage Transportation & Handling</h1>
        <p class="text-lg text-white/80 max-w-2xl mx-auto">
            Dedicated service for personal luggage and light goods.
        </p>

    </div>
</section>

{{-- ── Content Section ── --}}
<section class="py-16">
    <div class="container mx-auto px-4 max-w-3xl">

        {{-- Ideal For --}}
        <div class="bg-gray-100 rounded-xl p-6 mb-10">
            <h3 class="font-semibold text-primary mb-3">Ideal For</h3>
            <div class="flex flex-wrap gap-2">
                @foreach ($idealFor as $item)
                    <span class="bg-sky-50 text-secondary px-3 py-1 rounded-full text-sm font-medium">
                        {{ $item }}
                    </span>
                @endforeach
            </div>
        </div>

        {{-- What's Included --}}
        <h2 class="text-2xl font-bold text-primary mb-6">What's Included</h2>
        <ul class="space-y-4 mb-10">
            @foreach ($features as $feature)
                <li class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-secondary mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
                    </svg>
                    <span class="text-gray-500 text-lg">{{ $feature }}</span>
                </li>
            @endforeach
        </ul>

        {{-- Scope Card --}}
        <div class="bg-gray-100 rounded-xl p-6 mb-10">
            <h3 class="font-semibold text-primary mb-2">Scope</h3>
            <p class="text-gray-500">Local and interstate coverage across the six states.</p>
        </div>

        {{-- CTA --}}
        <div class="text-center">
            <a href="/#quote"
               class="inline-flex items-center justify-center px-8 py-3 text-base font-bold rounded-md bg-secondary hover:bg-secondary/90 text-white transition-colors">
                Request a Quote
            </a>
        </div>

    </div>
</section>