@extends('layouts.app')

@section('title', 'Relatório de Reclamações - ALERT')
@section('page-title', 'Relatório de Reclamações')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    Relatório de Reclamações
                </h5>
                <div>
                    <a href="{{ route('reclamacoes.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Voltar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Estatísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                                <h3>{{ number_format($estatisticas['total']) }}</h3>
                                <p class="mb-0">Total de Reclamações</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-clock fa-3x mb-3"></i>
                                <h3>{{ number_format($estatisticas['abertas']) }}</h3>
                                <p class="mb-0">Abertas</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-cogs fa-3x mb-3"></i>
                                <h3>{{ number_format($estatisticas['em_andamento']) }}</h3>
                                <p class="mb-0">Em Andamento</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-check-circle fa-3x mb-3"></i>
                                <h3>{{ number_format($estatisticas['feitas']) }}</h3>
                                <p class="mb-0">Resolvidas</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gráficos -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-chart-pie me-2"></i>
                                    Reclamações por Status
                                </h6>
                            </div>
                            <div class="card-body">
                                <canvas id="statusChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-chart-line me-2"></i>
                                    Reclamações por Mês
                                </h6>
                            </div>
                            <div class="card-body">
                                <canvas id="monthChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Reclamações -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-list me-2"></i>
                                    Todas as Reclamações
                                </h6>
                            </div>
                            <div class="card-body">
                                @if($reclamacoes->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Apoiador</th>
                                                    <th>Título</th>
                                                    <th>Status</th>
                                                    <th>Data</th>
                                                    <th>Ações</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($reclamacoes as $reclamacao)
                                                    <tr>
                                                        <td>#{{ $reclamacao->id }}</td>
                                                        <td>{{ $reclamacao->apoiador->nome ?? 'N/A' }}</td>
                                                        <td>{{ Str::limit($reclamacao->titulo, 50) }}</td>
                                                        <td>
                                                            <span class="badge bg-{{ $reclamacao->status_color }}">
                                                                {{ $reclamacao->status }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $reclamacao->created_at->format('d/m/Y H:i') }}</td>
                                                        <td>
                                                            <a href="{{ route('reclamacoes.show', $reclamacao->id) }}" 
                                                               class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <i class="fas fa-exclamation-triangle fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Nenhuma reclamação encontrada</h5>
                                        <p class="text-muted">Não há reclamações registradas no sistema.</p>
                                    </div>
                                @endif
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
document.addEventListener('DOMContentLoaded', function() {
    // Gráfico de Status
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const statusData = @json($estatisticas['por_status']);
    
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: [
                    '#ffc107', // Aberto
                    '#17a2b8', // Em Andamento
                    '#28a745', // Feito
                    '#dc3545', // Impossível
                    '#6c757d'  // Cancelado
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

    // Gráfico por Mês
    const monthCtx = document.getElementById('monthChart').getContext('2d');
    const monthData = @json($estatisticas['por_mes']);
    
    new Chart(monthCtx, {
        type: 'line',
        data: {
            labels: Object.keys(monthData),
            datasets: [{
                label: 'Reclamações',
                data: Object.values(monthData),
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                tension: 0.1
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