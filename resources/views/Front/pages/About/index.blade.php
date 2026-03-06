@extends('Front.layouts.layouts')
@section('content')

{{-- ── Hero Section ── --}}
<section class="pt-28 pb-12 bg-primary text-white">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">About Us</h1>
        <p class="text-lg text-white/80 max-w-2xl mx-auto">
            Your trusted partner for interstate moving across New England.
        </p>
    </div>
</section>

{{-- ── Our Story ── --}}
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 max-w-4xl">
        <h2 class="text-3xl font-bold text-[#0c2b49] mb-6 text-center">Our Story</h2>
        <div class="space-y-4 text-lg text-gray-500 leading-relaxed">
            <p>
                Six States LLC was founded with a simple mission: to make interstate moving across New England as seamless and stress-free as possible. We understand that moving is one of life's most significant events, and we're committed to handling every detail with care and professionalism.
            </p>
            <p>
                With years of experience serving all six New England states — Massachusetts, Connecticut, Rhode Island, New Hampshire, Vermont, and Maine — we've built a reputation for reliability, safety, and exceptional customer service.
            </p>
            <p>
                Our team of trained professionals treats every move as if it were their own, ensuring your belongings arrive safely and on time, every time.
            </p>
        </div>
    </div>
</section>

{{-- ── Our Values ── --}}
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-[#0c2b49] mb-12 text-center">Our Values</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-5xl mx-auto">

            {{-- Reliability --}}
            <div class="text-center p-6 bg-white rounded-xl shadow-sm border border-gray-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="#2ab0e5" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <circle cx="12" cy="12" r="6"/>
                    <circle cx="12" cy="12" r="2"/>
                </svg>
                <h3 class="text-xl font-bold text-[#0c2b49] mb-2">Reliability</h3>
                <p class="text-gray-500 text-sm leading-relaxed">We show up on time, every time. Your schedule is our priority.</p>
            </div>

            {{-- Excellence --}}
            <div class="text-center p-6 bg-white rounded-xl shadow-sm border border-gray-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="#2ab0e5" stroke-width="2">
                    <circle cx="12" cy="8" r="6"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/>
                </svg>
                <h3 class="text-xl font-bold text-[#0c2b49] mb-2">Excellence</h3>
                <p class="text-gray-500 text-sm leading-relaxed">We hold ourselves to the highest standards of service and professionalism.</p>
            </div>

            {{-- Care --}}
            <div class="text-center p-6 bg-white rounded-xl shadow-sm border border-gray-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="#2ab0e5" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
                <h3 class="text-xl font-bold text-[#0c2b49] mb-2">Care</h3>
                <p class="text-gray-500 text-sm leading-relaxed">We treat your belongings with the same care as our own.</p>
            </div>

            {{-- Customer First --}}
            <div class="text-center p-6 bg-white rounded-xl shadow-sm border border-gray-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="#2ab0e5" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <h3 class="text-xl font-bold text-[#0c2b49] mb-2">Customer First</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Your satisfaction drives every decision we make.</p>
            </div>

        </div>
    </div>
</section>

@endsection