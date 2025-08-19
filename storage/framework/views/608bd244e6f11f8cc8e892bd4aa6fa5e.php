

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-users-cog text-primary me-2"></i>
                    Interações - CRM Político
                </h1>
                <div>
                    <a href="<?php echo e(route('interacoes.timeline')); ?>" class="btn btn-outline-primary me-2">
                        <i class="fas fa-clock me-1"></i>Linha do Tempo
                    </a>
                    <a href="<?php echo e(route('interacoes.relatorio')); ?>" class="btn btn-outline-info">
                        <i class="fas fa-chart-bar me-1"></i>Relatório
                    </a>
                </div>
            </div>

            <!-- Estatísticas Gerais -->
            <div class="row mb-4">
                <div class="col-md-2">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-2x mb-2"></i>
                            <h4 class="mb-0"><?php echo e(number_format($estatisticas['total_apoiadores'])); ?></h4>
                            <small>Apoiadores</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-comments fa-2x mb-2"></i>
                            <h4 class="mb-0"><?php echo e(number_format($estatisticas['total_interacoes'])); ?></h4>
                            <small>Interações</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-envelope fa-2x mb-2"></i>
                            <h4 class="mb-0"><?php echo e(number_format($estatisticas['total_mensagens'])); ?></h4>
                            <small>Mensagens</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-clipboard-list fa-2x mb-2"></i>
                            <h4 class="mb-0"><?php echo e(number_format($estatisticas['total_atividades'])); ?></h4>
                            <small>Atividades</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                            <h4 class="mb-0"><?php echo e(number_format($estatisticas['total_reclamacoes'])); ?></h4>
                            <small>Reclamações</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-secondary text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-tasks fa-2x mb-2"></i>
                            <h4 class="mb-0"><?php echo e(number_format($estatisticas['total_tarefas'])); ?></h4>
                            <small>Tarefas</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de Apoiadores com Interações -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>
                        Apoiadores e suas Interações
                    </h5>
                </div>
                <div class="card-body">
                    <?php if($apoiadores->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Apoiador</th>
                                        <th>Contato</th>
                                        <th>Última Interação</th>
                                        <th>Total Interações</th>
                                        <th>Status</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $apoiadores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apoiador): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $ultimaInteracao = collect();
                                            
                                            if($apoiador->engajamentos->count() > 0) {
                                                $ultimaInteracao->push($apoiador->engajamentos->first()->data_interacao);
                                            }
                                            if($apoiador->registros->count() > 0) {
                                                $ultimaInteracao->push($apoiador->registros->first()->created_at);
                                            }
                                            if($apoiador->reclamacoes->count() > 0) {
                                                $ultimaInteracao->push($apoiador->reclamacoes->first()->created_at);
                                            }
                                            
                                            $ultimaData = $ultimaInteracao->max();
                                            $totalInteracoes = $apoiador->engajamentos->count() + $apoiador->registros->count();
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm me-3">
                                                        <i class="fas fa-user-circle fa-2x text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0"><?php echo e($apoiador->nome); ?></h6>
                                                        <small class="text-muted"><?php echo e($apoiador->bairro->nome ?? 'N/A'); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <small class="text-muted d-block"><?php echo e($apoiador->telefone); ?></small>
                                                    <small class="text-muted"><?php echo e($apoiador->email); ?></small>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if($ultimaData): ?>
                                                    <span class="badge bg-info">
                                                        <?php echo e(\Carbon\Carbon::parse($ultimaData)->diffForHumans()); ?>

                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Nunca</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="badge bg-primary me-2"><?php echo e($totalInteracoes); ?></span>
                                                    <div class="progress flex-grow-1" style="height: 6px;">
                                                        <?php
                                                            $percentual = $totalInteracoes > 0 ? min(100, ($totalInteracoes / 10) * 100) : 0;
                                                        ?>
                                                        <div class="progress-bar bg-success" style="width: <?php echo e($percentual); ?>%"></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if($apoiador->ativo): ?>
                                                    <span class="badge bg-success">Ativo</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Inativo</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="<?php echo e(route('interacoes.show', $apoiador->id)); ?>" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       title="Ver Timeline">
                                                        <i class="fas fa-clock"></i>
                                                    </a>
                                                    <a href="<?php echo e(route('apoiadores.show', $apoiador->id)); ?>" 
                                                       class="btn btn-sm btn-outline-info" 
                                                       title="Ver Detalhes">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="<?php echo e(route('apoiadores.edit', $apoiador->id)); ?>" 
                                                       class="btn btn-sm btn-outline-warning" 
                                                       title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Paginação -->
                        <div class="d-flex justify-content-center mt-4">
                            <?php echo e($apoiadores->links()); ?>

                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Nenhum apoiador encontrado</h5>
                            <p class="text-muted">Adicione apoiadores para começar a usar o CRM político.</p>
                            <a href="<?php echo e(route('apoiadores.create')); ?>" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Adicionar Apoiador
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    $(document).ready(function() {
        // Tooltips
        $('[data-toggle="tooltip"]').tooltip();
        
        // Filtros dinâmicos podem ser adicionados aqui
    });
</script>
<?php $__env->stopPush(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/interacoes/index.blade.php ENDPATH**/ ?>