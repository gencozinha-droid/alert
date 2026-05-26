@extends('layouts.app')

@section('title', 'Distritos de Maricá - ALERT')
@section('page-title', 'Distritos de Maricá')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-map-marked-alt text-alert-primary"></i>
                Distritos de Maricá/RJ
            </h3>
        </x-slot:header>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-12 lg:grid-cols-4">
            @foreach($distritos as $nomeDistrito => $bairros)
                @php
                    $estatisticas = $estatisticasDistritos[$nomeDistrito];
                    $distritoSlug = urlencode($nomeDistrito);
                @endphp

                <div class="md:col-span-6 lg:col-span-3">
                    <x-card class="h-full border-t-4 border-alert-primary" title="{{ $nomeDistrito }}" icon="building">
                        <div class="grid grid-cols-2 gap-4 text-center">
                            <div>
                                <h4 class="mb-0 text-2xl font-bold text-alert-primary">{{ $estatisticas['total_bairros'] }}</h4>
                                <p class="text-xs text-gray-500">Bairros</p>
                            </div>
                            <div>
                                <h4 class="mb-0 text-2xl font-bold text-green-600">{{ number_format($estatisticas['total_habitantes']) }}</h4>
                                <p class="text-xs text-gray-500">Habitantes</p>
                            </div>
                            <div>
                                <h4 class="mb-0 text-2xl font-bold text-cyan-600">{{ number_format($estatisticas['total_apoiadores']) }}</h4>
                                <p class="text-xs text-gray-500">Apoiadores</p>
                            </div>
                            <div>
                                <h4 class="mb-0 text-2xl font-bold text-amber-500">{{ number_format($estatisticas['densidade'], 1) }}%</h4>
                                <p class="text-xs text-gray-500">Densidade</p>
                            </div>
                        </div>

                        <hr class="my-4 border-gray-200">

                        <div class="mb-4">
                            <h6 class="mb-2 text-sm font-medium text-gray-500">Bairros do Distrito:</h6>
                            <div class="grid grid-cols-2 gap-1">
                                @foreach($bairros->take(6) as $bairro)
                                    <p class="text-xs text-gray-500">{{ $bairro->nome }}</p>
                                @endforeach
                                @if($bairros->count() > 6)
                                    <p class="col-span-2 text-xs text-gray-500">+{{ $bairros->count() - 6 }} mais...</p>
                                @endif
                            </div>
                        </div>

                        <div class="text-center">
                            <x-button href="{{ route('distritos.show', $distritoSlug) }}" variant="primary" size="sm">
                                <i class="fas fa-eye"></i> Ver Detalhes
                            </x-button>
                        </div>
                    </x-card>
                </div>
            @endforeach
        </div>

        <x-card class="mt-6 bg-gray-50">
            <x-slot:header>
                <h4 class="flex items-center gap-2 text-base font-semibold text-gray-800">
                    <i class="fas fa-chart-pie text-alert-primary"></i>
                    Resumo Geral dos Distritos
                </h4>
            </x-slot:header>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 text-center">
                <div>
                    <h3 class="mb-0 text-3xl font-bold text-alert-primary">{{ count($distritos) }}</h3>
                    <p class="mb-0 text-gray-500">Total de Distritos</p>
                </div>
                <div>
                    <h3 class="mb-0 text-3xl font-bold text-green-600">{{ collect($estatisticasDistritos)->sum('total_bairros') }}</h3>
                    <p class="mb-0 text-gray-500">Total de Bairros</p>
                </div>
                <div>
                    <h3 class="mb-0 text-3xl font-bold text-cyan-600">{{ number_format(collect($estatisticasDistritos)->sum('total_habitantes')) }}</h3>
                    <p class="mb-0 text-gray-500">Total de Habitantes</p>
                </div>
                <div>
                    <h3 class="mb-0 text-3xl font-bold text-amber-500">{{ number_format(collect($estatisticasDistritos)->sum('total_apoiadores')) }}</h3>
                    <p class="mb-0 text-gray-500">Total de Apoiadores</p>
                </div>
            </div>
        </x-card>
    </x-card>
</div>
@endsection
