@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header do Dashboard -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-user-graduate text-success me-2"></i>
                        Dashboard Operacional - Assessor
                    </h1>
                    <p class="text-muted mb-0">Gestão de tarefas e comunicação estratégica</p>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-success fs-6 me-3">
                        <i class="fas fa-user-graduate me-1"></i>
                        {{ auth()->user()->getRoleLabel() }}
                    </span>
                    <small class="text-muted">{{ now()->format('d/m/Y H:i') }}</small>
                </div>
            </div>

            <!-- Estatísticas Principais -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-tasks fa-2x mb-2"></i>
                            <h4 class="mb-0">{{ number_format($estatisticas['total_tarefas']) }}</h4>
                            <small>Total Tarefas</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                            <h4 class="mb-0">{{ number_format($estatisticas['tarefas_urgentes']) }}</h4>
                            <small>Urgentes</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-comments fa-2x mb-2"></i>
                            <h4 class="mb-0">{{ number_format($estatisticas['total_interacoes']) }}</h4>
                            <small>Interações</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-2x mb-2"></i>
                            <h4 class="mb-0">{{ number_format($estatisticas['total_apoiadores']) }}</h4>
                            <small>Apoiadores</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficos de Tarefas -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-pie me-2"></i>
                                Tarefas por Prioridade
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="tarefasPorPrioridadeChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-bar me-2"></i>
                                Tarefas por Tipo
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="tarefasPorTipoChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status das Tarefas -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-tasks me-2"></i>
                                Status das Tarefas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h3 class="text-warning">{{ number_format($estatisticas['tarefas_em_andamento']) }}</h3>
                                        <p class="text-muted">Em Andamento</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h3 class="text-success">{{ number_format($estatisticas['tarefas_concluidas']) }}</h3>
                                        <p class="text-muted">Concluídas</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h3 class="text-info">{{ number_format($estatisticas['total_tarefas']) }}</h3>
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
                                <i class="fas fa-clock me-2"></i>
                                Interações Hoje
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center">
                                <h3 class="text-primary">{{ number_format($estatisticas['interacoes_hoje']) }}</h3>
                                <p class="text-muted">Interações</p>
                                <div class="progress mb-2">
                                    @php
                                        $percentual = $estatisticas['total_interacoes'] > 0 
                                            ? ($estatisticas['interacoes_hoje'] / $estatisticas['total_interacoes']) * 100 
                                            : 0;
                                    @endphp
                                    <div class="progress-bar bg-primary" style="width: {{ $percentual }}%"></div>
                                </div>
                                <small class="text-muted">do total de {{ number_format($estatisticas['total_interacoes']) }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Interações por Tipo -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-donut me-2"></i>
                                Interações por Tipo
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="interacoesPorTipoChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-lightbulb me-2"></i>
                                Insights Operacionais
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Atenção:</strong> {{ number_format($estatisticas['tarefas_urgentes']) }} tarefas urgentes
                            </div>
                            <div class="alert alert-info">
                                <i class="fas fa-comments me-2"></i>
                                <strong>Comunicação:</strong> {{ number_format($estatisticas['interacoes_hoje']) }} interações hoje
                            </div>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Progresso:</strong> {{ number_format($estatisticas['tarefas_concluidas']) }} tarefas concluídas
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
                                    <a href="{{ route('kanban.index') }}" class="btn btn-outline-primary w-100 mb-2">
                                        <i class="fas fa-trello me-2"></i>
                                        Gerenciar Tarefas
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('interacoes.index') }}" class="btn btn-outline-success w-100 mb-2">
                                        <i class="fas fa-users-cog me-2"></i>
                                        CRM Político
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('apoiadores.create') }}" class="btn btn-outline-info w-100 mb-2">
                                        <i class="fas fa-user-plus me-2"></i>
                                        Novo Apoiador
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('reclamacoes.create') }}" class="btn btn-outline-warning w-100 mb-2">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Nova Reclamação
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
    // Gráfico de Tarefas por Prioridade
    const prioridadeCtx = document.getElementById('tarefasPorPrioridadeChart').getContext('2d');
    new Chart(prioridadeCtx, {
        type: 'doughnut',
        data: {
            labels: ['Urgente', 'Alta', 'Média', 'Baixa'],
            datasets: [{
                data: [
                    {{ $tarefasPorPrioridade['urgente'] ?? 0 }},
                    {{ $tarefasPorPrioridade['alta'] ?? 0 }},
                    {{ $tarefasPorPrioridade['media'] ?? 0 }},
                    {{ $tarefasPorPrioridade['baixa'] ?? 0 }}
                ],
                backgroundColor: ['#dc3545', '#ffc107', '#17a2b8', '#6c757d']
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

    // Gráfico de Tarefas por Tipo
    const tipoCtx = document.getElementById('tarefasPorTipoChart').getContext('2d');
    new Chart(tipoCtx, {
        type: 'bar',
        data: {
            labels: ['Tarefa Interna', 'Demanda Apoiador', 'Obra', 'Outro'],
            datasets: [{
                label: 'Quantidade',
                data: [
                    {{ $tarefasPorTipo['tarefa_interna'] ?? 0 }},
                    {{ $tarefasPorTipo['demanda_apoiador'] ?? 0 }},
                    {{ $tarefasPorTipo['obra'] ?? 0 }},
                    {{ $tarefasPorTipo['outro'] ?? 0 }}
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

    // Gráfico de Interações por Tipo
    const interacoesCtx = document.getElementById('interacoesPorTipoChart').getContext('2d');
    new Chart(interacoesCtx, {
        type: 'pie',
        data: {
            labels: ['Engajamentos', 'Atividades', 'Reclamações'],
            datasets: [{
                data: [
                    {{ $interacoesPorTipo['engajamentos'] }},
                    {{ $interacoesPorTipo['atividades'] }},
                    {{ $interacoesPorTipo['reclamacoes'] }}
                ],
                backgroundColor: ['#007bff', '#28a745', '#dc3545']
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
});
</script>
@endpush 