

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header do Apoiador -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="avatar-lg me-4">
                                    <i class="fas fa-user-circle fa-4x text-primary"></i>
                                </div>
                                <div>
                                    <h2 class="mb-1"><?php echo e($apoiador->nome); ?></h2>
                                    <p class="text-muted mb-2">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        <?php echo e($apoiador->bairro->nome ?? 'Bairro não informado'); ?>

                                    </p>
                                    <div class="d-flex gap-3">
                                        <span class="badge bg-primary"><?php echo e($apoiador->telefone); ?></span>
                                        <span class="badge bg-info"><?php echo e($apoiador->email); ?></span>
                                        <?php if($apoiador->ativo): ?>
                                            <span class="badge bg-success">Ativo</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inativo</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="row text-center">
                                <div class="col-4">
                                    <h4 class="text-primary mb-0"><?php echo e($estatisticas['total_engajamentos']); ?></h4>
                                    <small class="text-muted">Interações</small>
                                </div>
                                <div class="col-4">
                                    <h4 class="text-success mb-0"><?php echo e($estatisticas['total_registros']); ?></h4>
                                    <small class="text-muted">Atividades</small>
                                </div>
                                <div class="col-4">
                                    <h4 class="text-warning mb-0"><?php echo e($estatisticas['media_pontuacao']); ?></h4>
                                    <small class="text-muted">Pontuação</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estatísticas Detalhadas -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-comments fa-2x mb-2"></i>
                            <h4 class="mb-0"><?php echo e($estatisticas['total_engajamentos']); ?></h4>
                            <small>Engajamentos</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-clipboard-list fa-2x mb-2"></i>
                            <h4 class="mb-0"><?php echo e($estatisticas['total_registros']); ?></h4>
                            <small>Atividades</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                            <h4 class="mb-0"><?php echo e($estatisticas['total_reclamacoes']); ?></h4>
                            <small>Reclamações</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-tasks fa-2x mb-2"></i>
                            <h4 class="mb-0"><?php echo e($estatisticas['total_tarefas']); ?></h4>
                            <small>Tarefas</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline Unificada -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-clock me-2"></i>
                        Timeline de Interações - <?php echo e($apoiador->nome); ?>

                    </h5>
                </div>
                <div class="card-body">
                    <?php if($timeline->count() > 0): ?>
                        <div class="timeline">
                            <?php $__currentLoopData = $timeline; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-primary">
                                        <i class="fas fa-circle"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="card">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h6 class="card-title mb-0">
                                                    <?php echo e($item['titulo']); ?>

                                                </h6>
                                                <div class="d-flex gap-2">
                                                    <?php if(isset($item['status'])): ?>
                                                        <span class="badge badge-info">
                                                            <?php echo e(ucfirst($item['status'])); ?>

                                                        </span>
                                                    <?php endif; ?>
                                                    <?php if(isset($item['prioridade'])): ?>
                                                        <span class="badge badge-warning">
                                                            <?php echo e(ucfirst($item['prioridade'])); ?>

                                                        </span>
                                                    <?php endif; ?>
                                                    <small class="text-muted">
                                                        <?php echo e(\Carbon\Carbon::parse($item['data'])->format('d/m/Y H:i')); ?>

                                                    </small>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <p class="card-text"><?php echo e($item['descricao']); ?></p>
                                                
                                                <?php if(isset($item['pontuacao'])): ?>
                                                    <div class="mb-2">
                                                        <small class="text-muted">Pontuação:</small>
                                                        <div class="progress" style="height: 8px;">
                                                            <div class="progress-bar bg-warning" 
                                                                 style="width: <?php echo e(($item['pontuacao'] / 10) * 100); ?>%">
                                                            </div>
                                                        </div>
                                                        <small class="text-muted"><?php echo e($item['pontuacao']); ?>/10</small>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if(isset($item['duracao'])): ?>
                                                    <div class="mb-2">
                                                        <small class="text-muted">
                                                            <i class="fas fa-clock me-1"></i>
                                                            Duração: <?php echo e($item['duracao']); ?> minutos
                                                        </small>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if(isset($item['percentual'])): ?>
                                                    <div class="mb-2">
                                                        <small class="text-muted">Progresso:</small>
                                                        <div class="progress" style="height: 8px;">
                                                            <div class="progress-bar bg-success" 
                                                                 style="width: <?php echo e($item['percentual']); ?>%">
                                                            </div>
                                                        </div>
                                                        <small class="text-muted"><?php echo e($item['percentual']); ?>%</small>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if(isset($item['fotos']) && !empty($item['fotos'])): ?>
                                                    <div class="mt-3">
                                                        <small class="text-muted d-block mb-2">Fotos:</small>
                                                        <div class="row">
                                                            <?php $__currentLoopData = $item['fotos']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $foto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <div class="col-md-3 mb-2">
                                                                    <img src="<?php echo e(asset('storage/' . $foto)); ?>" 
                                                                         class="img-thumbnail" 
                                                                         style="max-height: 100px;"
                                                                         alt="Foto da atividade">
                                                                </div>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Nenhuma interação registrada</h5>
                            <p class="text-muted">Este apoiador ainda não possui interações registradas no sistema.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding: 20px 0;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 30px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
    padding-left: 60px;
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 0;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
}

.timeline-marker.engajamento { background: #007bff; }
.timeline-marker.registro { background: #28a745; }
.timeline-marker.reclamacao { background: #dc3545; }
.timeline-marker.tarefa { background: #ffc107; }
.timeline-marker.obra { background: #17a2b8; }

.timeline-content {
    position: relative;
}

.timeline-content .card {
    border-left: 4px solid #007bff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.timeline-content .card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    transform: translateY(-2px);
    transition: all 0.3s ease;
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function() {
    // Animações suaves
    $('.timeline-item').each(function(index) {
        $(this).delay(index * 100).animate({
            opacity: 1,
            left: 0
        }, 500);
    });
});
</script>
<?php $__env->stopPush(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\alert\resources\views/interacoes/show.blade.php ENDPATH**/ ?>