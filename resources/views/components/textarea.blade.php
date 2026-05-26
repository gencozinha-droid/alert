@props([
    'label' => null,
    'name',
    'value' => null,
    'required' => false,
])

<x-input
    :label="$label"
    :name="$name"
    type="textarea"
    :value="$value"
    :required="$required"
    {{ $attributes->except(['label', 'name', 'value', 'required']) }}
>
    {{ $slot }}
</x-input>
