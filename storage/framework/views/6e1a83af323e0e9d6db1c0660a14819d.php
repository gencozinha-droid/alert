

<?php $__env->startSection('title', 'Engajamentos - ALERT'); ?>
<?php $__env->startSection('page-title', 'Engajamentos'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-handshake me-2"></i>
                    Gestão de Engajamentos
                </h5>
                <div>
                    <a href="<?php echo e(route('engajamentos.relatorio')); ?>" class="btn btn-info btn-sm me-2">
                        <i class="fas fa-chart-bar me-1"></i>Relatório
                    </a>
                    <a href="<?php echo e(route('engajamentos.create')); ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Novo Engajamento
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
                            <option value="ativo">Ativo</option>
                            <option value="inativo">Inativo</option>
                            <option value="pendente">Pendente</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filtro_tipo" class="form-label">Tipo</label>
                        <select class="form-select" id="filtro_tipo">
                            <option value="">Todos</option>
                            <option value="voluntario">Voluntário</option>
                            <option value="apoio">Apoio</option>
                            <option value="participacao">Participação</option>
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
                        <input type="text" class="form-control" id="busca" placeholder="Nome, descrição...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Apoiador</th>
                                <th>Tipo</th>
                                <th>Conteúdo</th>
                                <th>Data</th>
                                <th>Sentimento</th>
                                <th>Rede Social</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $engajamentos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $engajamento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-3">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px;">
                                                    <?php echo e(strtoupper(substr($engajamento->apoiador->nome, 0, 1))); ?>

                                                </div>
                                            </div>
                                            <div>
                                                <strong><?php echo e($engajamento->apoiador->nome); ?></strong>
                                                <br><small class="text-muted"><?php echo e($engajamento->apoiador->cidade ?: 'Cidade não informada'); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php switch($engajamento->tipo_interacao):
                                            case ('voluntario'): ?>
                                                <span class="badge bg-success">Voluntário</span>
                                                <?php break; ?>
                                            <?php case ('apoio'): ?>
                                                <span class="badge bg-info">Apoio</span>
                                                <?php break; ?>
                                            <?php case ('participacao'): ?>
                                                <span class="badge bg-warning">Participação</span>
                                                <?php break; ?>
                                            <?php default: ?>
                                                <span class="badge bg-secondary"><?php echo e(ucfirst($engajamento->tipo_interacao)); ?></span>
                                        <?php endswitch; ?>
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" title="<?php echo e($engajamento->conteudo); ?>">
                                            <?php echo e($engajamento->conteudo ?: 'Sem conteúdo'); ?>

                                        </div>
                                    </td>
                                    <td>
                                        <small><?php echo e($engajamento->data_interacao->format('d/m/Y')); ?></small>
                                        <br><small class="text-muted"><?php echo e($engajamento->data_interacao->format('H:i')); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo e($engajamento->sentimento == 'Positivo' ? 'success' : ($engajamento->sentimento == 'Negativo' ? 'danger' : 'secondary')); ?>">
                                            <?php echo e($engajamento->sentimento); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?php echo e($engajamento->rede_social); ?></span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?php echo e(route('engajamentos.show', $engajamento)); ?>" class="btn btn-sm btn-outline-primary" title="Visualizar">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo e(route('engajamentos.edit', $engajamento)); ?>" class="btn btn-sm btn-outline-warning" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" action="<?php echo e(route('engajamentos.destroy', $engajamento)); ?>" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir este engajamento?')">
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
                                            <i class="fas fa-handshake fa-3x mb-3"></i>
                                            <h5>Nenhum engajamento registrado</h5>
                                            <p>Clique no botão "Novo Engajamento" para começar a registrar.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($engajamentos->hasPages()): ?>
                    <div class="d-flex justify-content-center mt-4">
                        <?php echo e($engajamentos->links()); ?>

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
                        <h4 class="mb-0"><?php echo e($totalEngajamentos); ?></h4>
                        <small>Total de Engajamentos</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-handshake fa-2x"></i>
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
                        <h4 class="mb-0"><?php echo e($engajamentosPositivos); ?></h4>
                        <small>Engajamentos Positivos</small>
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
                        <h4 class="mb-0"><?php echo e($mediaTempoResposta); ?></h4>
                        <small>Tempo Médio de Resposta (min)</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-star fa-2x"></i>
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
                        <h4 class="mb-0"><?php echo e($engajamentosMes); ?></h4>
                        <small>Este Mês</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar fa-2x"></i>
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
    const filtros = ['filtro_status', 'filtro_tipo', 'filtro_data', 'busca'];
    
    filtros.forEach(filtro => {
        document.getElementById(filtro).addEventListener('change', aplicarFiltros);
        if (filtro === 'busca') {
            document.getElementById(filtro).addEventListener('input', aplicarFiltros);
        }
    });

    function aplicarFiltros() {
        const status = document.getElementById('filtro_status').value;
        const tipo = document.getElementById('filtro_tipo').value;
        const data = document.getElementById('filtro_data').value;
        const busca = document.getElementById('busca').value;

        // Aqui você implementaria a lógica de filtro
        // Por enquanto, apenas simula
        console.log('Aplicando filtros:', { status, tipo, data, busca });
    }
});
</script>
<?php $__env->stopPush(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/engajamentos/index.blade.php ENDPATH**/ ?>