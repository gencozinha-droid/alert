@props([
    'name' => 'modal',
    'title' => null,
    'maxWidth' => 'lg',
])

@php
    $maxWidthClass = match($maxWidth) {
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        '4xl' => 'max-w-4xl',
        default => 'max-w-lg',
    };
@endphp

<div
    x-data="{ show: false, modalTitle: @js($title ?? ''), modalSrc: '' }"
    @open-modal.window="if ($event.detail?.name === @js($name) || $event.detail === @js($name)) { show = true; if ($event.detail?.title) modalTitle = $event.detail.title; if ($event.detail?.src) modalSrc = $event.detail.src; }"
    @close-modal.window="if (!$event.detail || $event.detail === @js($name) || $event.detail?.name === @js($name)) show = false"
    @keydown.escape.window="show = false"
    x-show="show"
    x-cloak
    class="fixed inset-0 z-50 overflow-y-auto"
    {{ $attributes }}
>
    <div class="fixed inset-0 bg-black/50 transition-opacity" @click="show = false" aria-hidden="true"></div>

    <div class="flex min-h-full items-center justify-center p-4">
        <div
            x-show="show"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative w-full {{ $maxWidthClass }} rounded-lg bg-white shadow-xl"
            @click.stop
        >
            @if($title || isset($header))
                <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3">
                    @isset($header)
                        {{ $header }}
                    @else
                        <h3 class="text-lg font-semibold text-gray-800" x-text="modalTitle || @js($title)"></h3>
                    @endisset
                    <button type="button" class="rounded p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600" @click="show = false">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            <div class="p-4">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
