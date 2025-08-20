

<?php $__env->startSection('title', 'Projetos de Lei - ALERT'); ?>
<?php $__env->startSection('page-title', 'Projetos de Lei'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-file-alt me-2"></i>
                    Projetos de Lei
                </h5>
                <a href="<?php echo e(route('projetos-lei.create')); ?>" class="btn btn-success">
                    <i class="fas fa-plus"></i> Novo Projeto
                </a>
            </div>
            <div class="card-body">
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Módulo de Projetos de Lei</h5>
                    <p class="text-muted">Este módulo está em desenvolvimento.</p>
                    <a href="<?php echo e(route('projetos-lei.create')); ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Criar Primeiro Projeto
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/projetos-lei/index.blade.php ENDPATH**/ ?>