

<?php $__env->startSection('title', 'Detalhes do Apoiador - ALERT'); ?>
<?php $__env->startSection('page-title', 'Detalhes do Apoiador'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>
                    <?php echo e($apoiador->nome); ?>

                </h5>
                <div>
                    <a href="<?php echo e(route('apoiadores.edit', $apoiador)); ?>" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit me-2"></i>Editar
                    </a>
                    <a href="<?php echo e(route('apoiadores.index')); ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-2"></i>Voltar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Informações Pessoais</h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Nome:</strong></td>
                                        <td><?php echo e($apoiador->nome); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td><?php echo e($apoiador->email); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Telefone:</strong></td>
                                        <td><?php echo e($apoiador->telefone); ?></td>
                                    </tr>
                                    <?php if($apoiador->data_nascimento): ?>
                                    <tr>
                                        <td><strong>Data de Nascimento:</strong></td>
                                        <td><?php echo e($apoiador->data_nascimento->format('d/m/Y')); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td>
                                            <?php if($apoiador->ativo): ?>
                                                <span class="badge bg-success">Ativo</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inativo</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Endereço</h6>
                                <table class="table table-borderless">
                                    <?php if($apoiador->endereco): ?>
                                    <tr>
                                        <td><strong>Endereço:</strong></td>
                                        <td><?php echo e($apoiador->endereco); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if($apoiador->bairro): ?>
                                    <tr>
                                        <td><strong>Bairro:</strong></td>
                                        <td><?php echo e($apoiador->bairro); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if($apoiador->cidade): ?>
                                    <tr>
                                        <td><strong>Cidade:</strong></td>
                                        <td><?php echo e($apoiador->cidade); ?>, <?php echo e($apoiador->estado); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if($apoiador->cep): ?>
                                    <tr>
                                        <td><strong>CEP:</strong></td>
                                        <td><?php echo e($apoiador->cep); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                </table>
                            </div>
                        </div>
                        
                        <?php if($apoiador->observacoes): ?>
                        <div class="mt-4">
                            <h6 class="text-muted mb-3">Observações</h6>
                            <p class="text-muted"><?php echo e($apoiador->observacoes); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <div class="avatar-lg mx-auto mb-3">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 80px; height: 80px; font-size: 2rem;">
                                        <?php echo e(strtoupper(substr($apoiador->nome, 0, 1))); ?>

                                    </div>
                                </div>
                                <h5><?php echo e($apoiador->nome); ?></h5>
                                <p class="text-muted"><?php echo e($apoiador->email); ?></p>
                                
                                <div class="row text-center mt-4">
                                    <div class="col-6">
                                        <h4 class="text-primary"><?php echo e($apoiador->reclamacoes->count()); ?></h4>
                                        <small class="text-muted">Reclamações</small>
                                    </div>
                                    <div class="col-6">
                                        <h4 class="text-success"><?php echo e($apoiador->engajamentos->count()); ?></h4>
                                        <small class="text-muted">Engajamentos</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if($apoiador->documentos->count() > 0): ?>
                <div class="mt-4">
                    <h6 class="text-muted mb-3">
                        <i class="fas fa-file me-2"></i>
                        Documentos (<?php echo e($apoiador->documentos->count()); ?>)
                    </h6>
                    <div class="row">
                        <?php $__currentLoopData = $apoiador->documentos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $documento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-file-pdf fa-2x text-danger"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1"><?php echo e($documento->nome_original); ?></h6>
                                            <small class="text-muted"><?php echo e($documento->tamanho_formatado); ?></small>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <a href="<?php echo e(route('documentos.download', ['apoiador' => $apoiador, 'documento' => $documento])); ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download me-2"></i>Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if($apoiador->reclamacoes->count() > 0): ?>
                <div class="mt-4">
                    <h6 class="text-muted mb-3">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Reclamações Recentes
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Status</th>
                                    <th>Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $apoiador->reclamacoes->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reclamacao): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($reclamacao->titulo); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo e($reclamacao->status_color); ?>">
                                            <?php echo e($reclamacao->status); ?>

                                        </span>
                                    </td>
                                    <td><?php echo e($reclamacao->created_at->format('d/m/Y')); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\alert\resources\views/apoiadores/show.blade.php ENDPATH**/ ?>