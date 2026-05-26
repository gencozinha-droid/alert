@props(['variant' => 'secondary'])

@php
    $variants = [
        'success' => 'bg-green-100 text-green-800',
        'secondary' => 'bg-gray-100 text-gray-800',
        'warning' => 'bg-amber-100 text-amber-800',
        'info' => 'bg-cyan-100 text-cyan-800',
        'danger' => 'bg-red-100 text-red-800',
        'primary' => 'bg-alert-primary/10 text-alert-primary',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ' . ($variants[$variant] ?? $variants['secondary'])]) }}>
    {{ $slot }}
</span>
