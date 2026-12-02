@props([
    'label' => '',
    'type' => 'text',
    'name' => '',
    'id' => null,
    'required' => false,
])

@php
    $inputId = $id ?? $name;
@endphp

<div>
    @if ($label)
        <label class="flex flex-row gap-1 text-sm font-medium text-slate-700 mb-2" for="{{ $inputId }}">{{ $label }}
            @if ($required)
                <div class=" text-red-400">*</div>
            @endif
        </label>
    @endif

    <input 
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $inputId }}"
        {{ $attributes->merge([
            'class' => 'bg-[#F1F5F9] w-full text-sm h-11 px-3 border border-slate-200 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500'
        ]) }}
        @if($required) required @endif
    >
</div>