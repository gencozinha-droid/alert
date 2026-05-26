@props(['title' => null, 'icon' => null])

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800']) }}>
    @if(isset($header) || $title)
        <div class="flex items-center justify-between border-b border-gray-200 p-4">
            @isset($header)
                {{ $header }}
            @else
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    @if($icon)
                        <i class="fas fa-{{ $icon }} text-alert-primary"></i>
                    @endif
                    {{ $title }}
                </h3>
            @endisset
            @isset($actions)
                <div class="flex items-center gap-2">
                    {{ $actions }}
                </div>
            @endisset
        </div>
    @endif
    <div class="p-4">
        {{ $slot }}
    </div>
</div>
