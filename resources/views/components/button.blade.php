@props([
    'type' => 'button',
])

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => 'w-full h-11 bg-[#2563EB] rounded-lg text-white text-sm font-medium hover:bg-blue-700 transition-colors cursor-pointer'
    ]) }}
>
    {{ $slot }}
</button>
