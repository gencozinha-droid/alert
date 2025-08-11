@extends('layouts.app')

@section('title', 'Relatório - Projetos e Ações')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="fas fa-chart-bar text-primary"></i>
                Relatório - Projetos e Ações
            </h1>
            <p class="text-muted">Análise completa dos projetos, obras, impedimentos e ações</p>
        </div>
        <div>
            <a href="{{ route('projetos.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>
    </div>

    <!-- Estatísticas Gerais -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3>{{ $estatisticas['total'] }}</h3>
                    <p class="mb-0">Total de Projetos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3>{{ $estatisticas['urgentes'] }}</h3>
                    <p class="mb-0">Projetos Urgentes</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3>{{ $estatisticas['em_andamento'] }}</h3>
                    <p class="mb-0">Em Andamento</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3>{{ $estatisticas['concluidos'] }}</h3>
                    <p class="mb-0">Concluídos</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Gráfico por Tipo -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie"></i>
                        Projetos por Tipo
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="tipoChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Gráfico por Status -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar"></i>
                        Projetos por Status
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Projetos por Bairro -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-map-marker-alt"></i>
                        Projetos por Bairro
                    </h5>
                </div>
                <div class="card-body">
                    @if($projetosPorBairro->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Bairro</th>
                                        <th>Total de Projetos</th>
                                        <th>Obras</th>
                                        <th>Reclamações</th>
                                        <th>Impedimentos</th>
                                        <th>Entregas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($projetosPorBairro as $bairro)
                                        <tr>
                                            <td><strong>{{ $bairro->bairro }}</strong></td>
                                            <td>
                                                <span class="badge bg-primary">{{ $bairro->total }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ \App\Models\Projeto::where('bairro', $bairro->bairro)->where('tipo', 'obra')->count() }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-danger">{{ \App\Models\Projeto::where('bairro', $bairro->bairro)->where('tipo', 'reclamacao')->count() }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-warning">{{ \App\Models\Projeto::where('bairro', $bairro->bairro)->where('tipo', 'impedimento')->count() }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">{{ \App\Models\Projeto::where('bairro', $bairro->bairro)->where('tipo', 'entrega')->count() }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Nenhum projeto registrado por bairro.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Projetos Urgentes -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle text-warning"></i>
                        Projetos Urgentes
                    </h5>
                </div>
                <div class="card-body">
                    @if($projetosUrgentes->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($projetosUrgentes as $projeto)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">{{ $projeto->titulo }}</h6>
                                            <small class="text-muted">{{ $projeto->bairro }}</small>
                                        </div>
                                        <span class="badge bg-{{ $projeto->getTipoColor() }}">
                                            {{ $projeto->getTipoLabel() }}
                                        </span>
                                    </div>
                                    <small class="text-danger">
                                        <i class="fas fa-clock"></i>
                                        {{ $projeto->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center">Nenhum projeto urgente.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Projetos Recentes -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-clock"></i>
                Projetos Recentes
            </h5>
        </div>
        <div class="card-body">
            @if($projetosRecentes->count() > 0)
                <div class="row">
                    @foreach($projetosRecentes as $projeto)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-{{ $projeto->getTipoColor() }}">
                                            {{ $projeto->getTipoLabel() }}
                                        </span>
                                        <span class="badge bg-{{ $projeto->getStatusColor() }}">
                                            {{ $projeto->getStatusLabel() }}
                                        </span>
                                    </div>
                                    <h6 class="card-title">{{ $projeto->titulo }}</h6>
                                    <p class="card-text text-muted small">{{ Str::limit($projeto->descricao, 100) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">{{ $projeto->bairro }}</small>
                                        <small class="text-muted">{{ $projeto->created_at->format('d/m/Y') }}</small>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <a href="{{ route('projetos.show', $projeto) }}" class="btn btn-sm btn-outline-primary">
                                        Ver Detalhes
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted text-center">Nenhum projeto recente.</p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Gráfico por Tipo
const tipoCtx = document.getElementById('tipoChart').getContext('2d');
const tipoChart = new Chart(tipoCtx, {
    type: 'doughnut',
    data: {
        labels: ['Obras', 'Reclamações', 'Impedimentos', 'Solicitações', 'Entregas'],
        datasets: [{
            data: [
                {{ $estatisticas['por_tipo']['obra'] }},
                {{ $estatisticas['por_tipo']['reclamacao'] }},
                {{ $estatisticas['por_tipo']['impedimento'] }},
                {{ $estatisticas['por_tipo']['solicitacao'] }},
                {{ $estatisticas['por_tipo']['entrega'] }}
            ],
            backgroundColor: [
                '#17a2b8', // info
                '#dc3545', // danger
                '#ffc107', // warning
                '#007bff', // primary
                '#28a745'  // success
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

// Gráfico por Status
const statusCtx = document.getElementById('statusChart').getContext('2d');
const statusChart = new Chart(statusCtx, {
    type: 'bar',
    data: {
        labels: ['Pendente', 'Em Análise', 'Aprovado', 'Em Andamento', 'Resolvido', 'Cancelado'],
        datasets: [{
            label: 'Quantidade',
            data: [
                {{ $estatisticas['por_status']['pendente'] }},
                {{ $estatisticas['por_status']['em_analise'] }},
                {{ $estatisticas['por_status']['aprovado'] }},
                {{ $estatisticas['por_status']['em_andamento'] }},
                {{ $estatisticas['por_status']['resolvido'] }},
                {{ $estatisticas['por_status']['cancelado'] }}
            ],
            backgroundColor: [
                '#6c757d', // secondary
                '#17a2b8', // info
                '#28a745', // success
                '#ffc107', // warning
                '#28a745', // success
                '#dc3545'  // danger
            ]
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
</script>
@endpush 