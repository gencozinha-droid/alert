

<?php $__env->startSection('title', 'Reclamações - ALERT'); ?>
<?php $__env->startSection('page-title', 'Reclamações'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Gestão de Reclamações
                </h5>
                <div>
                    <a href="<?php echo e(route('reclamacoes.relatorio')); ?>" class="btn btn-info btn-sm me-2">
                        <i class="fas fa-chart-bar me-1"></i>Relatório
                    </a>
                    <a href="<?php echo e(route('reclamacoes.create')); ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Nova Reclamação
                    </a>
                </div>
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

                <!-- Filtros -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <label for="filtro_status" class="form-label">Status</label>
                        <select class="form-select" id="filtro_status">
                            <option value="">Todos</option>
                            <option value="pendente">Pendente</option>
                            <option value="em_andamento">Em Andamento</option>
                            <option value="resolvido">Resolvido</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filtro_prioridade" class="form-label">Prioridade</label>
                        <select class="form-select" id="filtro_prioridade">
                            <option value="">Todas</option>
                            <option value="baixa">Baixa</option>
                            <option value="media">Média</option>
                            <option value="alta">Alta</option>
                            <option value="urgente">Urgente</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filtro_data" class="form-label">Período</label>
                        <select class="form-select" id="filtro_data">
                            <option value="">Todos</option>
                            <option value="hoje">Hoje</option>
                            <option value="semana">Esta Semana</option>
                            <option value="mes">Este Mês</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="busca" class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="busca" placeholder="Título, descrição...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Apoiador</th>
                                <th>Status</th>
                                <th>Prioridade</th>
                                <th>Data</th>
                                <th>Pontuação</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $reclamacoes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reclamacao): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary">#<?php echo e($reclamacao->id); ?></span>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?php echo e($reclamacao->titulo); ?></div>
                                        <small class="text-muted"><?php echo e(Str::limit($reclamacao->descricao, 50)); ?></small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 30px; height: 30px; font-size: 0.8rem;">
                                                    <?php echo e(strtoupper(substr($reclamacao->apoiador->nome, 0, 1))); ?>

                                                </div>
                                            </div>
                                            <div>
                                                <strong><?php echo e($reclamacao->apoiador->nome); ?></strong>
                                                <br><small class="text-muted"><?php echo e($reclamacao->apoiador->cidade ?: 'Cidade não informada'); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php switch($reclamacao->status):
                                            case ('pendente'): ?>
                                                <span class="badge bg-warning">Pendente</span>
                                                <?php break; ?>
                                            <?php case ('em_andamento'): ?>
                                                <span class="badge bg-info">Em Andamento</span>
                                                <?php break; ?>
                                            <?php case ('resolvido'): ?>
                                                <span class="badge bg-success">Resolvido</span>
                                                <?php break; ?>
                                            <?php case ('cancelado'): ?>
                                                <span class="badge bg-secondary">Cancelado</span>
                                                <?php break; ?>
                                            <?php default: ?>
                                                <span class="badge bg-secondary"><?php echo e(ucfirst($reclamacao->status)); ?></span>
                                        <?php endswitch; ?>
                                    </td>
                                    <td>
                                        <?php switch($reclamacao->prioridade):
                                            case ('baixa'): ?>
                                                <span class="badge bg-success">Baixa</span>
                                                <?php break; ?>
                                            <?php case ('media'): ?>
                                                <span class="badge bg-warning">Média</span>
                                                <?php break; ?>
                                            <?php case ('alta'): ?>
                                                <span class="badge bg-danger">Alta</span>
                                                <?php break; ?>
                                            <?php case ('urgente'): ?>
                                                <span class="badge bg-dark">Urgente</span>
                                                <?php break; ?>
                                            <?php default: ?>
                                                <span class="badge bg-secondary"><?php echo e(ucfirst($reclamacao->prioridade)); ?></span>
                                        <?php endswitch; ?>
                                    </td>
                                    <td>
                                        <small><?php echo e($reclamacao->created_at->format('d/m/Y')); ?></small>
                                        <br><small class="text-muted"><?php echo e($reclamacao->created_at->format('H:i')); ?></small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress me-2" style="width: 60px; height: 6px;">
                                                <div class="progress-bar bg-success" style="width: <?php echo e($reclamacao->pontuacao); ?>%"></div>
                                            </div>
                                            <small><?php echo e($reclamacao->pontuacao); ?>/100</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?php echo e(route('reclamacoes.show', $reclamacao)); ?>" class="btn btn-sm btn-outline-primary" title="Visualizar">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo e(route('reclamacoes.edit', $reclamacao)); ?>" class="btn btn-sm btn-outline-warning" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" action="<?php echo e(route('reclamacoes.destroy', $reclamacao)); ?>" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir esta reclamação?')">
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
                                    <td colspan="8" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                                            <h5>Nenhuma reclamação registrada</h5>
                                            <p>Clique no botão "Nova Reclamação" para começar a registrar.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($reclamacoes->hasPages()): ?>
                    <div class="d-flex justify-content-center mt-4">
                        <?php echo e($reclamacoes->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Estatísticas Rápidas -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?php echo e($totalReclamacoes); ?></h4>
                        <small>Total de Reclamações</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?php echo e($reclamacoesPendentes); ?></h4>
                        <small>Pendentes</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?php echo e($reclamacoesResolvidas); ?></h4>
                        <small>Resolvidas</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?php echo e($mediaPontuacao); ?></h4>
                        <small>Pontuação Média</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-star fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filtros
    const filtros = ['filtro_status', 'filtro_prioridade', 'filtro_data', 'busca'];
    
    filtros.forEach(filtro => {
        document.getElementById(filtro).addEventListener('change', aplicarFiltros);
        if (filtro === 'busca') {
            document.getElementById(filtro).addEventListener('input', aplicarFiltros);
        }
    });

    function aplicarFiltros() {
        const status = document.getElementById('filtro_status').value;
        const prioridade = document.getElementById('filtro_prioridade').value;
        const data = document.getElementById('filtro_data').value;
        const busca = document.getElementById('busca').value;

        // Aqui você implementaria a lógica de filtro
        // Por enquanto, apenas simula
        console.log('Aplicando filtros:', { status, prioridade, data, busca });
    }
});
</script>
<?php $__env->stopPush(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/reclamacoes/index.blade.php ENDPATH**/ ?>