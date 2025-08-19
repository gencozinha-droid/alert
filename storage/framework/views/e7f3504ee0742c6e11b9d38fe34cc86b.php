

<?php $__env->startSection('title', 'Processos'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="fas fa-cogs text-primary"></i>
                Processos
            </h1>
            <p class="text-muted">Gerencie obras, impedimentos, reclamações, solicitações e entregas de forma unificada</p>
        </div>
        <div>
            <a href="<?php echo e(route('processos.create')); ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Novo Processo
            </a>
            <a href="<?php echo e(route('processos.relatorio')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-chart-bar"></i> Relatório
            </a>
        </div>
    </div>

    <!-- Estatísticas -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h4><?php echo e($estatisticas['total']); ?></h4>
                    <small>Total</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h4><?php echo e($estatisticas['obras']); ?></h4>
                    <small>Obras</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h4><?php echo e($estatisticas['impedimentos']); ?></h4>
                    <small>Impedimentos</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h4><?php echo e($estatisticas['reclamacoes']); ?></h4>
                    <small>Reclamações</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h4><?php echo e($estatisticas['entregas']); ?></h4>
                    <small>Entregas</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-secondary text-white">
                <div class="card-body text-center">
                    <h4><?php echo e($estatisticas['urgentes']); ?></h4>
                    <small>Urgentes</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros Otimizados -->
    <?php if (isset($component)) { $__componentOriginal16da97daaa7277b58925a6c951f7ea9f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal16da97daaa7277b58925a6c951f7ea9f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.interactive-card','data' => ['title' => 'Filtros Avançados','subtitle' => 'Filtre os processos rapidamente','icon' => 'filter','color' => 'info','expandable' => true,'defaultExpanded' => request()->hasAny(['subtipo', 'status', 'fase', 'bairro', 'search']),'id' => 'filtros']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('interactive-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Filtros Avançados','subtitle' => 'Filtre os processos rapidamente','icon' => 'filter','color' => 'info','expandable' => true,'default-expanded' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->hasAny(['subtipo', 'status', 'fase', 'bairro', 'search'])),'id' => 'filtros']); ?>
        
        <form method="GET" action="<?php echo e(route('processos.index')); ?>" class="row g-3">
            <div class="col-md-2">
                <label class="form-label">Subtipo</label>
                <select name="subtipo" class="form-select">
                    <option value="">Todos os tipos</option>
                    <?php $__currentLoopData = $subtipos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php echo e(request('subtipo') == $value ? 'selected' : ''); ?>>
                            <?php echo e($label); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Todos os status</option>
                    <?php $__currentLoopData = $status; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php echo e(request('status') == $value ? 'selected' : ''); ?>>
                            <?php echo e($label); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Fase</label>
                <select name="fase" class="form-select">
                    <option value="">Todas as fases</option>
                    <?php $__currentLoopData = $fases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php echo e(request('fase') == $value ? 'selected' : ''); ?>>
                            <?php echo e($label); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Bairro</label>
                <select name="bairro" class="form-select">
                    <option value="">Todos os bairros</option>
                    <?php $__currentLoopData = $bairros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php echo e(request('bairro') == $value ? 'selected' : ''); ?>>
                            <?php echo e($label); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Buscar</label>
                <input type="text" name="search" class="form-control" placeholder="Título, descrição..." value="<?php echo e(request('search')); ?>">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Filtrar
                </button>
                <a href="<?php echo e(route('processos.index')); ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> Limpar
                </a>
            </div>
        </form>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal16da97daaa7277b58925a6c951f7ea9f)): ?>
<?php $attributes = $__attributesOriginal16da97daaa7277b58925a6c951f7ea9f; ?>
<?php unset($__attributesOriginal16da97daaa7277b58925a6c951f7ea9f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal16da97daaa7277b58925a6c951f7ea9f)): ?>
<?php $component = $__componentOriginal16da97daaa7277b58925a6c951f7ea9f; ?>
<?php unset($__componentOriginal16da97daaa7277b58925a6c951f7ea9f); ?>
<?php endif; ?>

    <!-- Lista de Processos -->
    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $processos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $processo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-6 col-lg-4 mb-4 fade-in">
                <div class="card h-100 card-status-<?php echo e($processo->status); ?>">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="<?php echo e($processo->getSubtipoIcon()); ?> fa-2x text-<?php echo e($processo->getSubtipoColor()); ?>"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold"><?php echo e($processo->getSubtipoLabel()); ?></h6>
                                <small class="text-muted"><?php echo e($processo->bairro ?: 'N/A'); ?></small>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge badge-status-<?php echo e($processo->status); ?> mb-1">
                                <i class="<?php echo e($processo->getStatusIcon()); ?>"></i>
                                <?php echo e($processo->getStatusLabel()); ?>

                            </span>
                            <br>
                            <span class="badge bg-<?php echo e($processo->getFaseColor()); ?>">
                                <i class="<?php echo e($processo->getFaseIcon()); ?>"></i>
                                <?php echo e($processo->getFaseLabel()); ?>

                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3"><?php echo e($processo->titulo); ?></h5>
                        <p class="card-text text-muted mb-3"><?php echo e(Str::limit($processo->descricao, 120)); ?></p>
                        
                        <!-- Informações do Responsável -->
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar-sm me-2">
                                <i class="fas fa-user-circle fa-2x text-muted"></i>
                            </div>
                            <div>
                                <small class="text-muted">Responsável</small>
                                <div class="fw-semibold"><?php echo e($processo->responsavel ?: 'Não definido'); ?></div>
                            </div>
                        </div>

                        <!-- Progresso da Fase -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted">Progresso da Fase</small>
                                <small class="fw-bold"><?php echo e($processo->getProgressoPercentual()); ?>%</small>
                            </div>
                            <div class="progress" style="height: 8px; border-radius: 4px;">
                                <div class="progress-bar bg-<?php echo e($processo->getFaseColor()); ?>" 
                                     style="width: <?php echo e($processo->getProgressoPercentual()); ?>%"></div>
                            </div>
                        </div>

                        <!-- Tags -->
                        <?php if($processo->tags && count($processo->tags) > 0): ?>
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">Tags</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php $__currentLoopData = array_slice($processo->tags, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="badge bg-light text-dark"><?php echo e($tag); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(count($processo->tags) > 3): ?>
                                        <span class="badge bg-light text-dark">+<?php echo e(count($processo->tags) - 3); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if($processo->tags): ?>
                            <div class="mb-2">
                                <?php $__currentLoopData = array_slice($processo->tags, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="badge bg-light text-dark me-1"><?php echo e($tag); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php if(count($processo->tags) > 3): ?>
                                    <span class="badge bg-light text-dark">+<?php echo e(count($processo->tags) - 3); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Informações e Indicadores -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <small class="text-muted me-3">
                                    <i class="fas fa-calendar-alt"></i> <?php echo e($processo->formatted_created_at); ?>

                                </small>
                                <?php if($processo->isUrgente()): ?>
                                    <span class="badge bg-danger">
                                        <i class="fas fa-exclamation-triangle"></i> Urgente
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex gap-1">
                                <?php if($processo->anexos_count > 0): ?>
                                    <span class="badge bg-info" title="<?php echo e($processo->anexos_count); ?> anexos">
                                        <i class="fas fa-paperclip"></i> <?php echo e($processo->anexos_count); ?>

                                    </span>
                                <?php endif; ?>
                                <?php if($processo->comentarios_count > 0): ?>
                                    <span class="badge bg-secondary" title="<?php echo e($processo->comentarios_count); ?> comentários">
                                        <i class="fas fa-comments"></i> <?php echo e($processo->comentarios_count); ?>

                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Ações Rápidas -->
                        <div class="d-flex gap-2">
                            <a href="<?php echo e(route('processos.show', $processo)); ?>" class="btn btn-primary btn-sm flex-fill">
                                <i class="fas fa-eye"></i> Ver Detalhes
                            </a>
                            <a href="<?php echo e(route('processos.edit', $processo)); ?>" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if($processo->podeAvancarFase()): ?>
                                <button type="button" class="btn btn-success btn-sm" onclick="avancarFase(<?php echo e($processo->id); ?>)" title="Avançar Fase">
                                    <i class="fas fa-forward"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h5>Nenhum processo encontrado</h5>
                        <p class="text-muted">Crie seu primeiro processo para começar a gerenciar suas ações.</p>
                        <a href="<?php echo e(route('processos.create')); ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Criar Primeiro Processo
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Paginação -->
    <?php if($processos->hasPages()): ?>
        <div class="d-flex justify-content-center mt-4">
            <?php echo e($processos->links()); ?>

        </div>
    <?php endif; ?>
</div>

<!-- Modal para Avançar Fase com Preview -->
<div class="modal fade" id="avancarFaseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Preview do Processo -->
            <div class="modal-preview" id="processoPreview">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h4 class="mb-2" id="processoTitulo">Título do Processo</h4>
                        <div class="d-flex align-items-center gap-3">
                            <span class="status-badge" id="processoStatus">Status</span>
                            <small class="text-white-50">
                                <i class="fas fa-user"></i> <span id="processoResponsavel">Responsável</span>
                            </small>
                            <small class="text-white-50">
                                <i class="fas fa-calendar"></i> <span id="processoData">Data</span>
                            </small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="mb-2">
                            <small class="text-white-50">Fase Atual</small>
                            <div class="fw-bold" id="processoFaseAtual">Fase Atual</div>
                        </div>
                        <div>
                            <small class="text-white-50">Próxima Fase</small>
                            <div class="fw-bold" id="processoProximaFase">Próxima Fase</div>
                        </div>
                    </div>
                </div>
                
                <!-- Últimos Comentários -->
                <div class="mt-3" id="ultimosComentarios">
                    <small class="text-white-50 d-block mb-1">Últimos Comentários</small>
                    <div class="bg-white bg-opacity-10 p-2 rounded" id="comentariosPreview">
                        <!-- Comentários serão carregados aqui -->
                    </div>
                </div>
            </div>
            
            <!-- Formulário -->
            <form id="avancarFaseForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="comentario" class="form-label fw-bold">
                                    <i class="fas fa-comment"></i> Comentário sobre a mudança de fase
                                </label>
                                <textarea name="comentario" id="comentario" class="form-control" rows="4" 
                                          placeholder="Descreva o que foi realizado nesta fase, próximos passos, observações importantes..."></textarea>
                                <div class="form-text">
                                    <i class="fas fa-info-circle"></i> Este comentário será registrado no histórico do processo
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informações</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-2">
                                        <small class="text-muted">Duração da Fase</small>
                                        <div class="fw-bold" id="duracaoFase">--</div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">Progresso Geral</small>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar" id="progressoGeral" style="width: 0%"></div>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">Anexos</small>
                                        <div class="fw-bold" id="totalAnexos">0</div>
                                    </div>
                                    <div>
                                        <small class="text-muted">Comentários</small>
                                        <div class="fw-bold" id="totalComentarios">0</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-forward"></i> Avançar Fase
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
let processoIdAtual = null;
let processoData = null;

function avancarFase(processoId) {
    processoIdAtual = processoId;
    
    // Carregar dados do processo
    fetch(`/processos/${processoId}/json`)
        .then(response => response.json())
        .then(data => {
            processoData = data;
            preencherModalPreview(data);
            $('#avancarFaseModal').modal('show');
        })
        .catch(error => {
            console.error('Erro ao carregar dados do processo:', error);
            $('#avancarFaseModal').modal('show');
        });
}

function preencherModalPreview(data) {
    // Título e informações básicas
    document.getElementById('processoTitulo').textContent = data.titulo;
    document.getElementById('processoStatus').textContent = data.status_label;
    document.getElementById('processoResponsavel').textContent = data.responsavel || 'Não definido';
    document.getElementById('processoData').textContent = data.formatted_created_at;
    
    // Fases
    document.getElementById('processoFaseAtual').textContent = data.fase_label;
    document.getElementById('processoProximaFase').textContent = data.proxima_fase_label || 'Finalizado';
    
    // Comentários
    const comentariosPreview = document.getElementById('comentariosPreview');
    if (data.comentarios && data.comentarios.length > 0) {
        const ultimosComentarios = data.comentarios.slice(-3);
        comentariosPreview.innerHTML = ultimosComentarios.map(comentario => 
            `<div class="mb-1"><small>${comentario}</small></div>`
        ).join('');
    } else {
        comentariosPreview.innerHTML = '<small class="text-white-50">Nenhum comentário registrado</small>';
    }
    
    // Informações do card lateral
    document.getElementById('duracaoFase').textContent = data.duracao_dias + ' dias';
    document.getElementById('progressoGeral').style.width = data.progresso_percentual + '%';
    document.getElementById('totalAnexos').textContent = data.anexos_count || 0;
    document.getElementById('totalComentarios').textContent = data.comentarios_count || 0;
}

document.getElementById('avancarFaseForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const comentario = formData.get('comentario');
    
    // Mostrar loading
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Avançando...';
    submitBtn.disabled = true;
    
    fetch(`/processos/${processoIdAtual}/avancar-fase`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            comentario: comentario
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Fechar modal
            $('#avancarFaseModal').modal('hide');
            
            // Mostrar feedback
            showFeedback('Fase avançada com sucesso!', 'success');
            
            // Recarregar página após um breve delay
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showFeedback(data.message || 'Erro ao avançar fase', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showFeedback('Erro ao avançar fase', 'danger');
    })
    .finally(() => {
        // Restaurar botão
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Animações suaves para os cards
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.fade-in');
    cards.forEach((card, index) => {
        card.style.animationDelay = (index * 0.1) + 's';
    });
});
</script>
<?php $__env->stopPush(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/processos/index.blade.php ENDPATH**/ ?>