@props([
    'id',
    'type' => 'bar',
    'data' => [],
    'options' => [],
    'height' => 200,
])

<canvas
    id="{{ $id }}"
    height="{{ $height }}"
    x-data="chartWidget(@js($id), @js($type), @js($data), @js($options))"
    x-init="init()"
    {{ $attributes->except(['id', 'type', 'data', 'options', 'height']) }}
></canvas>
