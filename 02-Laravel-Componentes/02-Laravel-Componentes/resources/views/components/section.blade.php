@props(['title' => 'Sección', 'subtitle' => null])

<section class="mb-8">
  <div class="mb-4">
    <h2 class="text-2xl font-bold text-gray-800 mb-1">{{ $title }}</h2>
    @if($subtitle)
      <p class="text-gray-600">{{ $subtitle }}</p>
    @endif
  </div>
  
  <div class="bg-white rounded-lg shadow-md p-6">
    {{ $slot }}
  </div>
</section>
