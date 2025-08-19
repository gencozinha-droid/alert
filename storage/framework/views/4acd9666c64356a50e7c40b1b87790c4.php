

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header do Dashboard -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-user-tie text-primary me-2"></i>
                        Dashboard Político - Vereador
                    </h1>
                    <p class="text-muted mb-0">Visão estratégica de engajamento e metas eleitorais</p>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-primary fs-6 me-3">
                        <i class="fas fa-user-tie me-1"></i>
                        <?php echo e(auth()->user()->getRoleLabel()); ?>

                    </span>
                    <small class="text-muted"><?php echo e(now()->format('d/m/Y H:i')); ?></small>
                </div>
            </div>

            <!-- Estatísticas Principais -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-2x mb-2"></i>
                            <h4 class="mb-0"><?php echo e(number_format($estatisticas['total_apoiadores'])); ?></h4>
                            <small>Total Apoiadores</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-comments fa-2x mb-2"></i>
                            <h4 class="mb-0"><?php echo e(number_format($estatisticas['total_engajamentos'])); ?></h4>
                            <small>Engajamentos</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-hard-hat fa-2x mb-2"></i>
                            <h4 class="mb-0"><?php echo e(number_format($estatisticas['total_obras'])); ?></h4>
                            <small>Obras</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-chart-line fa-2x mb-2"></i>
                            <h4 class="mb-0"><?php echo e(number_format($estatisticas['engajamentos_mes'])); ?></h4>
                            <small>Este Mês</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficos e Análises -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-map-marked-alt me-2"></i>
                                Metas por Bairro
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="metasPorBairroChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-line me-2"></i>
                                Engajamento Mensal
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="engajamentoMensalChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status das Obras -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-hard-hat me-2"></i>
                                Status das Obras
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h3 class="text-primary"><?php echo e(number_format($estatisticas['obras_em_andamento'])); ?></h3>
                                        <p class="text-muted">Em Andamento</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h3 class="text-success"><?php echo e(number_format($estatisticas['obras_concluidas'])); ?></h3>
                                        <p class="text-muted">Concluídas</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h3 class="text-info"><?php echo e(number_format($estatisticas['total_obras'])); ?></h3>
                                        <p class="text-muted">Total</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Reclamações
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center">
                                <h3 class="text-danger"><?php echo e(number_format($estatisticas['total_reclamacoes'])); ?></h3>
                                <p class="text-muted">Total</p>
                                <div class="progress mb-2">
                                    <?php
                                        $percentual = $estatisticas['total_reclamacoes'] > 0 
                                            ? ($estatisticas['reclamacoes_resolvidas'] / $estatisticas['total_reclamacoes']) * 100 
                                            : 0;
                                    ?>
                                    <div class="progress-bar bg-success" style="width: <?php echo e($percentual); ?>%"></div>
                                </div>
                                <small class="text-muted"><?php echo e(number_format($estatisticas['reclamacoes_resolvidas'])); ?> resolvidas</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Insights Políticos -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-lightbulb me-2"></i>
                                Insights Políticos
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="fas fa-users me-2"></i>
                                <strong>Engajamento:</strong> <?php echo e(number_format($estatisticas['apoiadores_ativos'])); ?> apoiadores ativos
                            </div>
                            <div class="alert alert-success">
                                <i class="fas fa-chart-line me-2"></i>
                                <strong>Crescimento:</strong> <?php echo e(number_format($estatisticas['engajamentos_mes'])); ?> interações este mês
                            </div>
                            <div class="alert alert-warning">
                                <i class="fas fa-hard-hat me-2"></i>
                                <strong>Obras:</strong> <?php echo e(number_format($estatisticas['obras_em_andamento'])); ?> projetos em andamento
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-trophy me-2"></i>
                                Metas Eleitorais
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <h4 class="text-primary"><?php echo e(number_format($estatisticas['total_apoiadores'])); ?></h4>
                                    <small class="text-muted">Apoiadores</small>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-success"><?php echo e(number_format($estatisticas['total_engajamentos'])); ?></h4>
                                    <small class="text-muted">Interações</small>
                                </div>
                            </div>
                            <hr>
                            <div class="text-center">
                                <h5 class="text-info">Meta: 10.000 Apoiadores</h5>
                                <div class="progress">
                                    <?php
                                        $percentualMeta = ($estatisticas['total_apoiadores'] / 10000) * 100;
                                    ?>
                                    <div class="progress-bar bg-info" style="width: <?php echo e(min(100, $percentualMeta)); ?>%"></div>
                                </div>
                                <small class="text-muted"><?php echo e(number_format($percentualMeta, 1)); ?>% da meta</small>
                            </div>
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
$(document).ready(function() {
    // Gráfico de Metas por Bairro
    const metasCtx = document.getElementById('metasPorBairroChart').getContext('2d');
    new Chart(metasCtx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode(array_keys($metasPorBairro)); ?>,
            datasets: [{
                data: <?php echo json_encode(array_values($metasPorBairro)); ?>,
                backgroundColor: [
                    '#007bff', '#28a745', '#ffc107', '#dc3545', '#17a2b8',
                    '#6f42c1', '#fd7e14', '#20c997', '#e83e8c', '#6c757d'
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

    // Gráfico de Engajamento Mensal
    const engajamentoCtx = document.getElementById('engajamentoMensalChart').getContext('2d');
    const meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
    const dados = Array(12).fill(0);
    
    Object.keys($engajamentoPorMes).forEach(mes => {
        dados[parseInt(mes) - 1] = $engajamentoPorMes[mes];
    });

    new Chart(engajamentoCtx, {
        type: 'line',
        data: {
            labels: meses,
            datasets: [{
                label: 'Engajamentos',
                data: dados,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                tension: 0.4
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/dashboard/vereador.blade.php ENDPATH**/ ?>