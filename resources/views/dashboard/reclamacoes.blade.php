@extends('layouts.app')

@section('title', 'Análise de Reclamações')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-circle"></i>
                        Análise de Reclamações
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total de Reclamações</span>
                                    <span class="info-box-number">{{ $estatisticas['total_reclamacoes'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning">
                                    <i class="fas fa-clock"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Pendentes</span>
                                    <span class="info-box-number">{{ $estatisticas['reclamacoes_pendentes'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-info">
                                    <i class="fas fa-cogs"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Em Andamento</span>
                                    <span class="info-box-number">{{ $estatisticas['reclamacoes_em_andamento'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success">
                                    <i class="fas fa-check-circle"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Resolvidas</span>
                                    <span class="info-box-number">{{ $estatisticas['reclamacoes_resolvidas'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-4">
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
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Reclamações por Mês</h5>
                                </div>
                                <div class="card-body">
                                    <div class="chart-responsive">
                                        <canvas id="reclamacoesMesChart" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Reclamações por Bairro</h5>
                                </div>
                                <div class="card-body">
                                    <div class="chart-responsive">
                                        <canvas id="reclamacoesBairroChart" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle"></i> Funcionalidade em Desenvolvimento</h5>
                                <p>Esta página de análise de reclamações está sendo desenvolvida. Em breve você poderá:</p>
                                <ul>
                                    <li>Filtrar reclamações por período</li>
                                    <li>Exportar relatórios detalhados</li>
                                    <li>Comparar dados entre períodos</li>
                                    <li>Visualizar tendências por bairro</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gráfico de Reclamações por Status
    const reclamacoesCtx = document.getElementById('reclamacoesChart').getContext('2d');
    new Chart(reclamacoesCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($reclamacoesPorStatus)) !!},
            datasets: [{
                data: {!! json_encode(array_values($reclamacoesPorStatus)) !!},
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

    // Gráfico de Reclamações por Mês
    const reclamacoesMesCtx = document.getElementById('reclamacoesMesChart').getContext('2d');
    new Chart(reclamacoesMesCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($reclamacoesPorMes)) !!},
            datasets: [{
                label: 'Reclamações',
                data: {!! json_encode(array_values($reclamacoesPorMes)) !!},
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 2,
                fill: false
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

    // Gráfico de Reclamações por Bairro
    const reclamacoesBairroCtx = document.getElementById('reclamacoesBairroChart').getContext('2d');
    new Chart(reclamacoesBairroCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($reclamacoesPorBairro)) !!},
            datasets: [{
                label: 'Reclamações',
                data: {!! json_encode(array_values($reclamacoesPorBairro)) !!},
                backgroundColor: 'rgba(255, 159, 64, 0.2)',
                borderColor: 'rgba(255, 159, 64, 1)',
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
});
</script>
@endpush
@endsection 