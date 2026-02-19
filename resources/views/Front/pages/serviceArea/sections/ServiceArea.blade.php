@php
$states = [
    ['name' => 'Massachusetts', 'cities' => ['Boston', 'Worcester', 'Springfield', 'Cambridge']],
    ['name' => 'Connecticut', 'cities' => ['Hartford', 'New Haven', 'Stamford', 'Bridgeport']],
    ['name' => 'Rhode Island', 'cities' => ['Providence', 'Warwick', 'Cranston', 'Pawtucket']],
    ['name' => 'New Hampshire', 'cities' => ['Manchester', 'Nashua', 'Concord', 'Dover']],
    ['name' => 'Vermont', 'cities' => ['Burlington', 'South Burlington', 'Rutland', 'Montpelier']],
    ['name' => 'Maine', 'cities' => ['Portland', 'Lewiston', 'Bangor', 'Augusta']],
];
@endphp

<section class="pt-28 pb-12 bg-[#23305d] text-white">
  <div class="container mx-auto px-4 text-center">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">Service Area</h1>
    <p class="text-lg text-white/80 max-w-2xl mx-auto">
      Serving all six New England states with reliable interstate moving services.
    </p>
  </div>
</section>

<!-- States Grid -->
<section class="py-20">
  <div class="container mx-auto px-4">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-5xl mx-auto">
      
      @foreach($states as $state)
      <div class="p-6 rounded-xl bg-white border border-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center gap-3 mb-4">
          <!-- MapPin Icon -->
          <svg class="w-6 h-6 text-[#c72928]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          <h3 class="text-xl font-bold text-[#23305d]">{{ $state['name'] }}</h3>
        </div>
        <ul class="space-y-2">
          @foreach($state['cities'] as $city)
          <li class="flex items-center gap-2 text-muted-foreground">
            <!-- CheckCircle Icon -->
            <svg class="w-5 h-5 text-[#23305d]/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ $city }}
          </li>
          @endforeach
        </ul>
      </div>
      @endforeach

    </div>

    <div class="mt-16 text-center max-w-2xl mx-auto">
      <p class="text-muted-foreground text-lg">
        Don't see your city? We serve all locations within the six New England states. Contact us for a custom quote.
      </p>
    </div>
  </div>
</section>