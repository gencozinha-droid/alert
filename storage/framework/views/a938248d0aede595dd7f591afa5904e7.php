<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'subtitle', 'icon', 'color' => 'primary', 'actions' => [], 'expandable' => false, 'defaultExpanded' => false]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['title', 'subtitle', 'icon', 'color' => 'primary', 'actions' => [], 'expandable' => false, 'defaultExpanded' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div class="card interactive-card mb-3" <?php echo e($attributes); ?>>
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <i class="fas fa-<?php echo e($icon); ?> text-<?php echo e($color); ?> me-2"></i>
            <div>
                <h6 class="mb-0"><?php echo e($title); ?></h6>
                <?php if($subtitle): ?>
                    <small class="text-muted"><?php echo e($subtitle); ?></small>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card-actions">
            <?php $__currentLoopData = $actions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button type="button" 
                        class="btn btn-sm btn-<?php echo e($action['color'] ?? 'outline-secondary'); ?> me-1"
                        onclick="<?php echo e($action['onclick'] ?? ''); ?>"
                        title="<?php echo e($action['title'] ?? ''); ?>">
                    <i class="fas fa-<?php echo e($action['icon']); ?>"></i>
                    <?php if(isset($action['text'])): ?>
                        <span class="ms-1"><?php echo e($action['text']); ?></span>
                    <?php endif; ?>
                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
            <?php if($expandable): ?>
                <button type="button" 
                        class="btn btn-sm btn-outline-secondary"
                        data-bs-toggle="collapse" 
                        data-bs-target="#card-content-<?php echo e($attributes->get('id', 'default')); ?>"
                        aria-expanded="<?php echo e($defaultExpanded ? 'true' : 'false'); ?>">
                    <i class="fas fa-chevron-down"></i>
                </button>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="card-body">
        <?php if($expandable): ?>
            <div class="collapse <?php echo e($defaultExpanded ? 'show' : ''); ?>" id="card-content-<?php echo e($attributes->get('id', 'default')); ?>">
                <?php echo e($slot); ?>

            </div>
        <?php else: ?>
            <?php echo e($slot); ?>

        <?php endif; ?>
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
</style> <?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/components/interactive-card.blade.php ENDPATH**/ ?>