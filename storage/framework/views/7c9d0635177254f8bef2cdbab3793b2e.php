<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'icon', 'id', 'defaultExpanded' => false]));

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

foreach (array_filter((['title', 'icon', 'id', 'defaultExpanded' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div class="accordion-item nav-section" id="accordion-<?php echo e($id); ?>">
    <div class="accordion-header" id="heading-<?php echo e($id); ?>">
        <button class="accordion-button nav-section-title <?php echo e($defaultExpanded ? '' : 'collapsed'); ?>" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#collapse-<?php echo e($id); ?>" 
                aria-expanded="<?php echo e($defaultExpanded ? 'true' : 'false'); ?>" 
                aria-controls="collapse-<?php echo e($id); ?>">
            <i class="fas fa-<?php echo e($icon); ?> me-2"></i>
            <span><?php echo e($title); ?></span>
        </button>
    </div>
    
    <div id="collapse-<?php echo e($id); ?>" 
         class="accordion-collapse collapse <?php echo e($defaultExpanded ? 'show' : ''); ?>" 
         aria-labelledby="heading-<?php echo e($id); ?>" 
         data-bs-parent="#sidebar-accordion">
        <div class="accordion-body nav-section-content">
            <?php echo e($slot); ?>

        </div>
    </div>
</div>
<?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/components/accordion-section.blade.php ENDPATH**/ ?>