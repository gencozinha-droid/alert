@props([
    'title',
    'subtitle' => null,
    'icon' => null,
])

<div {{ $attributes->merge(['class' => 'mb-6 flex flex-wrap items-center justify-between gap-4']) }}>
    <div>
        <h1 class="flex items-center gap-2 text-2xl font-bold text-gray-900">
            @if($icon)
                <i class="fas fa-{{ $icon }} text-alert-primary"></i>
            @endif
            {{ $title }}
        </h1>
        @if($subtitle)
            <p class="mt-1 text-sm text-gray-500">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
