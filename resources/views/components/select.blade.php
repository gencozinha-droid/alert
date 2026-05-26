@props([
    'label' => null,
    'name',
    'required' => false,
])

<x-input
    :label="$label"
    :name="$name"
    type="select"
    :required="$required"
    {{ $attributes->except(['label', 'name', 'required']) }}
>
    {{ $slot }}
</x-input>
