

<?php $__env->startSection('title', 'Contatos de Entidades'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-address-book"></i>
                            Contatos de Entidades
                        </h3>
                        <a href="<?php echo e(route('contatos-entidades.create')); ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Novo Contato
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
                                    <th>Nome</th>
                                    <th>Entidade</th>
                                    <th>Cargo</th>
                                    <th>Telefone</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $contatos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contato): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo e($contato->nome); ?></strong>
                                            <?php if($contato->contato_principal): ?>
                                                <span class="badge badge-primary">Principal</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e($contato->entidade->nome ?? 'N/A'); ?></td>
                                        <td><?php echo e($contato->cargo ?? 'N/A'); ?></td>
                                        <td>
                                            <?php if($contato->telefone): ?>
                                                <i class="fas fa-phone"></i> <?php echo e($contato->telefone); ?>

                                            <?php endif; ?>
                                            <?php if($contato->celular): ?>
                                                <br><i class="fas fa-mobile-alt"></i> <?php echo e($contato->celular); ?>

                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($contato->email): ?>
                                                <i class="fas fa-envelope"></i> <?php echo e($contato->email); ?>

                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($contato->ativo): ?>
                                                <span class="badge badge-success">Ativo</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Inativo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="<?php echo e(route('contatos-entidades.show', $contato)); ?>" 
                                                   class="btn btn-sm btn-info" title="Ver">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?php echo e(route('contatos-entidades.edit', $contato)); ?>" 
                                                   class="btn btn-sm btn-warning" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="<?php echo e(route('contatos-entidades.destroy', $contato)); ?>" 
                                                      method="POST" style="display: inline;">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Tem certeza que deseja excluir este contato?')"
                                                            title="Excluir">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle"></i>
                                                Nenhum contato encontrado.
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center">
                        <?php echo e($contatos->links()); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/contatos-entidades/index.blade.php ENDPATH**/ ?>