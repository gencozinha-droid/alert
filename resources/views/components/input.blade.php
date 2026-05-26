@props([
    'label' => null,
    'name',
    'type' => 'text',
    'value' => null,
    'required' => false,
])

@php
    $inputClasses = 'w-full rounded border border-gray-300 p-2 text-sm shadow-sm focus:border-alert-primary focus:outline-none focus:ring-2 focus:ring-alert-primary/20';
    if ($errors->has($name)) {
        $inputClasses .= ' border-red-500 focus:border-red-500 focus:ring-red-200';
    }
@endphp

<div {{ $attributes->merge(['class' => 'mb-4']) }}>
    @if($label && $type !== 'checkbox')
        <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-gray-700">
            {{ $label }}
            @if($required)<span class="text-red-500">*</span>@endif
        </label>
    @endif

    @if($type === 'textarea')
        <textarea
            name="{{ $name }}"
            id="{{ $name }}"
            {{ $required ? 'required' : '' }}
            {{ $attributes->except(['label', 'name', 'type', 'value', 'required', 'class'])->merge(['class' => $inputClasses]) }}
        >{{ old($name, $value) }}</textarea>
    @elseif($type === 'select')
        <select
            name="{{ $name }}"
            id="{{ $name }}"
            {{ $required ? 'required' : '' }}
            {{ $attributes->except(['label', 'name', 'type', 'value', 'required', 'class'])->merge(['class' => $inputClasses]) }}
        >
            {{ $slot }}
        </select>
    @elseif($type === 'checkbox')
        <label class="flex cursor-pointer items-center gap-2">
            <input
                type="checkbox"
                name="{{ $name }}"
                id="{{ $name }}"
                value="1"
                {{ old($name, $value) ? 'checked' : '' }}
                class="h-4 w-4 rounded border-gray-300 text-alert-primary focus:ring-alert-primary"
            >
            <span class="text-sm text-gray-700">{{ $label }}</span>
        </label>
    @else
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $name }}"
            value="{{ old($name, $value) }}"
            {{ $required ? 'required' : '' }}
            {{ $attributes->except(['label', 'name', 'type', 'value', 'required', 'class'])->merge(['class' => $inputClasses]) }}
        >
    @endif

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
