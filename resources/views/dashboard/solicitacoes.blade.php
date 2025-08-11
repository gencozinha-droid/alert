@extends('layouts.app')

@section('title', 'Análise de Solicitações')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar"></i>
                        Análise de Solicitações
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary">
                                    <i class="fas fa-clipboard-list"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total de Solicitações</span>
                                    <span class="info-box-number">{{ $estatisticas['total_solicitacoes'] }}</span>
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
                                    <span class="info-box-number">{{ $estatisticas['solicitacoes_pendentes'] }}</span>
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
                                    <span class="info-box-number">{{ $estatisticas['solicitacoes_em_andamento'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success">
                                    <i class="fas fa-check-circle"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Concluídas</span>
                                    <span class="info-box-number">{{ $estatisticas['solicitacoes_concluidas'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Solicitações por Status</h5>
                                </div>
                                <div class="card-body">
                                    <div class="chart-responsive">
                                        <canvas id="solicitacoesChart" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Solicitações por Mês</h5>
                                </div>
                                <div class="card-body">
                                    <div class="chart-responsive">
                                        <canvas id="solicitacoesMesChart" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle"></i> Funcionalidade em Desenvolvimento</h5>
                                <p>Esta página de análise de solicitações está sendo desenvolvida. Em breve você poderá:</p>
                                <ul>
                                    <li>Filtrar solicitações por período</li>
                                    <li>Exportar relatórios detalhados</li>
                                    <li>Comparar dados entre períodos</li>
                                    <li>Visualizar tendências</li>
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
    // Gráfico de Solicitações por Status
    const solicitacoesCtx = document.getElementById('solicitacoesChart').getContext('2d');
    new Chart(solicitacoesCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($solicitacoesPorStatus)) !!},
            datasets: [{
                data: {!! json_encode(array_values($solicitacoesPorStatus)) !!},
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

    // Gráfico de Solicitações por Mês
    const solicitacoesMesCtx = document.getElementById('solicitacoesMesChart').getContext('2d');
    new Chart(solicitacoesMesCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($solicitacoesPorMes)) !!},
            datasets: [{
                label: 'Solicitações',
                data: {!! json_encode(array_values($solicitacoesPorMes)) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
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
});
</script>
@endpush
@endsection 