@php
    $db_services = App\Models\Service::all();
@endphp

<section class="py-24 bg-white" id="services">
    <div class="container mx-auto px-4">

        {{-- Section Header --}}
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-[#0c2b49] mb-4">Our Services</h2>
            <p class="text-lg text-gray-500">
                Comprehensive moving and transport solutions tailored to your needs.
            </p>
        </div>

        {{-- Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            @foreach ($db_services as $service)
                <div class="group border border-gray-200 rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 bg-white flex flex-col">

                    {{-- Image --}}
                    @if($service->image)
                        <img src="{{ asset('storage/' . $service->image) }}"
                             alt="{{ $service->title }}"
                             class="w-full h-48 object-cover rounded-t-2xl">
                    @endif

                    {{-- Card Header --}}
                    <div class="p-6 pb-3">
                        <h3 class="text-xl font-bold text-[#0c2b49] mb-2">{{ $service->title }}</h3>

                        <p class="text-base text-gray-500 leading-relaxed">
                            {{ $service->description }}
                        </p>
                    </div>

                    {{-- Highlights --}}
                    @php
                        $highlights = json_decode($service->lists, true) ?? [];
                    @endphp

                    @if(count($highlights))
                        <div class="px-6 pb-6">
                            <ul class="space-y-1.5">
                                @foreach($highlights as $highlight)
                                    <li class="flex items-center gap-2 text-sm text-gray-500">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#2ab0e5] flex-shrink-0"></span>
                                        {{ $highlight }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Action Buttons --}}
                    <div class="px-6 pb-6 flex gap-3 mt-auto">
                        <a href="{{ url($service->url) }}"
                           class="inline-flex items-center gap-1 px-4 py-2 text-sm font-medium rounded-md border border-[#0c2b49]/20 text-[#0c2b49] hover:bg-[#0c2b49] hover:text-white transition-colors">
                            Learn More
                        </a>

                        <a href="/#quote"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-md bg-[#2ab0e5] hover:bg-[#2ab0e5]/90 text-white transition-colors">
                            Get a Quote
                        </a>
                    </div>

                </div>
            @endforeach

        </div>
    </div>
</section>