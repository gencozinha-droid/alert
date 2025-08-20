

<?php $__env->startSection('title', 'Dashboard Kanban - Sistema ALERT'); ?>

<?php $__env->startSection('page-title', 'Dashboard Kanban'); ?>

<?php $__env->startSection('content'); ?>
<div class="dashboard-kanban">
    <!-- Estatísticas Gerais -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?php echo e($totalProcessos ?? 0); ?></h4>
                            <small>Total de Processos</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-project-diagram fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?php echo e($processosConcluidos ?? 0); ?></h4>
                            <small>Concluídos</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?php echo e($processosUrgentes ?? 0); ?></h4>
                            <small>Urgentes</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?php echo e($processosPendentes ?? 0); ?></h4>
                            <small>Pendentes</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progresso Geral -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-line"></i> Progresso Geral</h5>
                </div>
                <div class="card-body">
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: <?php echo e($progressoGeral ?? 0); ?>%" 
                             aria-valuenow="<?php echo e($progressoGeral ?? 0); ?>" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                            <?php echo e($progressoGeral ?? 0); ?>%
                        </div>
                    </div>
                    <small class="text-muted">Percentual de processos concluídos</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Ações -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-trello"></i> Quadro Kanban</h5>
                <div>
                    <a href="<?php echo e(route('kanban.index')); ?>" class="btn btn-primary">
                        <i class="fas fa-external-link-alt"></i> Ver Kanban Completo
                    </a>
                    <a href="<?php echo e(route('processos.create')); ?>" class="btn btn-success">
                        <i class="fas fa-plus"></i> Novo Processo
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Resumo por Status -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-left-primary">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-clock"></i> Pendentes</h6>
                </div>
                <div class="card-body">
                    <h3 class="text-primary"><?php echo e($processosPendentes ?? 0); ?></h3>
                    <p class="text-muted mb-0">Processos aguardando análise</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card border-left-warning">
                <div class="card-header bg-warning text-white">
                    <h6 class="mb-0"><i class="fas fa-play"></i> Em Andamento</h6>
                </div>
                <div class="card-body">
                    <h3 class="text-warning"><?php echo e($processosEmAndamento ?? 0); ?></h3>
                    <p class="text-muted mb-0">Processos sendo executados</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card border-left-success">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-check"></i> Concluídos</h6>
                </div>
                <div class="card-body">
                    <h3 class="text-success"><?php echo e($processosConcluidos ?? 0); ?></h3>
                    <p class="text-muted mb-0">Processos finalizados</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Resumo por Prioridade -->
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-left-success">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-arrow-down"></i> Baixa</h6>
                </div>
                <div class="card-body">
                    <h4 class="text-success"><?php echo e($processosBaixaPrioridade ?? 0); ?></h4>
                    <small class="text-muted">Prioridade baixa</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card border-left-info">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-minus"></i> Média</h6>
                </div>
                <div class="card-body">
                    <h4 class="text-info"><?php echo e($processosMediaPrioridade ?? 0); ?></h4>
                    <small class="text-muted">Prioridade média</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card border-left-warning">
                <div class="card-header bg-warning text-white">
                    <h6 class="mb-0"><i class="fas fa-arrow-up"></i> Alta</h6>
                </div>
                <div class="card-body">
                    <h4 class="text-warning"><?php echo e($processosAltaPrioridade ?? 0); ?></h4>
                    <small class="text-muted">Prioridade alta</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card border-left-danger">
                <div class="card-header bg-danger text-white">
                    <h6 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Urgente</h6>
                </div>
                <div class="card-body">
                    <h4 class="text-danger"><?php echo e($processosUrgentes ?? 0); ?></h4>
                    <small class="text-muted">Prioridade urgente</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Processos Recentes -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Processos Recentes</h5>
                </div>
                <div class="card-body">
                    <?php if(isset($processosRecentes) && count($processosRecentes) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Título</th>
                                        <th>Subtipo</th>
                                        <th>Status</th>
                                        <th>Prioridade</th>
                                        <th>Data</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $processosRecentes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $processo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo e($processo->titulo); ?></strong>
                                                <?php if($processo->bairro): ?>
                                                    <br><small class="text-muted"><?php echo e($processo->bairro); ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php echo e($processo->getSubtipoColor()); ?>">
                                                    <i class="<?php echo e($processo->getSubtipoIcon()); ?>"></i>
                                                    <?php echo e($processo->getSubtipoLabel()); ?>

                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php echo e($processo->getStatusColor()); ?>">
                                                    <?php echo e($processo->getStatusLabel()); ?>

                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php echo e($processo->getPrioridadeColor()); ?>">
                                                    <i class="<?php echo e($processo->getPrioridadeIcon()); ?>"></i>
                                                    <?php echo e($processo->getPrioridadeLabel()); ?>

                                                </span>
                                            </td>
                                            <td>
                                                <small><?php echo e($processo->created_at->format('d/m/Y H:i')); ?></small>
                                            </td>
                                            <td>
                                                <a href="<?php echo e(route('processos.show', $processo->id)); ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Nenhum processo encontrado</p>
                            <a href="<?php echo e(route('processos.create')); ?>" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Criar Primeiro Processo
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.dashboard-kanban .card {
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.dashboard-kanban .card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
}

.dashboard-kanban .border-left-primary {
    border-left: 4px solid var(--primary-color) !important;
}

.dashboard-kanban .border-left-success {
    border-left: 4px solid var(--success-color) !important;
}

.dashboard-kanban .border-left-warning {
    border-left: 4px solid var(--warning-color) !important;
}

.dashboard-kanban .border-left-danger {
    border-left: 4px solid var(--danger-color) !important;
}

.dashboard-kanban .border-left-info {
    border-left: 4px solid var(--info-color) !important;
}

.dashboard-kanban .progress {
    border-radius: 10px;
    background-color: #f8f9fa;
}

.dashboard-kanban .progress-bar {
    border-radius: 10px;
    font-weight: 600;
}

.dashboard-kanban .table th {
    border-top: none;
    font-weight: 600;
    color: var(--dark-color);
}

.dashboard-kanban .badge {
    font-size: 0.8rem;
    padding: 0.5rem 0.75rem;
}

.dashboard-kanban .btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/dashboard/kanban.blade.php ENDPATH**/ ?>