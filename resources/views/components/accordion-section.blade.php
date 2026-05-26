@props(['title', 'icon', 'id', 'defaultExpanded' => false])

<div class="mb-2 border-b border-white/10 pb-2" id="accordion-{{ $id }}">
    <button
        type="button"
        data-collapse-toggle
        data-collapse-target="#collapse-{{ $id }}"
        aria-expanded="{{ $defaultExpanded ? 'true' : 'false' }}"
        aria-controls="collapse-{{ $id }}"
        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-bold uppercase tracking-wide text-slate-300 transition hover:bg-white/10 hover:text-white"
    >
        <i class="fas fa-{{ $icon }} w-5 text-center"></i>
        <span class="flex-1">{{ $title }}</span>
        <i class="fas fa-chevron-down text-xs transition-transform" aria-hidden="true"></i>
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
