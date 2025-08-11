@props(['title', 'subtitle', 'icon', 'color' => 'primary', 'actions' => [], 'expandable' => false, 'defaultExpanded' => false])

<div class="card interactive-card mb-3" {{ $attributes }}>
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <i class="fas fa-{{ $icon }} text-{{ $color }} me-2"></i>
            <div>
                <h6 class="mb-0">{{ $title }}</h6>
                @if($subtitle)
                    <small class="text-muted">{{ $subtitle }}</small>
                @endif
            </div>
        </div>
        
        <div class="card-actions">
            @foreach($actions as $action)
                <button type="button" 
                        class="btn btn-sm btn-{{ $action['color'] ?? 'outline-secondary' }} me-1"
                        onclick="{{ $action['onclick'] ?? '' }}"
                        title="{{ $action['title'] ?? '' }}">
                    <i class="fas fa-{{ $action['icon'] }}"></i>
                    @if(isset($action['text']))
                        <span class="ms-1">{{ $action['text'] }}</span>
                    @endif
                </button>
            @endforeach
            
            @if($expandable)
                <button type="button" 
                        class="btn btn-sm btn-outline-secondary"
                        data-bs-toggle="collapse" 
                        data-bs-target="#card-content-{{ $attributes->get('id', 'default') }}"
                        aria-expanded="{{ $defaultExpanded ? 'true' : 'false' }}">
                    <i class="fas fa-chevron-down"></i>
                </button>
            @endif
        </div>
    </div>
    
    <div class="card-body">
        @if($expandable)
            <div class="collapse {{ $defaultExpanded ? 'show' : '' }}" id="card-content-{{ $attributes->get('id', 'default') }}">
                {{ $slot }}
            </div>
        @else
            {{ $slot }}
        @endif
    </div>
</div>

<style>
.interactive-card {
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
    border-radius: 10px;
}

.interactive-card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    transform: translateY(-2px);
}

.interactive-card .card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
    padding: 1rem;
}

.interactive-card .card-actions {
    display: flex;
    align-items: center;
}

.interactive-card .btn {
    border-radius: 6px;
    font-size: 0.875rem;
    padding: 0.375rem 0.75rem;
}

.interactive-card .btn:hover {
    transform: translateY(-1px);
}

.card-actions .btn:last-child {
    margin-right: 0;
}
</style> 