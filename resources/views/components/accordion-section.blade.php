@props(['title', 'icon', 'id', 'defaultExpanded' => false])

<div class="accordion-item nav-section" id="accordion-{{ $id }}">
    <div class="accordion-header" id="heading-{{ $id }}">
        <button class="accordion-button nav-section-title {{ $defaultExpanded ? '' : 'collapsed' }}" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#collapse-{{ $id }}" 
                aria-expanded="{{ $defaultExpanded ? 'true' : 'false' }}" 
                aria-controls="collapse-{{ $id }}">
            <i class="fas fa-{{ $icon }} me-2"></i>
            <span>{{ $title }}</span>
        </button>
    </div>
    
    <div id="collapse-{{ $id }}" 
         class="accordion-collapse collapse {{ $defaultExpanded ? 'show' : '' }}" 
         aria-labelledby="heading-{{ $id }}" 
         data-bs-parent="#sidebar-accordion">
        <div class="accordion-body nav-section-content">
            {{ $slot }}
        </div>
    </div>
</div>
