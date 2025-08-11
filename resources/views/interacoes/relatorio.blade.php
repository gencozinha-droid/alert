@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-chart-bar text-primary me-2"></i>
                    Relatório de Interações - CRM Político
                </h1>
                <div>
                    <a href="{{ route('interacoes.index') }}" class="btn btn-outline-primary me-2">
                        <i class="fas fa-users me-1"></i>CRM Político
                    </a>
                    <a href="{{ route('interacoes.timeline') }}" class="btn btn-outline-info">
                        <i class="fas fa-clock me-1"></i>Timeline
                    </a>
                </div>
            </div>

            <!-- Estatísticas Gerais -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-2x mb-2"></i>
                            <h4 class="mb-0">{{ number_format($estatisticas['total_apoiadores']) }}</h4>
                            <small>Total Apoiadores</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-comments fa-2x mb-2"></i>
                            <h4 class="mb-0">{{ number_format($estatisticas['total_interacoes']) }}</h4>
                            <small>Total Interações</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-chart-line fa-2x mb-2"></i>
                            <h4 class="mb-0">{{ number_format($estatisticas['media_interacoes_por_apoiador'], 1) }}</h4>
                            <small>Média por Apoiador</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-star fa-2x mb-2"></i>
                            <h4 class="mb-0">{{ number_format($estatisticas['apoiadores_mais_ativos']->count()) }}</h4>
                            <small>Apoiadores Ativos</small>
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
                                <i class="fas fa-chart-pie me-2"></i>
                                Tipos de Interação
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="tiposInteracaoChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-bar me-2"></i>
                                Apoiadores Mais Ativos
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="apoiadoresAtivosChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabela de Apoiadores Mais Ativos -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>
                        Ranking de Apoiadores por Interações
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Apoiador</th>
                                    <th>Bairro</th>
                                    <th>Engajamentos</th>
                                    <th>Atividades</th>
                                    <th>Reclamações</th>
                                    <th>Tarefas</th>
                                    <th>Obras</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($estatisticas['apoiadores_mais_ativos'] as $index => $apoiador)
                                    @php
                                        $totalInteracoes = $apoiador->engajamentos->count() + 
                                                          $apoiador->registros->count() + 
                                                          $apoiador->reclamacoes->count() + 
                                                          $apoiador->tarefas->count() + 
                                                          $apoiador->obras->count();
                                    @endphp
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary">{{ $index + 1 }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-3">
                                                    <i class="fas fa-user-circle fa-2x text-primary"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $apoiador->nome }}</h6>
                                                    <small class="text-muted">{{ $apoiador->telefone }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $apoiador->bairro->nome ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $apoiador->engajamentos->count() }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">{{ $apoiador->registros->count() }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-danger">{{ $apoiador->reclamacoes->count() }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning">{{ $apoiador->tarefas->count() }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $apoiador->obras->count() }}</span>
                                        </td>
                                        <td>
                                            <strong class="text-primary">{{ $totalInteracoes }}</strong>
                                        </td>
                                        <td>
                                            @if($apoiador->ativo)
                                                <span class="badge bg-success">Ativo</span>
                                            @else
                                                <span class="badge bg-danger">Inativo</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('interacoes.show', $apoiador->id) }}" 
                                                   class="btn btn-outline-primary btn-sm" 
                                                   title="Ver Timeline">
                                                    <i class="fas fa-clock"></i>
                                                </a>
                                                <a href="{{ route('apoiadores.show', $apoiador->id) }}" 
                                                   class="btn btn-outline-info btn-sm" 
                                                   title="Ver Detalhes">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Análise Detalhada por Tipo -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-line me-2"></i>
                                Análise por Tipo de Interação
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="text-center mb-3">
                                        <h4 class="text-primary">{{ number_format($estatisticas['tipos_interacao']['engajamentos']) }}</h4>
                                        <small class="text-muted">Engajamentos</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center mb-3">
                                        <h4 class="text-success">{{ number_format($estatisticas['tipos_interacao']['registros']) }}</h4>
                                        <small class="text-muted">Atividades</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center mb-3">
                                        <h4 class="text-danger">{{ number_format($estatisticas['tipos_interacao']['reclamacoes']) }}</h4>
                                        <small class="text-muted">Reclamações</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center mb-3">
                                        <h4 class="text-warning">{{ number_format($estatisticas['tipos_interacao']['tarefas']) }}</h4>
                                        <small class="text-muted">Tarefas</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center mb-3">
                                        <h4 class="text-info">{{ number_format($estatisticas['tipos_interacao']['obras']) }}</h4>
                                        <small class="text-muted">Obras</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-trophy me-2"></i>
                                Insights do CRM
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="fas fa-lightbulb me-2"></i>
                                <strong>Dica:</strong> Foque nos apoiadores com mais interações para maximizar o engajamento político.
                            </div>
                            <div class="alert alert-success">
                                <i class="fas fa-chart-line me-2"></i>
                                <strong>Métrica:</strong> Média de {{ number_format($estatisticas['media_interacoes_por_apoiador'], 1) }} interações por apoiador.
                            </div>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Ação:</strong> Identifique apoiadores inativos para reativar o relacionamento.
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
    // Gráfico de Tipos de Interação
    const tiposCtx = document.getElementById('tiposInteracaoChart').getContext('2d');
    new Chart(tiposCtx, {
        type: 'doughnut',
        data: {
            labels: ['Engajamentos', 'Atividades', 'Reclamações', 'Tarefas', 'Obras'],
            datasets: [{
                data: [
                    {{ $estatisticas['tipos_interacao']['engajamentos'] }},
                    {{ $estatisticas['tipos_interacao']['registros'] }},
                    {{ $estatisticas['tipos_interacao']['reclamacoes'] }},
                    {{ $estatisticas['tipos_interacao']['tarefas'] }},
                    {{ $estatisticas['tipos_interacao']['obras'] }}
                ],
                backgroundColor: [
                    '#007bff',
                    '#28a745',
                    '#dc3545',
                    '#ffc107',
                    '#17a2b8'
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

    // Gráfico de Apoiadores Mais Ativos
    const apoiadoresCtx = document.getElementById('apoiadoresAtivosChart').getContext('2d');
    new Chart(apoiadoresCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($estatisticas['apoiadores_mais_ativos']->pluck('nome')->take(10)) !!},
            datasets: [{
                label: 'Total de Interações',
                data: {!! json_encode($estatisticas['apoiadores_mais_ativos']->map(function($ap) {
                    return $ap->engajamentos->count() + $ap->registros->count() + $ap->reclamacoes->count() + $ap->tarefas->count() + $ap->obras->count();
                })->take(10)) !!},
                backgroundColor: '#007bff'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>
@endpush 