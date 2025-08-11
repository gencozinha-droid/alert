@extends('layouts.app')

@section('title', 'Distritos de Maricá - ALERT')
@section('page-title', 'Distritos de Maricá')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-map-marked-alt me-2"></i>
                    Distritos de Maricá/RJ
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($distritos as $nomeDistrito => $bairros)
                        @php
                            $estatisticas = $estatisticasDistritos[$nomeDistrito];
                            $distritoSlug = urlencode($nomeDistrito);
                        @endphp
                        
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0">
                                        <i class="fas fa-building me-2"></i>
                                        {{ $nomeDistrito }}
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <h4 class="text-primary mb-0">{{ $estatisticas['total_bairros'] }}</h4>
                                                <small class="text-muted">Bairros</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <h4 class="text-success mb-0">{{ number_format($estatisticas['total_habitantes']) }}</h4>
                                                <small class="text-muted">Habitantes</small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <h4 class="text-info mb-0">{{ number_format($estatisticas['total_apoiadores']) }}</h4>
                                                <small class="text-muted">Apoiadores</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <h4 class="text-warning mb-0">{{ number_format($estatisticas['densidade'], 1) }}%</h4>
                                                <small class="text-muted">Densidade</small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    
                                    <div class="mb-3">
                                        <h6 class="text-muted mb-2">Bairros do Distrito:</h6>
                                        <div class="row">
                                            @foreach($bairros->take(6) as $bairro)
                                                <div class="col-6 mb-1">
                                                    <small class="text-muted">{{ $bairro->nome }}</small>
                                                </div>
                                            @endforeach
                                            @if($bairros->count() > 6)
                                                <div class="col-12">
                                                    <small class="text-muted">+{{ $bairros->count() - 6 }} mais...</small>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="text-center">
                                        <a href="{{ route('distritos.show', $distritoSlug) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>Ver Detalhes
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Resumo Geral -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-chart-pie me-2"></i>
                                    Resumo Geral dos Distritos
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h3 class="text-primary mb-0">{{ count($distritos) }}</h3>
                                            <p class="mb-0 text-muted">Total de Distritos</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h3 class="text-success mb-0">{{ collect($estatisticasDistritos)->sum('total_bairros') }}</h3>
                                            <p class="mb-0 text-muted">Total de Bairros</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h3 class="text-info mb-0">{{ number_format(collect($estatisticasDistritos)->sum('total_habitantes')) }}</h3>
                                            <p class="mb-0 text-muted">Total de Habitantes</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h3 class="text-warning mb-0">{{ number_format(collect($estatisticasDistritos)->sum('total_apoiadores')) }}</h3>
                                            <p class="mb-0 text-muted">Total de Apoiadores</p>
                                        </div>
                                    </div>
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