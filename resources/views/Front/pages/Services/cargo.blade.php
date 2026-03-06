
@extends('Front.layouts.layouts')
@section('content')
    


{{-- resources/views/front/services/cargo.blade.php --}}

@php
$features = [
    'Pallets, crates, machinery, raw materials, retail stock',
    'Intermodal transport (Truck → Ship → Truck / Truck → Rail → Truck)',
    'Cargo consolidation & cross-docking',
    'Port operations (container stuffing/stripping)',
    'Freight forwarding services',
    'Documentation, insurance & tracking',
];
@endphp

{{-- ── Hero Section ── --}}
<section class="pt-28 pb-12 bg-primary text-white">
    <div class="container mx-auto px-4 text-center">

        {{-- Icon --}}
        <div class="w-16 h-16 rounded-2xl bg-secondary/20 flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                <line x1="12" y1="22.08" x2="12" y2="12"/>
            </svg>
        </div>

        <h1 class="text-4xl md:text-5xl font-bold mb-4">Cargo Transportation & Forwarding</h1>
        <p class="text-lg text-white/80 max-w-2xl mx-auto">
            Comprehensive freight solutions for commercial and industrial clients.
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
            <p class="text-gray-500">Full intra-state and inter-state cargo solutions within the six-state network.</p>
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
@endsection