<?php $__env->startSection('title', 'Detalhes da Ação'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-eye me-2"></i>
                    Detalhes da Ação
                </h1>
                <div>
                    <a href="<?php echo e(route('grupo-acoes.index')); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Voltar
                    </a>
                    <?php if($grupoAcao && $grupoAcao->id): ?>
                        <a href="<?php echo e(route('grupo-acoes.edit', $grupoAcao)); ?>" class="btn btn-primary">
                            <i class="fas fa-edit me-1"></i>
                            Editar
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Informações da Ação
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Informações Básicas</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nome:</strong></td>
                                    <td><?php echo e($grupoAcao->nome); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Categoria:</strong></td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo e($grupoAcao->categoria_label); ?></span>
                                    </td>
                                </tr>
                                <?php if($grupoAcao->subcategoria): ?>
                                <tr>
                                    <td><strong>Subcategoria:</strong></td>
                                    <td>
                                        <span class="badge bg-info"><?php echo e($grupoAcao->subcategoria_label); ?></span>
                                    </td>
                                </tr>
                                <?php endif; ?>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <?php
                                            $statusColors = [
                                                'pendente' => 'warning',
                                                'em_andamento' => 'info',
                                                'concluida' => 'success',
                                                'cancelada' => 'danger'
                                            ];
                                            $statusLabels = [
                                                'pendente' => 'Pendente',
                                                'em_andamento' => 'Em Andamento',
                                                'concluida' => 'Concluída',
                                                'cancelada' => 'Cancelada'
                                            ];
                                        ?>
                                        <span class="badge bg-<?php echo e($statusColors[$grupoAcao->status] ?? 'secondary'); ?>">
                                            <?php echo e($statusLabels[$grupoAcao->status] ?? $grupoAcao->status); ?>

                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Datas</h6>
                            <table class="table table-borderless">
                                <?php if($grupoAcao->data_solicitacao): ?>
                                <tr>
                                    <td><strong>Data da Solicitação:</strong></td>
                                    <td><?php echo e($grupoAcao->data_solicitacao->format('d/m/Y')); ?></td>
                                </tr>
                                <?php endif; ?>
                                <?php if($grupoAcao->data_encaminhamento): ?>
                                <tr>
                                    <td><strong>Data de Encaminhamento:</strong></td>
                                    <td><?php echo e($grupoAcao->data_encaminhamento->format('d/m/Y')); ?></td>
                                </tr>
                                <?php endif; ?>
                                <?php if($grupoAcao->data_finalizacao): ?>
                                <tr>
                                    <td><strong>Data de Finalização:</strong></td>
                                    <td><?php echo e($grupoAcao->data_finalizacao->format('d/m/Y')); ?></td>
                                </tr>
                                <?php endif; ?>
                                <tr>
                                    <td><strong>Criado em:</strong></td>
                                    <td><?php echo e($grupoAcao->created_at->format('d/m/Y H:i')); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Última atualização:</strong></td>
                                    <td><?php echo e($grupoAcao->updated_at->format('d/m/Y H:i')); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <?php if($grupoAcao->descricao): ?>
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-muted">Descrição</h6>
                            <div class="p-3 bg-light rounded">
                                <?php echo e($grupoAcao->descricao); ?>

                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($grupoAcao->observacoes): ?>
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-muted">Observações</h6>
                            <div class="p-3 bg-light rounded">
                                <?php echo e($grupoAcao->observacoes); ?>

                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($grupoAcao->arquivos && count($grupoAcao->arquivos) > 0): ?>
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-muted">Arquivos Anexados</h6>
                            <div class="row">
                                <?php $__currentLoopData = $grupoAcao->arquivos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $arquivo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-4 mb-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-file fa-3x text-primary mb-2"></i>
                                            <p class="mb-1"><?php echo e(basename($arquivo)); ?></p>
                                            <a href="<?php echo e($arquivo); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-download me-1"></i>
                                                Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/grupo-acoes/show.blade.php ENDPATH**/ ?>