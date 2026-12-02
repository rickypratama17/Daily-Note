@props([
    'label' => '',
    'name' => '',
    'id' => null,
    'required' => false,
    'options' => [],
    'placeholder' => '-- Pilih --',
    'selected' => null,
])

@php
    $inputId = $id ?? $name;
@endphp

<div>
    @if ($label)
        <label class="flex flex-row gap-1 text-sm font-medium text-slate-700 mb-2" for="{{ $inputId }}">
            {{ $label }}
            @if ($required)
                <div class="text-red-400">*</div>
            @endif
        </label>
    @endif

    <select
        name="{{ $name }}"
        id="{{ $inputId }}"
        {{ $attributes->merge([
            'class' => 'bg-[#F1F5F9] w-full text-sm h-11 px-3 border border-slate-200 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500'
        ]) }}
        @if($required) required @endif
    >
        @if ($placeholder)
            <option value="" disabled {{ is_null($selected) ? 'selected' : '' }}>{{ $placeholder }}</option>
        @endif

        @foreach ($options as $value => $text)
            <option value="{{ $value }}" {{ (string) $selected === (string) $value ? 'selected' : '' }}>
                {{ $text }}
            </option>
        @endforeach

        {{ $slot }}
    </select>
</div>
