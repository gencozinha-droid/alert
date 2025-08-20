

<?php $__env->startSection('title', 'Análise de Dados'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area"></i>
                        Análise de Dados
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary">
                                    <i class="fas fa-users"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total de Apoiadores</span>
                                    <span class="info-box-number"><?php echo e($estatisticas['total_apoiadores']); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning">
                                    <i class="fas fa-exclamation-circle"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Reclamações Pendentes</span>
                                    <span class="info-box-number"><?php echo e($estatisticas['reclamacoes_pendentes']); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-danger">
                                    <i class="fas fa-tasks"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Tarefas Urgentes</span>
                                    <span class="info-box-number"><?php echo e($estatisticas['tarefas_urgentes']); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success">
                                    <i class="fas fa-hammer"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Obras em Andamento</span>
                                    <span class="info-box-number"><?php echo e($estatisticas['obras_em_andamento']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Apoiadores por Bairro</h5>
                                </div>
                                <div class="card-body">
                                    <div class="chart-responsive">
                                        <canvas id="apoiadoresChart" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Reclamações por Status</h5>
                                </div>
                                <div class="card-body">
                                    <div class="chart-responsive">
                                        <canvas id="reclamacoesChart" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle"></i> Funcionalidade em Desenvolvimento</h5>
                                <p>Esta página de análise de dados está sendo desenvolvida. Em breve você poderá:</p>
                                <ul>
                                    <li>Visualizar gráficos interativos</li>
                                    <li>Filtrar dados por período</li>
                                    <li>Exportar relatórios</li>
                                    <li>Comparar dados entre períodos</li>
                                </ul>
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
    // Gráfico de Apoiadores por Bairro
    const apoiadoresCtx = document.getElementById('apoiadoresChart').getContext('2d');
    new Chart(apoiadoresCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_keys($apoiadoresPorBairro)); ?>,
            datasets: [{
                label: 'Apoiadores',
                data: <?php echo json_encode(array_values($apoiadoresPorBairro)); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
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

    // Gráfico de Reclamações por Status
    const reclamacoesCtx = document.getElementById('reclamacoesChart').getContext('2d');
    new Chart(reclamacoesCtx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode(array_keys($reclamacoesPorStatus)); ?>,
            datasets: [{
                data: <?php echo json_encode(array_values($reclamacoesPorStatus)); ?>,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 205, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 205, 86, 1)',
                    'rgba(75, 192, 192, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/dashboard/analise.blade.php ENDPATH**/ ?>