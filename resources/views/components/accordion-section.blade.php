@props(['title', 'icon', 'id', 'defaultExpanded' => false])

<div class="mb-2 pb-2" style="border-bottom:1px solid rgba(0,0,0,0.07);" id="accordion-{{ $id }}">
    <button
        type="button"
        data-collapse-toggle
        data-collapse-target="#collapse-{{ $id }}"
        aria-expanded="{{ $defaultExpanded ? 'true' : 'false' }}"
        aria-controls="collapse-{{ $id }}"
        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-bold uppercase tracking-wide transition"
        style="color:#3A3735; letter-spacing:.06em;"
        onmouseover="this.style.background='rgba(123,149,171,0.14)'; this.style.color='#2A2725';"
        onmouseout="this.style.background=''; this.style.color='#3A3735';"
    >
        <i class="fas fa-{{ $icon }} w-5 text-center" style="color:#6A7D8F;"></i>
        <span class="flex-1">{{ $title }}</span>
        <i class="fas fa-chevron-down text-xs transition-transform" aria-hidden="true" style="color:#9A948E;"></i>
    </button>

    <div
        id="collapse-{{ $id }}"
        data-collapse-panel
        class="{{ $defaultExpanded ? '' : 'hidden' }} mt-1 space-y-1 pl-2"
        aria-labelledby="heading-{{ $id }}"
    >
        {{ $slot }}
    </div>
</div>
