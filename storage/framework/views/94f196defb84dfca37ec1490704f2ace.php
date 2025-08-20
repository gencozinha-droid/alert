

<?php $__env->startSection('title', 'Impedimentos - ALERT'); ?>
<?php $__env->startSection('page-title', 'Impedimentos'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Gestão de Impedimentos
                </h5>
                <div>
                    <a href="<?php echo e(route('impedimentos.relatorio')); ?>" class="btn btn-info btn-sm me-2">
                        <i class="fas fa-chart-bar me-1"></i>Relatório
                    </a>
                    <a href="<?php echo e(route('impedimentos.create')); ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i>Novo Impedimento
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Estatísticas Gerais -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                                <h3><?php echo e(number_format($totalImpedimentos)); ?></h3>
                                <p class="mb-0">Total de Impedimentos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-exclamation-circle fa-3x mb-3"></i>
                                <h3><?php echo e(number_format($impedimentosAtivos)); ?></h3>
                                <p class="mb-0">Ativos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-clock fa-3x mb-3"></i>
                                <h3><?php echo e(number_format($impedimentosPendentes)); ?></h3>
                                <p class="mb-0">Pendentes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-check-circle fa-3x mb-3"></i>
                                <h3><?php echo e(number_format($impedimentosResolvidos)); ?></h3>
                                <p class="mb-0">Resolvidos (Mês)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estatísticas por Tipo -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-chart-pie me-2"></i>
                                    Impedimentos por Tipo
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-primary mb-0"><?php echo e(number_format($impedimentosInfraestrutura)); ?></h4>
                                            <small class="text-muted">Infraestrutura</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-warning mb-0"><?php echo e(number_format($impedimentosLicenciamento)); ?></h4>
                                            <small class="text-muted">Licenciamento</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-info mb-0"><?php echo e(number_format($impedimentosRecursos)); ?></h4>
                                            <small class="text-muted">Recursos</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-secondary mb-0"><?php echo e(number_format($impedimentosOutros)); ?></h4>
                                            <small class="text-muted">Outros</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Impedimentos -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-list me-2"></i>
                                    Todos os Impedimentos
                                </h6>
                            </div>
                            <div class="card-body">
                                <?php if($impedimentos->count() > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Título</th>
                                                    <th>Apoiador</th>
                                                    <th>Tipo</th>
                                                    <th>Prioridade</th>
                                                    <th>Status</th>
                                                    <th>Impacto</th>
                                                    <th>Data Início</th>
                                                    <th>Dias</th>
                                                    <th>Ações</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__currentLoopData = $impedimentos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $impedimento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr>
                                                        <td>
                                                            <strong><?php echo e($impedimento->titulo); ?></strong>
                                                            <?php if($impedimento->observacoes): ?>
                                                                <br><small class="text-muted"><?php echo e(Str::limit($impedimento->observacoes, 50)); ?></small>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <a href="<?php echo e(route('apoiadores.show', $impedimento->apoiador->id)); ?>" class="text-decoration-none">
                                                                <?php echo e($impedimento->apoiador->nome); ?>

                                                            </a>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-<?php echo e($impedimento->tipo_color); ?>">
                                                                <i class="<?php echo e($impedimento->tipo_icon); ?> me-1"></i>
                                                                <?php echo e($impedimento->tipo_label); ?>

                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-<?php echo e($impedimento->prioridade_color); ?>">
                                                                <?php echo e($impedimento->prioridade_label); ?>

                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-<?php echo e($impedimento->status_color); ?>">
                                                                <i class="<?php echo e($impedimento->status_icon); ?> me-1"></i>
                                                                <?php echo e($impedimento->status_label); ?>

                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-<?php echo e($impedimento->impacto_color); ?>">
                                                                <?php echo e($impedimento->impacto_label); ?>

                                                            </span>
                                                        </td>
                                                        <td><?php echo e($impedimento->formatted_data_inicio); ?></td>
                                                        <td>
                                                            <?php if($impedimento->status === 'resolvido'): ?>
                                                                <span class="text-success"><?php echo e($impedimento->dias_aberto); ?> dias</span>
                                                            <?php else: ?>
                                                                <span class="text-info"><?php echo e($impedimento->dias_aberto); ?> dias</span>
                                                                <?php if($impedimento->dias_restantes !== null): ?>
                                                                    <br><small class="text-muted"><?php echo e($impedimento->dias_restantes); ?> restantes</small>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <a href="<?php echo e(route('impedimentos.show', $impedimento->id)); ?>" class="btn btn-sm btn-outline-primary" title="Detalhes">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                                <a href="<?php echo e(route('impedimentos.edit', $impedimento->id)); ?>" class="btn btn-sm btn-outline-warning" title="Editar">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                <form action="<?php echo e(route('impedimentos.destroy', $impedimento->id)); ?>" method="POST" style="display: inline;">
                                                                    <?php echo csrf_field(); ?>
                                                                    <?php echo method_field('DELETE'); ?>
                                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir este impedimento?')">
                                                                        <i class="fas fa-trash"></i>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <!-- Paginação -->
                                    <div class="d-flex justify-content-center mt-3">
                                        <?php echo e($impedimentos->links()); ?>

                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-exclamation-triangle fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Nenhum impedimento encontrado</h5>
                                        <p class="text-muted">Clique no botão "Novo Impedimento" para começar a registrar impedimentos.</p>
                                        <a href="<?php echo e(route('impedimentos.create')); ?>" class="btn btn-primary">
                                            <i class="fas fa-plus me-1"></i>Novo Impedimento
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if(session('success')): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mostrar mensagem de sucesso
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
            alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            alertDiv.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(alertDiv);
            
            // Remover automaticamente após 5 segundos
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        });
    </script>
<?php endif; ?>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/impedimentos/index.blade.php ENDPATH**/ ?>