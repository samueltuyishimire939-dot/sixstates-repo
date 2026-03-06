@extends('front.layouts.layouts')

@section('content')

{{-- Hero --}}
<section class="pt-28 pb-12 bg-primary text-white">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Contact Us</h1>
        <p class="text-lg text-white/80 max-w-2xl mx-auto">
            Get in touch with our team for quotes, questions, or to schedule your move.
        </p>
    </div>
</section>

{{-- Contact Section --}}
<section class="py-20 bg-gray-50" id="contact">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12">

            {{-- Contact Info --}}
            <div>
                <h2 class="text-3xl font-bold text-[#0c2b49] mb-6">Get In Touch</h2>
                <p class="text-lg text-gray-500 mb-8">
                    Have questions about your move? Contact us directly or fill out the form and we'll get back to you shortly.
                </p>

                <div class="space-y-6">

                    {{-- Phone --}}
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-white rounded-lg shadow-sm shrink-0">
                            <svg class="w-6 h-6" style="color:#2ab0e5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-[#0c2b49] mb-1">Phone</h3>
                            <p class="text-gray-500 hover:text-[#0c2b49] transition-colors cursor-pointer">(555) 123-4567</p>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-white rounded-lg shadow-sm shrink-0">
                            <svg class="w-6 h-6" style="color:#2ab0e5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-[#0c2b49] mb-1">Email</h3>
                            <p class="text-gray-500 hover:text-[#0c2b49] transition-colors cursor-pointer">info@sixstates.com</p>
                        </div>
                    </div>

                    {{-- Business Hours --}}
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-white rounded-lg shadow-sm shrink-0">
                            <svg class="w-6 h-6" style="color:#2ab0e5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-[#0c2b49] mb-1">Business Hours</h3>
                            <p class="text-gray-500">Mon - Fri: 8:00 AM - 6:00 PM</p>
                            <p class="text-gray-500">Sat: 9:00 AM - 4:00 PM</p>
                        </div>
                    </div>

                    {{-- Service Area --}}
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-white rounded-lg shadow-sm shrink-0">
                            <svg class="w-6 h-6" style="color:#2ab0e5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-[#0c2b49] mb-1">Service Area</h3>
                            <p class="text-gray-500">All 6 New England States</p>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Contact Form --}}
            <div class="bg-white p-6 sm:p-8 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-xl font-bold text-[#0c2b49] mb-6">Send us a Message</h3>

                <form action="#" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="name" class="text-sm font-medium text-gray-700">Name</label>
                            <input
                                id="name" type="text" name="name" placeholder="John Doe"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#2ab0e5]/30 focus:border-[#2ab0e5] transition-all duration-200"
                            >
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label for="phone" class="text-sm font-medium text-gray-700">Phone</label>
                            <input
                                id="phone" type="tel" name="phone" placeholder="(555) 123-4567"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#2ab0e5]/30 focus:border-[#2ab0e5] transition-all duration-200"
                            >
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="email" class="text-sm font-medium text-gray-700">Email</label>
                        <input
                            id="email" type="email" name="email" placeholder="john@example.com"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#2ab0e5]/30 focus:border-[#2ab0e5] transition-all duration-200"
                        >
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="message" class="text-sm font-medium text-gray-700">Message</label>
                        <textarea
                            id="message" name="message" rows="5" placeholder="How can we help you?"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#2ab0e5]/30 focus:border-[#2ab0e5] transition-all duration-200 resize-y min-h-[120px] leading-relaxed"
                        ></textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-[#0c2b49] hover:bg-[#0c2b49]/90 text-white font-medium text-sm py-2.5 px-4 rounded-md transition-all duration-200 hover:-translate-y-px active:translate-y-0 shadow-sm hover:shadow-md"
                    >
                        Send Message
                    </button>

                </form>
            </div>

        </div>
    </div>
</section>

@endsection