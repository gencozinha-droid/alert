

<?php $__env->startSection('title', 'Solicitações'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-clipboard-list"></i>
                            Solicitações
                        </h3>
                        <a href="<?php echo e(route('solicitacoes.create')); ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Nova Solicitação
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Solicitante</th>
                                    <th>Status</th>
                                    <th>Data</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $solicitacoes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $solicitacao): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo e($solicitacao->titulo); ?></strong>
                                        </td>
                                        <td><?php echo e($solicitacao->apoiador->nome ?? 'N/A'); ?></td>
                                        <td>
                                            <?php if($solicitacao->status == 'pendente'): ?>
                                                <span class="badge badge-warning">Pendente</span>
                                            <?php elseif($solicitacao->status == 'em_andamento'): ?>
                                                <span class="badge badge-info">Em Andamento</span>
                                            <?php elseif($solicitacao->status == 'concluida'): ?>
                                                <span class="badge badge-success">Concluída</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary"><?php echo e($solicitacao->status); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e($solicitacao->created_at->format('d/m/Y')); ?></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="<?php echo e(route('solicitacoes.show', $solicitacao)); ?>" 
                                                   class="btn btn-sm btn-info" title="Ver">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?php echo e(route('solicitacoes.edit', $solicitacao)); ?>" 
                                                   class="btn btn-sm btn-warning" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="<?php echo e(route('solicitacoes.destroy', $solicitacao)); ?>" 
                                                      method="POST" style="display: inline;">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Tem certeza que deseja excluir esta solicitação?')"
                                                            title="Excluir">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle"></i>
                                                Nenhuma solicitação encontrada.
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center">
                        <?php echo e($solicitacoes->links()); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/solicitacoes/index.blade.php ENDPATH**/ ?>