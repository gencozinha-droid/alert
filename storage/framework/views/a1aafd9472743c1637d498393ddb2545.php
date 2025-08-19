

<?php $__env->startSection('title', 'Apoiadores - ALERT'); ?>
<?php $__env->startSection('page-title', 'Apoiadores'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i>
                    Lista de Apoiadores
                </h5>
                <a href="<?php echo e(route('apoiadores.create')); ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Novo Apoiador
                </a>
            </div>
            <div class="card-body">
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Nome</th>
                                <th>Email</th>
                                <th>Telefone</th>
                                <th>Cidade</th>
                                <th>Status</th>
                                <th>Documentos</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $apoiadores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apoiador): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-3">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px;">
                                                    <?php echo e(strtoupper(substr($apoiador->nome, 0, 1))); ?>

                                                </div>
                                            </div>
                                            <div>
                                                <strong><?php echo e($apoiador->nome); ?></strong>
                                                <?php if($apoiador->data_nascimento): ?>
                                                    <br><small class="text-muted"><?php echo e($apoiador->data_nascimento->format('d/m/Y')); ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo e($apoiador->email); ?></td>
                                    <td><?php echo e($apoiador->telefone); ?></td>
                                    <td>
                                        <?php if($apoiador->cidade): ?>
                                            <?php echo e($apoiador->cidade); ?>, <?php echo e($apoiador->estado); ?>

                                        <?php else: ?>
                                            <span class="text-muted">Não informado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($apoiador->ativo): ?>
                                            <span class="badge bg-success">Ativo</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inativo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?php echo e($apoiador->documentos->count()); ?> docs</span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?php echo e(route('apoiadores.show', $apoiador)); ?>" class="btn btn-sm btn-outline-primary" title="Visualizar">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo e(route('apoiadores.edit', $apoiador)); ?>" class="btn btn-sm btn-outline-warning" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" action="<?php echo e(route('apoiadores.destroy', $apoiador)); ?>" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir este apoiador?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-users fa-3x mb-3"></i>
                                            <h5>Nenhum apoiador cadastrado</h5>
                                            <p>Clique no botão "Novo Apoiador" para começar a cadastrar.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($apoiadores->hasPages()): ?>
                    <div class="d-flex justify-content-center mt-4">
                        <?php echo e($apoiadores->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/apoiadores/index.blade.php ENDPATH**/ ?>