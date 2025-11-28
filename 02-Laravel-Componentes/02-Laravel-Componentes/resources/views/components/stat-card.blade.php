@props(['title' => 'Estadística', 'value' => '0', 'icon' => '📊', 'color' => 'blue'])

@php
  $colors = [
    'blue' => 'bg-blue-50 border-blue-200 text-blue-600',
    'green' => 'bg-green-50 border-green-200 text-green-600',
    'red' => 'bg-red-50 border-red-200 text-red-600',
    'purple' => 'bg-purple-50 border-purple-200 text-purple-600',
  ];
@endphp

<div class="rounded-lg border-2 p-6 {{ $colors[$color] }}">
  <div class="flex items-center justify-between">
    <div>
      <p class="text-sm font-medium opacity-75">{{ $title }}</p>
      <p class="text-3xl font-bold mt-2">{{ $value }}</p>
    </div>
    <div class="text-5xl opacity-20">{{ $icon }}</div>
  </div>
</div>
