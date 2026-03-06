{{-- resources/views/front/services/relocation.blade.php --}}

@php
$features = [
    'Office relocation',
    'Retail shop moving',
    'Small factory equipment transfer',
    'Institutional moves (schools, clinics, warehouses)',
    'Specialized handling (medical equipment, fixtures)',
    'Night/weekend relocation scheduling',
    'Decommissioning, reinstallation & testing services',
];
@endphp

{{-- ── Hero Section ── --}}
<section class="pt-28 pb-12 bg-primary text-white">
    <div class="container mx-auto px-4 text-center">

        {{-- Icon --}}
        <div class="w-16 h-16 rounded-2xl bg-secondary/20 flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12L12 3l9 9"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
            </svg>
        </div>

        <h1 class="text-4xl md:text-5xl font-bold mb-4">Relocation Services</h1>
        <p class="text-lg text-white/80 max-w-2xl mx-auto">
            Extended relocation solutions for businesses, institutions, and residential moves.
        </p>

    </div>
</section>

{{-- ── Content Section ── --}}
<section class="py-16">
    <div class="container mx-auto px-4 max-w-3xl">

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
            <p class="text-gray-500">Available intra-state and interstate across all six states.</p>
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