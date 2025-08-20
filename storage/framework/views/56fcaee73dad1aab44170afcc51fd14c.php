<?php $__env->startSection('title', 'Grupos de Ações'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-users-cog"></i>
                            Grupos de Ações
                        </h3>
                        <a href="<?php echo e(route('grupo-acoes.create')); ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Nova Ação
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <!-- Filtros -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-filter"></i>
                                        Filtros
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form method="GET" action="<?php echo e(route('grupo-acoes.index')); ?>" class="row g-3">
                                        <div class="col-md-3">
                                            <label for="categoria" class="form-label">Categoria</label>
                                            <select name="categoria" id="categoria" class="form-control">
                                                <option value="">Todas as categorias</option>
                                                <option value="saude" <?php echo e(request('categoria') == 'saude' ? 'selected' : ''); ?>>Saúde</option>
                                                <option value="educacao" <?php echo e(request('categoria') == 'educacao' ? 'selected' : ''); ?>>Educação</option>
                                                <option value="somar" <?php echo e(request('categoria') == 'somar' ? 'selected' : ''); ?>>SOMAR</option>
                                                <option value="sanemar" <?php echo e(request('categoria') == 'sanemar' ? 'selected' : ''); ?>>SANEMAR</option>
                                                <option value="bem_estar_animal" <?php echo e(request('categoria') == 'bem_estar_animal' ? 'selected' : ''); ?>>Bem-Estar Animal</option>
                                                <option value="assistencia_social" <?php echo e(request('categoria') == 'assistencia_social' ? 'selected' : ''); ?>>Assistência Social</option>
                                                <option value="emprego" <?php echo e(request('categoria') == 'emprego' ? 'selected' : ''); ?>>Emprego</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="status" class="form-label">Status</label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="">Todos os status</option>
                                                <option value="pendente" <?php echo e(request('status') == 'pendente' ? 'selected' : ''); ?>>Pendente</option>
                                                <option value="em_andamento" <?php echo e(request('status') == 'em_andamento' ? 'selected' : ''); ?>>Em Andamento</option>
                                                <option value="concluido" <?php echo e(request('status') == 'concluido' ? 'selected' : ''); ?>>Concluído</option>
                                                <option value="cancelado" <?php echo e(request('status') == 'cancelado' ? 'selected' : ''); ?>>Cancelado</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="data_inicio" class="form-label">Data Início</label>
                                            <input type="date" name="data_inicio" id="data_inicio" class="form-control" value="<?php echo e(request('data_inicio')); ?>">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="data_fim" class="form-label">Data Fim</label>
                                            <input type="date" name="data_fim" id="data_fim" class="form-control" value="<?php echo e(request('data_fim')); ?>">
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search"></i> Filtrar
                                            </button>
                                            <a href="<?php echo e(route('grupo-acoes.index')); ?>" class="btn btn-secondary">
                                                <i class="fas fa-times"></i> Limpar
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Estatísticas Rápidas -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary">
                                    <i class="fas fa-heartbeat"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Saúde</span>
                                    <span class="info-box-number"><?php echo e($estatisticas['saude'] ?? 0); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success">
                                    <i class="fas fa-graduation-cap"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Educação</span>
                                    <span class="info-box-number"><?php echo e($estatisticas['educacao'] ?? 0); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning">
                                    <i class="fas fa-hands-helping"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Assistência Social</span>
                                    <span class="info-box-number"><?php echo e($estatisticas['assistencia_social'] ?? 0); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-info">
                                    <i class="fas fa-briefcase"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Emprego</span>
                                    <span class="info-box-number"><?php echo e($estatisticas['emprego'] ?? 0); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lista de Ações -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Categoria</th>
                                    <th>Subcategoria</th>
                                    <th>Status</th>
                                    <th>Data Solicitação</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $grupoAcoes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $acao): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo e($acao->nome); ?></strong>
                                            <?php if($acao->descricao): ?>
                                                <br><small class="text-muted"><?php echo e(Str::limit($acao->descricao, 50)); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?php echo e($acao->categoria == 'saude' ? 'danger' : ($acao->categoria == 'educacao' ? 'success' : ($acao->categoria == 'assistencia_social' ? 'warning' : 'info'))); ?>">
                                                <?php echo e($acao->categoria_label); ?>

                                            </span>
                                        </td>
                                        <td>
                                            <?php if($acao->subcategoria): ?>
                                                <span class="badge badge-secondary"><?php echo e($acao->subcategoria_label); ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($acao->status == 'pendente'): ?>
                                                <span class="badge badge-warning">Pendente</span>
                                            <?php elseif($acao->status == 'em_andamento'): ?>
                                                <span class="badge badge-info">Em Andamento</span>
                                            <?php elseif($acao->status == 'concluido'): ?>
                                                <span class="badge badge-success">Concluído</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary"><?php echo e(ucfirst($acao->status)); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo e($acao->data_solicitacao ? $acao->data_solicitacao->format('d/m/Y') : '-'); ?>

                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <?php if($acao && $acao->id): ?>
                                                    <a href="<?php echo e(route('grupo-acoes.show', $acao)); ?>" 
                                                       class="btn btn-sm btn-info" title="Ver">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="<?php echo e(route('grupo-acoes.edit', $acao)); ?>" 
                                                       class="btn btn-sm btn-warning" title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="<?php echo e(route('grupo-acoes.destroy', $acao)); ?>" 
                                                          method="POST" style="display: inline;">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                                onclick="return confirm('Tem certeza que deseja excluir esta ação?')"
                                                                title="Excluir">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-muted">Ação inválida</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle"></i>
                                                Nenhuma ação encontrada.
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if(method_exists($grupoAcoes, 'hasPages') && $grupoAcoes->hasPages()): ?>
                        <div class="d-flex justify-content-center">
                            <?php echo e($grupoAcoes->links()); ?>

                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.info-box {
    display: flex;
    min-height: 80px;
    background: #fff;
    width: 100%;
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    border-radius: 0.25rem;
    margin-bottom: 1rem;
}

.info-box-icon {
    border-radius: 0.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.875rem;
    width: 70px;
    text-align: center;
    flex-shrink: 0;
}

.info-box-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    height: 100%;
    color: #6c757d;
    flex: 1;
    padding: 0 10px;
}

.info-box-text {
    display: block;
    font-size: 0.875rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.info-box-number {
    display: block;
    font-weight: 700;
    font-size: 1.25rem;
}
</style>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/grupo-acoes/index.blade.php ENDPATH**/ ?>