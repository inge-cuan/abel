@props(['text' => 'Badge', 'color' => 'blue', 'size' => 'md'])

@php
  $colors = [
    'blue' => 'bg-blue-100 text-blue-800',
    'red' => 'bg-red-100 text-red-800',
    'green' => 'bg-green-100 text-green-800',
    'yellow' => 'bg-yellow-100 text-yellow-800',
    'purple' => 'bg-purple-100 text-purple-800',
    'pink' => 'bg-pink-100 text-pink-800',
  ];
  
  $sizes = [
    'sm' => 'px-2 py-1 text-xs',
    'md' => 'px-3 py-1 text-sm',
    'lg' => 'px-4 py-2 text-base',
  ];
@endphp

<span class="inline-block rounded-full font-semibold {{ $colors[$color] }} {{ $sizes[$size] }}">
  {{ $text }}
</span>
