

<?php $__env->startSection('title', 'Portais Públicos'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-link text-primary"></i>
                    Portais Públicos
                </h1>
                <div>
                    <a href="<?php echo e(route('portais.create')); ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Novo Portal
                    </a>
                    <a href="<?php echo e(route('portais.dashboard')); ?>" class="btn btn-info">
                        <i class="fas fa-chart-bar"></i> Dashboard
                    </a>
                </div>
            </div>

            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Filtros por Categoria -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="mb-3">Filtrar por Categoria:</h6>
                            <div class="btn-group" role="group">
                                <a href="<?php echo e(route('portais.index')); ?>" 
                                   class="btn btn-outline-primary <?php echo e(!request('categoria') ? 'active' : ''); ?>">
                                    Todas
                                </a>
                                <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('portais.index', ['categoria' => $categoria])); ?>" 
                                       class="btn btn-outline-primary <?php echo e(request('categoria') == $categoria ? 'active' : ''); ?>">
                                        <?php echo e($categoria); ?>

                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Links de Acesso Rápido -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-bolt text-warning"></i>
                                Links de Acesso Rápido
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Municipais -->
                            <div class="mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-city"></i> 🌆 Maricá
                                </h6>
                                <div class="row">
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.camaramarica.rj.gov.br/" target="_blank" 
                                           class="btn btn-outline-primary btn-block w-100">
                                            <i class="fas fa-landmark"></i> Câmara Municipal
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.marica.rj.gov.br/" target="_blank" 
                                           class="btn btn-outline-primary btn-block w-100">
                                            <i class="fas fa-city"></i> Prefeitura de Maricá
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://ept.marica.rj.gov.br/" target="_blank" 
                                           class="btn btn-outline-primary btn-block w-100">
                                            <i class="fas fa-bus"></i> Transporte Gratuito (EPT)
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://codemar-sa.com.br/" target="_blank" 
                                           class="btn btn-outline-primary btn-block w-100">
                                            <i class="fas fa-building"></i> Codemar (Desenvolvimento)
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://ictim.marica.rj.gov.br/" target="_blank" 
                                           class="btn btn-outline-primary btn-block w-100">
                                            <i class="fas fa-flask"></i> ICTIM (Inovação)
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Federais -->
                            <div class="mb-4">
                                <h6 class="text-success mb-3">
                                    <i class="fas fa-flag"></i> 🇧🇷 Governo Federal
                                </h6>
                                <div class="row">
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.gov.br/" target="_blank" 
                                           class="btn btn-outline-success btn-block w-100">
                                            <i class="fas fa-flag"></i> Portal do Governo
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.transparencia.gov.br/" target="_blank" 
                                           class="btn btn-outline-success btn-block w-100">
                                            <i class="fas fa-search"></i> Portal da Transparência
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.fnde.gov.br/" target="_blank" 
                                           class="btn btn-outline-success btn-block w-100">
                                            <i class="fas fa-graduation-cap"></i> FNDE (Educação)
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.gov.br/saude" target="_blank" 
                                           class="btn btn-outline-success btn-block w-100">
                                            <i class="fas fa-hospital"></i> Ministério da Saúde
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de Portais -->
            <div class="row">
                <?php $__empty_1 = true; $__currentLoopData = $portais; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $portal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="card-title mb-0">
                                    <i class="<?php echo e($portal->categoria_icon); ?> text-<?php echo e($portal->categoria_color); ?>"></i>
                                    <?php echo e($portal->categoria); ?>

                                </h6>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                            type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="<?php echo e(route('portais.show', $portal)); ?>">
                                                <i class="fas fa-eye"></i> Visualizar
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?php echo e(route('portais.edit', $portal)); ?>">
                                                <i class="fas fa-edit"></i> Editar
                                            </a>
                                        </li>
                                        <li>
                                            <button class="dropdown-item" 
                                                    onclick="toggleStatus(<?php echo e($portal->id); ?>)">
                                                <i class="fas fa-<?php echo e($portal->ativo ? 'eye-slash' : 'eye'); ?>"></i>
                                                <?php echo e($portal->ativo ? 'Desativar' : 'Ativar'); ?>

                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo e($portal->titulo); ?></h5>
                                <?php if($portal->descricao): ?>
                                    <p class="card-text text-muted"><?php echo e($portal->descricao); ?></p>
                                <?php endif; ?>
                                <div class="d-grid">
                                    <a href="<?php echo e($portal->url_formatada); ?>" 
                                       target="_blank" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-external-link-alt"></i> Acessar
                                    </a>
                                </div>
                            </div>
                            <div class="card-footer">
                                <small class="text-muted">
                                    <i class="fas fa-clock"></i> 
                                    Atualizado em <?php echo e($portal->updated_at->format('d/m/Y H:i')); ?>

                                </small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <i class="fas fa-link fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Nenhum portal encontrado</h5>
                                <p class="text-muted">Clique no botão "Novo Portal" para começar.</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function toggleStatus(portalId) {
    if (confirm('Tem certeza que deseja alterar o status deste portal?')) {
        fetch(`/portais/${portalId}/toggle-status`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erro ao alterar status: ' + data.message);
            }
        })
        .catch(error => {
            alert('Erro ao alterar status: ' + error.message);
        });
    }
}
</script>
<?php $__env->stopPush(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/portais/index.blade.php ENDPATH**/ ?>