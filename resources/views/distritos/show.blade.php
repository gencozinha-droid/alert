@extends('layouts.app')

@section('title', $nomeDistrito . ' - ALERT')
@section('page-title', $nomeDistrito)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-building me-2"></i>
                    {{ $nomeDistrito }}
                </h5>
                <div>
                    <a href="{{ route('distritos.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Voltar aos Distritos
                    </a>
                    <a href="{{ route('mapeamento.mapa') }}" class="btn btn-info btn-sm">
                        <i class="fas fa-map me-1"></i>Ver no Mapa
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Estatísticas do Distrito -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-map-marker-alt fa-3x mb-3"></i>
                                <h3>{{ $bairros->count() }}</h3>
                                <p class="mb-0">Total de Bairros</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-3x mb-3"></i>
                                <h3>{{ number_format($totalHabitantes) }}</h3>
                                <p class="mb-0">Total de Habitantes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-handshake fa-3x mb-3"></i>
                                <h3>{{ number_format($totalApoiadores) }}</h3>
                                <p class="mb-0">Total de Apoiadores</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-percentage fa-3x mb-3"></i>
                                <h3>{{ number_format($densidade, 1) }}%</h3>
                                <p class="mb-0">Densidade Eleitoral</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bairros com Maior e Menor Densidade -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-arrow-up text-success me-2"></i>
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
                                    <p class="text-muted text-center">Nenhum bairro com alta densidade encontrado.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-arrow-down text-danger me-2"></i>
                                    Bairros com Menor Densidade
                                </h6>
                            </div>
                            <div class="card-body">
                                @forelse($bairrosComMenorDensidade as $bairro)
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
                                    <p class="text-muted text-center">Todos os bairros têm boa densidade!</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista Completa de Bairros -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-list me-2"></i>
                                    Todos os Bairros do {{ $nomeDistrito }}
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
                                                <th>Progresso Meta</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($bairros as $bairro)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $bairro->nome }}</strong>
                                                        @if($bairro->observacoes)
                                                            <br><small class="text-muted">{{ $bairro->observacoes }}</small>
                                                        @endif
                                                    </td>
                                                    <td>{{ number_format($bairro->habitantes) }}</td>
                                                    <td>
                                                        <span class="badge bg-primary">{{ $bairro->apoiadores->count() }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                                                <div class="progress-bar" role="progressbar" 
                                                                     style="width: {{ min(100, $bairro->densidade_apoiadores) }}%; 
                                                                            background-color: {{ $bairro->cor_densidade }};">
                                                                </div>
                                                            </div>
                                                            <small>{{ number_format($bairro->densidade_apoiadores, 1) }}%</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if($bairro->metaEleitoral && $bairro->metaEleitoral->meta_apoiadores > 0)
                                                            <div class="d-flex align-items-center">
                                                                <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                                                    <div class="progress-bar bg-warning" role="progressbar" 
                                                                         style="width: {{ min(100, $bairro->progresso_meta) }}%;">
                                                                    </div>
                                                                </div>
                                                                <small>{{ number_format($bairro->progresso_meta, 1) }}%</small>
                                                            </div>
                                                        @else
                                                            <span class="text-muted">Sem meta definida</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('mapeamento.bairro', $bairro->id) }}" class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-eye me-1"></i>Ver Detalhes
                                                        </a>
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