@props(['title' => 'Título', 'description' => 'Descripción', 'image' => 'https://via.placeholder.com/400x200', 'buttonText' => 'Ver más'])

<div
  class="w-full rounded-lg overflow-hidden shadow-lg bg-white hover:shadow-2xl transition-shadow duration-300 transform hover:-translate-y-1">
  <!-- Imagen -->
  <img class="w-full h-48 object-cover" src="{{ $image }}" alt="{{ $title }}">

  <!-- Contenido -->
  <div class="px-6 py-4">
    <div class="font-bold text-xl mb-2 text-gray-800">{{ $title }}</div>
    <p class="text-gray-700 text-base">
      {{ $description }}
    </p>
  </div>

  <!-- Tags/Badges -->
  <div class="px-6 pt-4 pb-2">
    {{ $slot }}
  </div>

  <!-- Botón -->
  <div class="px-6 pb-4">
    <button
      class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full w-full transition-colors duration-200">
      {{ $buttonText }}
    </button>
  </div>
</div>