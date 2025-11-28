@props(['label' => '', 'type' => 'text', 'placeholder' => '', 'name' => '', 'required' => false, 'error' => null])

<div class="mb-4">
    @if($label)
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif
    
    <input 
        type="{{ $type }}"
        name="{{ $name }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        class="w-full px-4 py-2 border-2 rounded-lg focus:outline-none transition-all duration-200 {{ $error ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-blue-500' }}"
    >
    
    @if($error)
        <p class="text-red-500 text-sm mt-1">{{ $error }}</p>
    @endif
</div>
