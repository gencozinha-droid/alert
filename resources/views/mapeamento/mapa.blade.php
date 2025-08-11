@extends('layouts.app')

@section('title', 'Mapa Eleitoral - ALERT')
@section('page-title', 'Mapa Eleitoral')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map {
        height: 600px;
        width: 100%;
        border-radius: 10px;
    }
    
    .legend {
        background: white;
        padding: 10px;
        border-radius: 5px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        margin-bottom: 5px;
    }
    
    .legend-color {
        width: 20px;
        height: 20px;
        margin-right: 10px;
        border-radius: 3px;
    }
    
    .info-panel {
        background: white;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-map me-2"></i>
                    Mapa Eleitoral - Maricá
                </h5>
                <div>
                    <a href="{{ route('mapeamento.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Voltar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Painel de Informações -->
                <div class="info-panel">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-primary">Total de Bairros</h6>
                                <h4>{{ count($dadosMapa) }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-success">Apoiadores Ativos</h6>
                                <h4>{{ $dadosMapa->sum('apoiadores') }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-info">Meta Total</h6>
                                <h4>{{ $dadosMapa->sum('meta') }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-warning">Progresso Geral</h6>
                                <h4>{{ $dadosMapa->avg('progresso') > 0 ? number_format($dadosMapa->avg('progresso'), 1) : 0 }}%</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mapa -->
                <div id="map"></div>
                
                <!-- Legenda -->
                <div class="legend mt-3">
                    <h6 class="mb-3">Legenda de Densidade:</h6>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #28a745;"></div>
                                <span>Alta (≥10%)</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #ffc107;"></div>
                                <span>Média (5-9%)</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #fd7e14;"></div>
                                <span>Baixa (1-4%)</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #dc3545;"></div>
                                <span>Sem apoiadores</span>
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
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Coordenadas centrais de Maricá
    const maricaCenter = [-22.9187, -42.8186];
    
    // Inicializar mapa
    const map = L.map('map').setView(maricaCenter, 12);
    
    // Adicionar tile layer (OpenStreetMap)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    // Dados dos bairros
    const bairros = @json($dadosMapa);
    
    // Adicionar marcadores para cada bairro
    bairros.forEach(function(bairro) {
        if (bairro.coordenadas && bairro.coordenadas.lat && bairro.coordenadas.lng) {
            const marker = L.circleMarker([bairro.coordenadas.lat, bairro.coordenadas.lng], {
                radius: Math.max(8, Math.min(20, bairro.apoiadores * 2)),
                fillColor: bairro.cor,
                color: '#fff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.8
            }).addTo(map);
            
            // Popup com informações do bairro
            const popupContent = `
                <div style="min-width: 200px;">
                    <h6><strong>${bairro.nome}</strong></h6>
                    <hr>
                    <p><strong>Habitantes:</strong> ${bairro.habitantes.toLocaleString()}</p>
                    <p><strong>Apoiadores:</strong> ${bairro.apoiadores}</p>
                    <p><strong>Meta:</strong> ${bairro.meta}</p>
                    <p><strong>Progresso:</strong> ${bairro.progresso.toFixed(1)}%</p>
                    <p><strong>Densidade:</strong> ${bairro.densidade.toFixed(1)}%</p>
                    <hr>
                    <a href="{{ route('mapeamento.bairro', '') }}/${bairro.id}" class="btn btn-sm btn-primary">
                        Ver Detalhes
                    </a>
                </div>
            `;
            
            marker.bindPopup(popupContent);
        }
    });
    
    // Destacar bairro específico se passado na URL
    const urlParams = new URLSearchParams(window.location.search);
    const bairroId = urlParams.get('bairro');
    
    if (bairroId) {
        const bairro = bairros.find(b => b.id == bairroId);
        if (bairro && bairro.coordenadas) {
            map.setView([bairro.coordenadas.lat, bairro.coordenadas.lng], 15);
            
            // Destacar o marcador
            const marker = L.circleMarker([bairro.coordenadas.lat, bairro.coordenadas.lng], {
                radius: 25,
                fillColor: bairro.cor,
                color: '#000',
                weight: 3,
                opacity: 1,
                fillOpacity: 0.9
            }).addTo(map);
            
            // Abrir popup automaticamente
            const popupContent = `
                <div style="min-width: 200px;">
                    <h6><strong>${bairro.nome}</strong></h6>
                    <hr>
                    <p><strong>Habitantes:</strong> ${bairro.habitantes.toLocaleString()}</p>
                    <p><strong>Apoiadores:</strong> ${bairro.apoiadores}</p>
                    <p><strong>Meta:</strong> ${bairro.meta}</p>
                    <p><strong>Progresso:</strong> ${bairro.progresso.toFixed(1)}%</p>
                    <p><strong>Densidade:</strong> ${bairro.densidade.toFixed(1)}%</p>
                    <hr>
                    <a href="{{ route('mapeamento.bairro', '') }}/${bairro.id}" class="btn btn-sm btn-primary">
                        Ver Detalhes
                    </a>
                </div>
            `;
            
            marker.bindPopup(popupContent).openPopup();
        }
    }
});
</script>
@endpush 