

<?php $__env->startSection('title', 'Obras - ALERT'); ?>

<?php $__env->startSection('page-title', 'Gestão de Obras'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <!-- Estatísticas Gerais -->
    <div class="col-12 mb-4">
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0"><?php echo e($obrasEmAndamento); ?></h4>
                                <small>Em Andamento</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-play-circle fa-2x"></i>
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
                                <h4 class="mb-0"><?php echo e($obrasPausadas); ?></h4>
                                <small>Pausadas</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-pause-circle fa-2x"></i>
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
                                <h4 class="mb-0"><?php echo e($obrasConcluidas); ?></h4>
                                <small>Concluídas</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-secondary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0"><?php echo e($obrasPrevistas); ?></h4>
                                <small>Previstas</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-calendar fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estatísticas por Categoria -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Obras por Categoria</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2 mb-3">
                        <div class="text-center">
                            <div class="h4 text-primary"><?php echo e($obrasInfraestrutura); ?></div>
                            <small class="text-muted">Infraestrutura</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="text-center">
                            <div class="h4 text-success"><?php echo e($obrasSaude); ?></div>
                            <small class="text-muted">Saúde</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="text-center">
                            <div class="h4 text-info"><?php echo e($obrasEducacao); ?></div>
                            <small class="text-muted">Educação</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="text-center">
                            <div class="h4 text-warning"><?php echo e($obrasTransporte); ?></div>
                            <small class="text-muted">Transporte</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="text-center">
                            <div class="h4 text-danger"><?php echo e($obrasSeguranca); ?></div>
                            <small class="text-muted">Segurança</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="text-center">
                            <div class="h4 text-secondary"><?php echo e($obrasOutros); ?></div>
                            <small class="text-muted">Outros</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progresso Geral -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-tasks"></i> Progresso Geral das Obras</h5>
            </div>
            <div class="card-body">
                <div class="progress" style="height: 25px;">
                    <div class="progress-bar bg-success" role="progressbar" 
                         style="width: <?php echo e($progressoObras); ?>%" 
                         aria-valuenow="<?php echo e($progressoObras); ?>" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                        <?php echo e($progressoObras); ?>%
                    </div>
                </div>
                <small class="text-muted">Percentual de obras concluídas</small>
            </div>
        </div>
    </div>

    <!-- Ações -->
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h5><i class="fas fa-list"></i> Lista de Obras</h5>
            <div>
                <a href="<?php echo e(route('obras.relatorio')); ?>" class="btn btn-info btn-sm">
                    <i class="fas fa-chart-bar"></i> Relatório
                </a>
                <a href="<?php echo e(route('obras.create')); ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Nova Obra
                </a>
            </div>
        </div>
    </div>

    <!-- Tabela de Obras -->
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <?php if($obras->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Título</th>
                                    <th>Apoiador</th>
                                    <th>Categoria</th>
                                    <th>Status</th>
                                    <th>Progresso</th>
                                    <th>Data Início</th>
                                    <th>Previsão</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $obras; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $obra): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo e($obra->titulo); ?></strong>
                                            <?php if($obra->local): ?>
                                                <br><small class="text-muted"><?php echo e($obra->local); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($obra->apoiador): ?>
                                                <span class="badge bg-info"><?php echo e($obra->apoiador->nome); ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo e($obra->categoria_color); ?>">
                                                <i class="<?php echo e($obra->categoria_icon); ?>"></i>
                                                <?php echo e($obra->categoria_label); ?>

                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo e($obra->status_color); ?>">
                                                <i class="<?php echo e($obra->status_icon); ?>"></i>
                                                <?php echo e($obra->status_label); ?>

                                            </span>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-<?php echo e($obra->progresso_color); ?>" 
                                                     role="progressbar" 
                                                     style="width: <?php echo e($obra->percentual_conclusao); ?>%" 
                                                     aria-valuenow="<?php echo e($obra->percentual_conclusao); ?>" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                    <?php echo e($obra->formatted_percentual); ?>

                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo e($obra->formatted_data_inicio); ?></td>
                                        <td>
                                            <?php if($obra->data_prevista_conclusao): ?>
                                                <?php echo e($obra->formatted_data_prevista); ?>

                                                <?php if($obra->dias_atraso > 0): ?>
                                                    <br><small class="text-danger">Atraso: <?php echo e($obra->dias_atraso); ?> dias</small>
                                                <?php elseif($obra->dias_restantes): ?>
                                                    <br><small class="text-info">Restam: <?php echo e($obra->dias_restantes); ?> dias</small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-muted">Não definida</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="<?php echo e(route('obras.show', $obra)); ?>" 
                                                   class="btn btn-outline-info" 
                                                   title="Ver detalhes">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?php echo e(route('obras.edit', $obra)); ?>" 
                                                   class="btn btn-outline-warning" 
                                                   title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="<?php echo e(route('obras.destroy', $obra)); ?>" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Tem certeza que deseja excluir esta obra?')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" 
                                                            class="btn btn-outline-danger" 
                                                            title="Excluir">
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
                    <div class="d-flex justify-content-center mt-4">
                        <?php echo e($obras->links()); ?>

                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-tools fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Nenhuma obra registrada</h5>
                        <p class="text-muted">Comece registrando a primeira obra do município.</p>
                        <a href="<?php echo e(route('obras.create')); ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Registrar Primeira Obra
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/obras/index.blade.php ENDPATH**/ ?>