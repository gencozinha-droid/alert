@extends('layouts.app')

@section('title', 'Relatório de Ações')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    Relatório de Ações
                </h1>
                <div>
                    <a href="{{ route('grupo-acoes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Voltar
                    </a>
                    <button onclick="window.print()" class="btn btn-primary">
                        <i class="fas fa-print me-1"></i>
                        Imprimir
                    </button>
                </div>
            </div>

            <!-- Filtros -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-filter me-2"></i>
                        Filtros
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('grupo-acoes.relatorio') }}">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="categoria" class="form-label">Categoria</label>
                                <select class="form-select" id="categoria" name="categoria">
                                    <option value="">Todas as categorias</option>
                                    <option value="saude" {{ request('categoria') == 'saude' ? 'selected' : '' }}>Saúde</option>
                                    <option value="educacao" {{ request('categoria') == 'educacao' ? 'selected' : '' }}>Educação</option>
                                    <option value="somar" {{ request('categoria') == 'somar' ? 'selected' : '' }}>SOMAR</option>
                                    <option value="sanemar" {{ request('categoria') == 'sanemar' ? 'selected' : '' }}>SANEMAR</option>
                                    <option value="bem_estar_animal" {{ request('categoria') == 'bem_estar_animal' ? 'selected' : '' }}>Bem-Estar Animal</option>
                                    <option value="assistencia_social" {{ request('categoria') == 'assistencia_social' ? 'selected' : '' }}>Assistência Social</option>
                                    <option value="emprego" {{ request('categoria') == 'emprego' ? 'selected' : '' }}>Emprego</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">Todos os status</option>
                                    <option value="pendente" {{ request('status') == 'pendente' ? 'selected' : '' }}>Pendente</option>
                                    <option value="em_andamento" {{ request('status') == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                                    <option value="concluida" {{ request('status') == 'concluida' ? 'selected' : '' }}>Concluída</option>
                                    <option value="cancelada" {{ request('status') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="data_inicio" class="form-label">Data Início</label>
                                <input type="date" class="form-control" id="data_inicio" name="data_inicio" 
                                       value="{{ request('data_inicio') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="data_fim" class="form-label">Data Fim</label>
                                <input type="date" class="form-control" id="data_fim" name="data_fim" 
                                       value="{{ request('data_fim') }}">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-1"></i>
                                    Filtrar
                                </button>
                                <a href="{{ route('grupo-acoes.relatorio') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i>
                                    Limpar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Estatísticas -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Total de Ações</h6>
                                    <h3 class="mb-0">{{ $estatisticas['total'] ?? 0 }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-tasks fa-2x"></i>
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
                                    <h6 class="card-title">Pendentes</h6>
                                    <h3 class="mb-0">{{ $estatisticas['pendentes'] ?? 0 }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Em Andamento</h6>
                                    <h3 class="mb-0">{{ $estatisticas['em_andamento'] ?? 0 }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-spinner fa-2x"></i>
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
                                    <h6 class="card-title">Concluídas</h6>
                                    <h3 class="mb-0">{{ $estatisticas['concluidas'] ?? 0 }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficos -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-pie me-2"></i>
                                Ações por Categoria
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="chartCategorias" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-bar me-2"></i>
                                Ações por Status
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="chartStatus" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabela de Dados -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-table me-2"></i>
                        Lista de Ações
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Categoria</th>
                                    <th>Status</th>
                                    <th>Data Solicitação</th>
                                    <th>Data Finalização</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($acoes as $acao)
                                <tr>
                                    <td>{{ $acao->nome }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $acao->categoria_label }}</span>
                                        @if($acao->subcategoria)
                                            <br><small class="text-muted">{{ $acao->subcategoria_label }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pendente' => 'warning',
                                                'em_andamento' => 'info',
                                                'concluida' => 'success',
                                                'cancelada' => 'danger'
                                            ];
                                            $statusLabels = [
                                                'pendente' => 'Pendente',
                                                'em_andamento' => 'Em Andamento',
                                                'concluida' => 'Concluída',
                                                'cancelada' => 'Cancelada'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusColors[$acao->status] ?? 'secondary' }}">
                                            {{ $statusLabels[$acao->status] ?? $acao->status }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $acao->data_solicitacao ? $acao->data_solicitacao->format('d/m/Y') : '-' }}
                                    </td>
                                    <td>
                                        {{ $acao->data_finalizacao ? $acao->data_finalizacao->format('d/m/Y') : '-' }}
                                    </td>
                                    <td>
                                        <a href="{{ route('grupo-acoes.show', $acao) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($acao && $acao->id)
                                            <a href="{{ route('grupo-acoes.edit', $acao) }}" class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Nenhuma ação encontrada</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($acoes, 'hasPages') && $acoes->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $acoes->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dados para os gráficos (mock - substitua pelos dados reais do controller)
    const dadosCategorias = {
        labels: ['Saúde', 'Educação', 'SOMAR', 'SANEMAR', 'Bem-Estar Animal', 'Assistência Social', 'Emprego'],
        datasets: [{
            data: [12, 8, 5, 3, 7, 15, 9],
            backgroundColor: [
                '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40', '#FF6384'
            ]
        }]
    };

    const dadosStatus = {
        labels: ['Pendente', 'Em Andamento', 'Concluída', 'Cancelada'],
        datasets: [{
            label: 'Quantidade',
            data: [8, 12, 25, 3],
            backgroundColor: ['#FFA500', '#17A2B8', '#28A745', '#DC3545']
        }]
    };

    // Gráfico de Pizza - Categorias
    const ctxCategorias = document.getElementById('chartCategorias').getContext('2d');
    new Chart(ctxCategorias, {
        type: 'pie',
        data: dadosCategorias,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Gráfico de Barras - Status
    const ctxStatus = document.getElementById('chartStatus').getContext('2d');
    new Chart(ctxStatus, {
        type: 'bar',
        data: dadosStatus,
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

<style>
@media print {
    .btn, .d-flex {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@endsection 