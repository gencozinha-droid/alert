@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header do Dashboard -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-user-cog text-warning me-2"></i>
                        Dashboard Operacional - Coordenador
                    </h1>
                    <p class="text-muted mb-0">Gestão de atendimentos, impedimentos e projetos</p>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-warning fs-6 me-3">
                        <i class="fas fa-user-cog me-1"></i>
                        {{ auth()->user()->getRoleLabel() }}
                    </span>
                    <small class="text-muted">{{ now()->format('d/m/Y H:i') }}</small>
                </div>
            </div>

            <!-- Estatísticas Principais -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                            <h4 class="mb-0">{{ number_format($estatisticas['total_reclamacoes']) }}</h4>
                            <small>Reclamações</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-ban fa-2x mb-2"></i>
                            <h4 class="mb-0">{{ number_format($estatisticas['total_impedimentos']) }}</h4>
                            <small>Impedimentos</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-hard-hat fa-2x mb-2"></i>
                            <h4 class="mb-0">{{ number_format($estatisticas['total_obras']) }}</h4>
                            <small>Obras</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-clipboard-list fa-2x mb-2"></i>
                            <h4 class="mb-0">{{ number_format($estatisticas['total_registros']) }}</h4>
                            <small>Atividades</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficos Operacionais -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-pie me-2"></i>
                                Reclamações por Status
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="reclamacoesPorStatusChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-bar me-2"></i>
                                Impedimentos por Tipo
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="impedimentosPorTipoChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Operacional -->
            <div class="row mb-4">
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
                                <h3 class="text-danger">{{ number_format($estatisticas['reclamacoes_pendentes']) }}</h3>
                                <p class="text-muted">Pendentes</p>
                                <div class="progress mb-2">
                                    @php
                                        $percentual = $estatisticas['total_reclamacoes'] > 0 
                                            ? ($estatisticas['reclamacoes_resolvidas'] / $estatisticas['total_reclamacoes']) * 100 
                                            : 0;
                                    @endphp
                                    <div class="progress-bar bg-success" style="width: {{ $percentual }}%"></div>
                                </div>
                                <small class="text-muted">{{ number_format($estatisticas['reclamacoes_resolvidas']) }} resolvidas</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-ban me-2"></i>
                                Impedimentos
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center">
                                <h3 class="text-warning">{{ number_format($estatisticas['impedimentos_ativos']) }}</h3>
                                <p class="text-muted">Ativos</p>
                                <div class="progress mb-2">
                                    @php
                                        $percentual = $estatisticas['total_impedimentos'] > 0 
                                            ? ($estatisticas['impedimentos_resolvidos'] / $estatisticas['total_impedimentos']) * 100 
                                            : 0;
                                    @endphp
                                    <div class="progress-bar bg-success" style="width: {{ $percentual }}%"></div>
                                </div>
                                <small class="text-muted">{{ number_format($estatisticas['impedimentos_resolvidos']) }} resolvidos</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-hard-hat me-2"></i>
                                Obras
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center">
                                <h3 class="text-info">{{ number_format($estatisticas['obras_em_andamento']) }}</h3>
                                <p class="text-muted">Em Andamento</p>
                                <div class="progress mb-2">
                                    @php
                                        $percentual = $estatisticas['total_obras'] > 0 
                                            ? ($estatisticas['obras_em_andamento'] / $estatisticas['total_obras']) * 100 
                                            : 0;
                                    @endphp
                                    <div class="progress-bar bg-info" style="width: {{ $percentual }}%"></div>
                                </div>
                                <small class="text-muted">de {{ number_format($estatisticas['total_obras']) }} total</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Análise Detalhada -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-line me-2"></i>
                                Obras por Status
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="obrasPorStatusChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-lightbulb me-2"></i>
                                Insights Operacionais
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Urgente:</strong> {{ number_format($estatisticas['reclamacoes_pendentes']) }} reclamações pendentes
                            </div>
                            <div class="alert alert-warning">
                                <i class="fas fa-ban me-2"></i>
                                <strong>Bloqueios:</strong> {{ number_format($estatisticas['impedimentos_ativos']) }} impedimentos ativos
                            </div>
                            <div class="alert alert-info">
                                <i class="fas fa-hard-hat me-2"></i>
                                <strong>Projetos:</strong> {{ number_format($estatisticas['obras_em_andamento']) }} obras em andamento
                            </div>
                            <div class="alert alert-success">
                                <i class="fas fa-clipboard-list me-2"></i>
                                <strong>Atividades:</strong> {{ number_format($estatisticas['registros_hoje']) }} atividades hoje
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ações Rápidas -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-bolt me-2"></i>
                                Ações Rápidas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <a href="{{ route('reclamacoes.index') }}" class="btn btn-outline-danger w-100 mb-2">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Gerenciar Reclamações
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('impedimentos.index') }}" class="btn btn-outline-warning w-100 mb-2">
                                        <i class="fas fa-ban me-2"></i>
                                        Gerenciar Impedimentos
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('obras.index') }}" class="btn btn-outline-info w-100 mb-2">
                                        <i class="fas fa-hard-hat me-2"></i>
                                        Gerenciar Obras
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('registros.index') }}" class="btn btn-outline-success w-100 mb-2">
                                        <i class="fas fa-clipboard-list me-2"></i>
                                        Gerenciar Atividades
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Gráfico de Reclamações por Status
    const reclamacoesCtx = document.getElementById('reclamacoesPorStatusChart').getContext('2d');
    new Chart(reclamacoesCtx, {
        type: 'doughnut',
        data: {
            labels: ['Pendentes', 'Resolvidas'],
            datasets: [{
                data: [
                    {{ $reclamacoesPorStatus['Aberto'] ?? 0 }},
                    {{ $reclamacoesPorStatus['Feito'] ?? 0 }}
                ],
                backgroundColor: ['#ffc107', '#28a745']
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

    // Gráfico de Impedimentos por Tipo
    const impedimentosCtx = document.getElementById('impedimentosPorTipoChart').getContext('2d');
    new Chart(impedimentosCtx, {
        type: 'bar',
        data: {
            labels: ['Infraestrutura', 'Licenciamento', 'Recursos', 'Outros'],
            datasets: [{
                label: 'Quantidade',
                data: [
                    {{ $impedimentosPorTipo['infraestrutura'] ?? 0 }},
                    {{ $impedimentosPorTipo['licenciamento'] ?? 0 }},
                    {{ $impedimentosPorTipo['recursos'] ?? 0 }},
                    {{ $impedimentosPorTipo['outros'] ?? 0 }}
                ],
                backgroundColor: ['#007bff', '#28a745', '#ffc107', '#6c757d']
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

    // Gráfico de Obras por Status
    const obrasCtx = document.getElementById('obrasPorStatusChart').getContext('2d');
    new Chart(obrasCtx, {
        type: 'line',
        data: {
            labels: ['Planejamento', 'Em Andamento', 'Concluída', 'Suspensa'],
            datasets: [{
                label: 'Quantidade',
                data: [
                    {{ $obrasPorStatus['planejamento'] ?? 0 }},
                    {{ $obrasPorStatus['em_andamento'] ?? 0 }},
                    {{ $obrasPorStatus['concluida'] ?? 0 }},
                    {{ $obrasPorStatus['suspensa'] ?? 0 }}
                ],
                borderColor: '#17a2b8',
                backgroundColor: 'rgba(23, 162, 184, 0.1)',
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
@endpush 