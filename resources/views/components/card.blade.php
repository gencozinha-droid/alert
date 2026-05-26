@props(['title' => null, 'icon' => null])

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl']) }}
     style="
        background: rgba(255,255,255,0.72);
        border: 1px solid rgba(255,255,255,0.55);
        box-shadow: 0 4px 16px rgba(0,0,0,0.06), 0 1px 4px rgba(0,0,0,0.04);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
     "
>
    @if(isset($header) || $title)
        <div class="flex items-center justify-between p-4" style="border-bottom: 1px solid rgba(0,0,0,0.07);">
            @isset($header)
                {{ $header }}
            @else
                <h3 class="flex items-center gap-2 text-lg font-semibold" style="color:#4A4744;">
                    @if($icon)
                        <i class="fas fa-{{ $icon }}" style="color:#5E7C8D;"></i>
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
