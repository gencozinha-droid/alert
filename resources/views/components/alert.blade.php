@props(['variant' => 'info'])

@php
    $variants = [
        'success' => 'border-green-200 bg-green-50 text-green-800',
        'danger' => 'border-red-200 bg-red-50 text-red-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-900',
        'info' => 'border-cyan-200 bg-cyan-50 text-cyan-900',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'mb-4 rounded-lg border px-4 py-3 ' . ($variants[$variant] ?? $variants['info'])]) }}>
    {{ $slot }}
</div>
