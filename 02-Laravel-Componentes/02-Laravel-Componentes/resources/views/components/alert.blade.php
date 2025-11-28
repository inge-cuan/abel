@props(['type' => 'info', 'message' => null])

@php
  $bg = match ($type) {
    'success' => 'bg-[#ecfdf5] text-[#064e3b] border-[#a7f3d0]',
    'danger' => 'bg-[#fff1f2] text-[#7f1d1d] border-[#fecaca]',
    default => 'bg-[#fef3c7] text-[#92400e] border-[#fde68a]',
  };
@endphp

<div {{ $attributes->merge(['class' => "p-4 rounded-sm border text-sm mb-4 $bg"]) }}>
  @if($message)
    <div class="font-medium">{{ $message }}</div>
  @endif
  <div class="text-sm mt-1">{{ $slot }}</div>
</div>