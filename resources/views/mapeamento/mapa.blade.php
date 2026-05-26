@extends('layouts.app')

@section('title', 'Mapa Eleitoral - ALERT')
@section('page-title', 'Mapa Eleitoral')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-map text-alert-primary"></i>
                Mapa Eleitoral - Maricá
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('mapeamento.index') }}" variant="secondary" size="sm">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        <div class="mb-5 rounded-lg bg-white p-4 shadow-sm ring-1 ring-gray-200">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 text-center">
                <div>
                    <h6 class="text-sm font-medium text-blue-600">Total de Bairros</h6>
                    <h4 class="text-2xl font-bold text-gray-900">{{ count($dadosMapa) }}</h4>
                </div>
                <div>
                    <h6 class="text-sm font-medium text-green-600">Apoiadores Ativos</h6>
                    <h4 class="text-2xl font-bold text-gray-900">{{ $dadosMapa->sum('apoiadores') }}</h4>
                </div>
                <div>
                    <h6 class="text-sm font-medium text-cyan-600">Meta Total</h6>
                    <h4 class="text-2xl font-bold text-gray-900">{{ $dadosMapa->sum('meta') }}</h4>
                </div>
                <div>
                    <h6 class="text-sm font-medium text-amber-500">Progresso Geral</h6>
                    <h4 class="text-2xl font-bold text-gray-900">{{ $dadosMapa->avg('progresso') > 0 ? number_format($dadosMapa->avg('progresso'), 1) : 0 }}%</h4>
                </div>
            </div>
        </div>

        @php
            $detailBase = rtrim(url('/mapeamento/bairro'), '/');
        @endphp
        <div
            id="map"
            class="h-[600px] w-full rounded-lg"
            x-data="leafletMap('map', @js([
                'center' => [-22.9187, -42.8186],
                'zoom'   => 12,
                'bairros' => $dadosMapa->toArray(),
                'detailBaseUrl' => $detailBase,
            ]))"
            x-init="init()"
        ></div>

        <div class="mt-4 rounded-lg bg-white p-4 shadow-sm ring-1 ring-gray-200">
            <h6 class="mb-3 text-sm font-semibold text-gray-700">Legenda de Densidade:</h6>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex items-center gap-2">
                    <div class="h-5 w-5 shrink-0 rounded bg-green-600"></div>
                    <span class="text-sm text-gray-600">Alta (≥10%)</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="h-5 w-5 shrink-0 rounded bg-amber-500"></div>
                    <span class="text-sm text-gray-600">Média (5-9%)</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="h-5 w-5 shrink-0 rounded bg-orange-500"></div>
                    <span class="text-sm text-gray-600">Baixa (1-4%)</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="h-5 w-5 shrink-0 rounded bg-red-600"></div>
                    <span class="text-sm text-gray-600">Sem apoiadores</span>
                </div>
            </div>
        </div>
    </x-card>
</div>
@endsection
