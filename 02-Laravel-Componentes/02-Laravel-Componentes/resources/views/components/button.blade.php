@props(['type' => 'primary', 'size' => 'md', 'text' => 'Click me', 'href' => null, 'disabled' => false])

@php
  $sizes = [
    'sm' => 'px-3 py-1 text-sm',
    'md' => 'px-4 py-2 text-base',
    'lg' => 'px-6 py-3 text-lg',
  ];
  
  $types = [
    'primary' => 'bg-blue-500 hover:bg-blue-600 text-white',
    'secondary' => 'bg-gray-500 hover:bg-gray-600 text-white',
    'success' => 'bg-green-500 hover:bg-green-600 text-white',
    'danger' => 'bg-red-500 hover:bg-red-600 text-white',
    'warning' => 'bg-yellow-500 hover:bg-yellow-600 text-white',
    'outline' => 'border-2 border-blue-500 text-blue-500 hover:bg-blue-50',
  ];
@endphp

@if($href)
  <a href="{{ $href }}" 
     class="inline-block rounded-lg font-semibold transition-all duration-200 {{ $sizes[$size] }} {{ $types[$type] }} {{ $disabled ? 'opacity-50 cursor-not-allowed' : '' }}">
    {{ $text }}
  </a>
@else
  <button 
    {{ $disabled ? 'disabled' : '' }}
    class="rounded-lg font-semibold transition-all duration-200 {{ $sizes[$size] }} {{ $types[$type] }} {{ $disabled ? 'opacity-50 cursor-not-allowed' : '' }}">
    {{ $text }}
  </button>
@endif
