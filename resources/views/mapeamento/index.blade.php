@extends('layouts.app')

@section('title', 'Mapeamento Eleitoral - ALERT')
@section('page-title', 'Mapeamento Eleitoral')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-map-marked-alt me-2"></i>
                    Mapeamento Eleitoral - Maricá
                </h5>
                <div>
                    <a href="{{ route('mapeamento.mapa') }}" class="btn btn-info btn-sm me-2">
                        <i class="fas fa-map me-1"></i>Mapa Interativo
                    </a>
                    <a href="{{ route('mapeamento.metas') }}" class="btn btn-warning btn-sm me-2">
                        <i class="fas fa-target me-1"></i>Metas
                    </a>
                    <a href="{{ route('mapeamento.relatorio') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-chart-bar me-1"></i>Relatório
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Estatísticas Gerais -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-3x mb-3"></i>
                                <h3>{{ number_format($totalHabitantes) }}</h3>
                                <p class="mb-0">Total de Habitantes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-handshake fa-3x mb-3"></i>
                                <h3>{{ number_format($totalApoiadores) }}</h3>
                                <p class="mb-0">Total de Apoiadores</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-percentage fa-3x mb-3"></i>
                                <h3>{{ number_format($densidadeEleitoral, 1) }}%</h3>
                                <p class="mb-0">Densidade Eleitoral</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-target fa-3x mb-3"></i>
                                <h3>{{ number_format($totalMetas) }}</h3>
                                <p class="mb-0">Meta Total</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bairros com Maior Potencial -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-arrow-up text-success me-2"></i>
                                    Bairros com Maior Potencial
                                </h6>
                            </div>
                            <div class="card-body">
                                @forelse($bairrosComPotencial as $bairro)
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <strong>{{ $bairro->nome }}</strong>
                                            <br><small class="text-muted">{{ number_format($bairro->habitantes) }} habitantes</small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-danger">{{ $bairro->apoiadores->count() }} apoiadores</span>
                                            <br><small class="text-muted">{{ number_format($bairro->densidade_apoiadores, 1) }}% densidade</small>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted text-center">Todos os bairros têm boa densidade de apoiadores!</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-trophy text-warning me-2"></i>
                                    Bairros com Maior Densidade
                                </h6>
                            </div>
                            <div class="card-body">
                                @forelse($bairrosComMaiorDensidade as $bairro)
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <strong>{{ $bairro->nome }}</strong>
                                            <br><small class="text-muted">{{ number_format($bairro->habitantes) }} habitantes</small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-success">{{ $bairro->apoiadores->count() }} apoiadores</span>
                                            <br><small class="text-muted">{{ number_format($bairro->densidade_apoiadores, 1) }}% densidade</small>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted text-center">Nenhum bairro atingiu alta densidade ainda.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Bairros -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-list me-2"></i>
                                    Todos os Bairros
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Bairro</th>
                                                <th>Habitantes</th>
                                                <th>Apoiadores</th>
                                                <th>Densidade</th>
                                                <th>Meta</th>
                                                <th>Progresso</th>
                                                <th>Status</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($bairros as $bairro)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $bairro->nome }}</strong>
                                                        @if($bairro->regiao)
                                                            <br><small class="text-muted">{{ $bairro->regiao }}</small>
                                                        @endif
                                                    </td>
                                                    <td>{{ number_format($bairro->habitantes) }}</td>
                                                    <td>
                                                        <span class="badge bg-primary">{{ $bairro->apoiadores->count() }}</span>
                                                        @if($bairro->apoiadores_ativos > 0)
                                                            <br><small class="text-success">{{ $bairro->apoiadores_ativos }} ativos</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="progress me-2" style="width: 60px; height: 6px;">
                                                                <div class="progress-bar" style="width: {{ min(100, $bairro->densidade_apoiadores) }}%; background-color: {{ $bairro->cor_densidade }};"></div>
                                                            </div>
                                                            <small>{{ number_format($bairro->densidade_apoiadores, 1) }}%</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if($bairro->metaEleitoral)
                                                            {{ number_format($bairro->metaEleitoral->meta_apoiadores) }}
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($bairro->metaEleitoral)
                                                            <div class="d-flex align-items-center">
                                                                <div class="progress me-2" style="width: 60px; height: 6px;">
                                                                    <div class="progress-bar bg-success" style="width: {{ min(100, $bairro->progresso_meta) }}%;"></div>
                                                                </div>
                                                                <small>{{ number_format($bairro->progresso_meta, 1) }}%</small>
                                                            </div>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($bairro->densidade_apoiadores >= 10)
                                                            <span class="badge bg-success">Alta</span>
                                                        @elseif($bairro->densidade_apoiadores >= 5)
                                                            <span class="badge bg-warning">Média</span>
                                                        @elseif($bairro->densidade_apoiadores >= 1)
                                                            <span class="badge bg-danger">Baixa</span>
                                                        @else
                                                            <span class="badge bg-secondary">Sem apoiadores</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('mapeamento.bairro', $bairro->id) }}" class="btn btn-sm btn-outline-primary" title="Detalhes">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            @if($bairro->coordenadas)
                                                                <a href="{{ route('mapeamento.mapa') }}?bairro={{ $bairro->id }}" class="btn btn-sm btn-outline-info" title="Ver no mapa">
                                                                    <i class="fas fa-map-marker-alt"></i>
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Adicionar funcionalidades interativas aqui
    console.log('Mapeamento Eleitoral carregado');
});
</script>
@endpush 