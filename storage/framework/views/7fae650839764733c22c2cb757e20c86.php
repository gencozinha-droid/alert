

<?php $__env->startSection('title', 'Relatórios'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-chart-bar text-primary"></i>
                    Relatórios e Estatísticas
                </h1>
                <div>
                    <a href="<?php echo e(route('relatorios.dashboard')); ?>" class="btn btn-info">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </div>
            </div>

            <!-- Estatísticas Gerais -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title"><?php echo e($estatisticas['total_apoiadores']); ?></h4>
                                    <p class="card-text">Total de Apoiadores</p>
                                </div>
                                <div>
                                    <i class="fas fa-users fa-2x"></i>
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
                                    <h4 class="card-title"><?php echo e($estatisticas['apoiadores_ativos']); ?></h4>
                                    <p class="card-text">Apoiadores Ativos</p>
                                </div>
                                <div>
                                    <i class="fas fa-user-check fa-2x"></i>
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
                                    <h4 class="card-title"><?php echo e($estatisticas['total_reclamacoes']); ?></h4>
                                    <p class="card-text">Total de Reclamações</p>
                                </div>
                                <div>
                                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-tasks fa-3x mb-3"></i>
                            <h4 class="card-title"><?php echo e($estatisticas['total_tarefas']); ?></h4>
                            <p class="card-text">Total de Tarefas</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cards de Relatórios -->
            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">Relatório de Apoiadores</h5>
                            <p class="card-text">Análise detalhada da base de apoiadores, incluindo cadastros, documentos e histórico de interações.</p>
                            <div class="d-grid gap-2">
                                <a href="<?php echo e(route('relatorios.apoiadores')); ?>" class="btn btn-primary">
                                    <i class="fas fa-eye"></i> Visualizar
                                </a>
                                <a href="<?php echo e(route('relatorios.exportar-pdf', 'apoiadores')); ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-file-pdf"></i> Exportar PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                            <h5 class="card-title">Relatório de Reclamações</h5>
                            <p class="card-text">Status das reclamações, tempo de resolução, pontuação e análise de eficiência no atendimento.</p>
                            <div class="d-grid gap-2">
                                <a href="<?php echo e(route('relatorios.reclamacoes')); ?>" class="btn btn-warning">
                                    <i class="fas fa-eye"></i> Visualizar
                                </a>
                                <a href="<?php echo e(route('relatorios.exportar-pdf', 'reclamacoes')); ?>" class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-file-pdf"></i> Exportar PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Relatório de Tarefas</h5>
                            <p class="card-text">Controle de prioridades, prazos, responsáveis e status das tarefas em andamento.</p>
                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('kanban.relatorio')); ?>" class="btn btn-info">
                                    <i class="fas fa-chart-bar"></i> Ver Relatório
                                </a>
                                <a href="<?php echo e(route('relatorios.exportar-pdf', 'tarefas')); ?>" class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-download"></i> PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-share-alt fa-3x text-success mb-3"></i>
                            <h5 class="card-title">Relatório de Engajamento</h5>
                            <p class="card-text">Análise de interações nas redes sociais, tempo de resposta e sentimento dos apoiadores.</p>
                            <div class="d-grid gap-2">
                                <a href="<?php echo e(route('relatorios.engajamento')); ?>" class="btn btn-success">
                                    <i class="fas fa-eye"></i> Visualizar
                                </a>
                                <a href="<?php echo e(route('relatorios.exportar-pdf', 'engajamento')); ?>" class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-file-pdf"></i> Exportar PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficos Rápidos -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-pie"></i> Status das Reclamações
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="reclamacoesChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-bar"></i> Prioridades das Tarefas
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="tarefasChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gráfico de Reclamações
    const reclamacoesCtx = document.getElementById('reclamacoesChart').getContext('2d');
    new Chart(reclamacoesCtx, {
        type: 'doughnut',
        data: {
            labels: ['Abertas', 'Em Andamento', 'Feitas', 'Impossível', 'Canceladas'],
            datasets: [{
                data: [
                    <?php echo e($estatisticas['reclamacoes_pendentes'] ?? 0); ?>,
                    <?php echo e($estatisticas['reclamacoes_em_andamento'] ?? 0); ?>,
                    <?php echo e($estatisticas['reclamacoes_resolvidas'] ?? 0); ?>,
                    <?php echo e($estatisticas['reclamacoes_impossivel'] ?? 0); ?>,
                    <?php echo e($estatisticas['reclamacoes_canceladas'] ?? 0); ?>

                ],
                backgroundColor: [
                    '#ffc107',
                    '#17a2b8',
                    '#28a745',
                    '#6c757d',
                    '#dc3545'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Gráfico de Demandas
    const demandasCtx = document.getElementById('tarefasChart').getContext('2d');
    new Chart(demandasCtx, {
        type: 'bar',
        data: {
            labels: ['Baixa', 'Média', 'Alta', 'Urgente'],
            datasets: [{
                label: 'Quantidade',
                data: [0, 0, 0, <?php echo e($estatisticas['tarefas_urgentes'] ?? 0); ?>],
                backgroundColor: [
                    '#28a745',
                    '#17a2b8',
                    '#ffc107',
                    '#dc3545'
                ]
            }]
        },
        options: {
            responsive: true,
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/relatorios/index.blade.php ENDPATH**/ ?>