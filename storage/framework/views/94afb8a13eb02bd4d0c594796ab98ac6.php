

<?php $__env->startSection('title', 'Análise Territorial'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-map-marked-alt"></i>
                        Análise Territorial
                    </h3>
                </div>
                <div class="card-body">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <!-- Estatísticas Gerais -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary">
                                    <i class="fas fa-users"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total de Apoiadores</span>
                                    <span class="info-box-number"><?php echo e(number_format($estatisticas['total_apoiadores'] ?? 0)); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success">
                                    <i class="fas fa-map"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Bairros Atendidos</span>
                                    <span class="info-box-number"><?php echo e(number_format($estatisticas['total_bairros'] ?? 0)); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning">
                                    <i class="fas fa-chart-line"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Taxa de Engajamento</span>
                                    <span class="info-box-number"><?php echo e(number_format($estatisticas['taxa_engajamento'] ?? 0, 1)); ?>%</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-info">
                                    <i class="fas fa-bullseye"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Metas Alcançadas</span>
                                    <span class="info-box-number"><?php echo e(number_format($estatisticas['metas_alcançadas'] ?? 0)); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filtros -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-filter"></i>
                                        Filtros de Análise
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form method="GET" action="<?php echo e(route('territorio.analise')); ?>" class="row g-3">
                                        <div class="col-md-3">
                                            <label for="bairro" class="form-label">Bairro</label>
                                            <select name="bairro" id="bairro" class="form-control">
                                                <option value="">Todos os bairros</option>
                                                <?php $__currentLoopData = $bairros ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bairro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($bairro->id); ?>" <?php echo e(request('bairro') == $bairro->id ? 'selected' : ''); ?>>
                                                        <?php echo e($bairro->nome); ?>

                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="status" class="form-label">Status</label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="">Todos os status</option>
                                                <option value="ativo" <?php echo e(request('status') == 'ativo' ? 'selected' : ''); ?>>Ativo</option>
                                                <option value="inativo" <?php echo e(request('status') == 'inativo' ? 'selected' : ''); ?>>Inativo</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="periodo" class="form-label">Período</label>
                                            <select name="periodo" id="periodo" class="form-control">
                                                <option value="30" <?php echo e(request('periodo') == '30' ? 'selected' : ''); ?>>Últimos 30 dias</option>
                                                <option value="90" <?php echo e(request('periodo') == '90' ? 'selected' : ''); ?>>Últimos 90 dias</option>
                                                <option value="180" <?php echo e(request('periodo') == '180' ? 'selected' : ''); ?>>Últimos 6 meses</option>
                                                <option value="365" <?php echo e(request('periodo') == '365' ? 'selected' : ''); ?>>Último ano</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">&nbsp;</label>
                                            <div>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-search"></i> Filtrar
                                                </button>
                                                <a href="<?php echo e(route('territorio.analise')); ?>" class="btn btn-secondary">
                                                    <i class="fas fa-times"></i> Limpar
                                                </a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Análise por Bairro -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-chart-pie"></i>
                                        Distribuição por Bairro
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartBairros" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-chart-bar"></i>
                                        Engajamento por Período
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="chartEngajamento" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabela de Dados -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-table"></i>
                                        Dados Territoriais
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Bairro</th>
                                                    <th>Apoiadores</th>
                                                    <th>Taxa de Engajamento</th>
                                                    <th>Última Interação</th>
                                                    <th>Status</th>
                                                    <th>Ações</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__empty_1 = true; $__currentLoopData = $dadosTerritoriais ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dado): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                    <tr>
                                                        <td>
                                                            <strong><?php echo e($dado['bairro']); ?></strong>
                                                        </td>
                                                        <td><?php echo e(number_format($dado['apoiadores'])); ?></td>
                                                        <td>
                                                            <div class="progress">
                                                                <div class="progress-bar bg-success" 
                                                                     style="width: <?php echo e($dado['taxa_engajamento']); ?>%">
                                                                    <?php echo e(number_format($dado['taxa_engajamento'], 1)); ?>%
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td><?php echo e($dado['ultima_interacao'] ?? 'N/A'); ?></td>
                                                        <td>
                                                            <?php if($dado['status'] == 'ativo'): ?>
                                                                <span class="badge badge-success">Ativo</span>
                                                            <?php else: ?>
                                                                <span class="badge badge-secondary">Inativo</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <a href="#" class="btn btn-sm btn-info" title="Ver Detalhes">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="#" class="btn btn-sm btn-warning" title="Editar">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <tr>
                                                        <td colspan="6" class="text-center">
                                                            <div class="alert alert-info">
                                                                <i class="fas fa-info-circle"></i>
                                                                Nenhum dado territorial encontrado.
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dados para os gráficos (mock data - substituir por dados reais)
    const dadosBairros = {
        labels: ['Centro', 'Jardim América', 'Vila Nova', 'Bairro Industrial', 'Outros'],
        datasets: [{
            label: 'Apoiadores por Bairro',
            data: [120, 85, 65, 45, 30],
            backgroundColor: [
                '#007bff',
                '#28a745',
                '#ffc107',
                '#dc3545',
                '#6c757d'
            ]
        }]
    };

    const dadosEngajamento = {
        labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
        datasets: [{
            label: 'Interações',
            data: [65, 78, 90, 81, 56, 55],
            borderColor: '#007bff',
            backgroundColor: 'rgba(0, 123, 255, 0.1)',
            tension: 0.1
        }]
    };

    // Gráfico de Pizza - Distribuição por Bairro
    const ctxBairros = document.getElementById('chartBairros').getContext('2d');
    new Chart(ctxBairros, {
        type: 'pie',
        data: dadosBairros,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Gráfico de Linha - Engajamento por Período
    const ctxEngajamento = document.getElementById('chartEngajamento').getContext('2d');
    new Chart(ctxEngajamento, {
        type: 'line',
        data: dadosEngajamento,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\alert\resources\views/territorio/analise.blade.php ENDPATH**/ ?>