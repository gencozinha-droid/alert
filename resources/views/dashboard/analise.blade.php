@extends('layouts.app')

@section('title', 'Análise de Dados')

@section('content')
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
                                    <span class="info-box-number">{{ $estatisticas['total_apoiadores'] }}</span>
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
                                    <span class="info-box-number">{{ $estatisticas['reclamacoes_pendentes'] }}</span>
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
                                    <span class="info-box-number">{{ $estatisticas['tarefas_urgentes'] }}</span>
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
                                    <span class="info-box-number">{{ $estatisticas['obras_em_andamento'] }}</span>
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gráfico de Apoiadores por Bairro
    const apoiadoresCtx = document.getElementById('apoiadoresChart').getContext('2d');
    new Chart(apoiadoresCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($apoiadoresPorBairro)) !!},
            datasets: [{
                label: 'Apoiadores',
                data: {!! json_encode(array_values($apoiadoresPorBairro)) !!},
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
});
</script>
@endpush
@endsection 