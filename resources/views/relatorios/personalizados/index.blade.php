@extends('layouts.app')

@section('title', 'Relatórios Personalizados')

@section('content')
@php
    $selectClass = 'w-full rounded border border-gray-300 p-2 text-sm shadow-sm focus:border-alert-primary focus:outline-none focus:ring-2 focus:ring-alert-primary/20';
@endphp
<div class="mx-auto max-w-7xl p-4" x-data="relatoriosPersonalizados({
    gerarUrl: @js(url('/relatorios-personalizados/gerar')),
    estatisticasUrl: @js(url('/relatorios-personalizados/estatisticas-gerais')),
    exportarUrl: @js(url('/relatorios-personalizados/exportar')),
    csrfToken: @js(csrf_token()),
})">
    <x-card>
        <x-slot:header>
            <div>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-chart-line text-alert-primary"></i>
                    Relatórios Personalizados
                </h3>
                <p class="mt-1 text-sm text-gray-500">Gere relatórios customizados combinando dados de múltiplos módulos</p>
            </div>
        </x-slot:header>
        <x-slot:actions>
            <x-button type="button" variant="secondary" @click="carregarEstatisticas()" x-bind:disabled="loading">
                <i class="fas fa-chart-bar"></i> Estatísticas Gerais
            </x-button>
        </x-slot:actions>

        <x-card title="Configurar Relatório" icon="filter" class="mb-6">
            <form id="relatorioForm">
                @csrf

                <div class="mb-6">
                    <p class="mb-3 flex items-center gap-2 text-sm font-semibold text-gray-700">
                        <i class="fas fa-database text-alert-primary"></i>
                        Fontes de Dados *
                    </p>
                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach($fontes as $key => $label)
                            <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-200 p-3 hover:bg-gray-50">
                                <input class="fonte-checkbox h-4 w-4 rounded border-gray-300 text-alert-primary focus:ring-alert-primary" type="checkbox"
                                       name="fontes[]" value="{{ $key }}" id="fonte_{{ $key }}">
                                <span class="text-sm text-gray-700">
                                    <i class="fas fa-database text-gray-400"></i>
                                    {{ $label }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <p class="mb-2 text-sm font-medium text-gray-700">Período de Criação</p>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="date" name="periodo_inicio" class="{{ $selectClass }}" placeholder="De">
                            <input type="date" name="periodo_fim" class="{{ $selectClass }}" placeholder="Até">
                        </div>
                    </div>
                    <div class="md:col-span-3">
                        <label class="mb-2 block text-sm font-medium text-gray-700">Bairros</label>
                        <select name="bairros[]" class="{{ $selectClass }}" multiple data-placeholder="Selecione os bairros">
                            @foreach($bairros as $bairro)
                                <option value="{{ $bairro }}">{{ $bairro }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="mb-2 block text-sm font-medium text-gray-700">Status</label>
                        <select name="status[]" class="{{ $selectClass }}" multiple data-placeholder="Selecione os status">
                            @foreach($status as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="mb-2 block text-sm font-medium text-gray-700">Fases</label>
                        <select name="fases[]" class="{{ $selectClass }}" multiple data-placeholder="Selecione as fases">
                            @foreach($fases as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-4">
                        <label class="mb-2 block text-sm font-medium text-gray-700">Apoiadores</label>
                        <select name="apoiadores[]" class="{{ $selectClass }}" multiple data-placeholder="Selecione os apoiadores">
                            @foreach($apoiadores as $apoiador)
                                <option value="{{ $apoiador->id }}">{{ $apoiador->nome }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-4">
                        <x-input label="Busca" name="busca" placeholder="Buscar por título, descrição, bairro..." />
                    </div>
                    <div class="md:col-span-4">
                        <x-select label="Limite de Registros" name="limite" >
                            <option value="100">100 registros</option>
                            <option value="500">500 registros</option>
                            <option value="1000" selected>1000 registros</option>
                            <option value="5000">5000 registros</option>
                            <option value="10000">10000 registros</option>
                        </x-select>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-2">
                    <x-button type="button" variant="primary" @click="gerarRelatorio('preview')" x-bind:disabled="loading">
                        <i class="fas fa-eye"></i> Visualizar
                    </x-button>
                    <x-button type="button" variant="success" @click="gerarRelatorio('excel')" x-bind:disabled="loading">
                        <i class="fas fa-file-excel"></i> Exportar Excel
                    </x-button>
                    <x-button type="button" variant="danger" @click="gerarRelatorio('pdf')" x-bind:disabled="loading">
                        <i class="fas fa-file-pdf"></i> Exportar PDF
                    </x-button>
                    <x-button type="button" variant="info" @click="gerarRelatorio('grafico')" x-bind:disabled="loading">
                        <i class="fas fa-chart-pie"></i> Gráficos
                    </x-button>
                    <x-button type="button" variant="secondary" @click="limparFiltros()">
                        <i class="fas fa-times"></i> Limpar
                    </x-button>
                </div>
            </form>
        </x-card>

        <div id="resultados" class="mb-6 hidden">
            <x-card>
                <x-slot:header>
                    <h5 class="flex items-center gap-2 font-semibold text-gray-800">
                        <i class="fas fa-table text-alert-primary"></i>
                        Resultados do Relatório
                    </h5>
                </x-slot:header>
                <x-slot:actions>
                    <x-badge variant="primary" id="totalRegistros">0 registros</x-badge>
                    <x-button type="button" variant="secondary" size="sm" @click="exportarResultados()">
                        <i class="fas fa-download"></i> Exportar
                    </x-button>
                </x-slot:actions>

                <div id="estatisticasRapidas" class="mb-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6"></div>

                <div class="overflow-x-auto">
                    <table id="tabelaResultados" class="w-full min-w-full divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 font-semibold text-gray-700">ID</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Fonte</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Tipo</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Fase</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Bairro</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Responsável</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Criado em</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Progresso</th>
                            </tr>
                        </thead>
                        <tbody id="tabelaBody" class="divide-y divide-gray-200 bg-white"></tbody>
                    </table>
                </div>
            </x-card>
        </div>

        <div id="graficos" class="hidden">
            <x-card title="Visualizações Gráficas" icon="chart-pie">
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <canvas id="graficoStatus" height="200"></canvas>
                    <canvas id="graficoBairros" height="200"></canvas>
                    <canvas id="graficoFontes" height="200"></canvas>
                    <canvas id="graficoFases" height="200"></canvas>
                </div>
            </x-card>
        </div>
    </x-card>
</div>

<x-modal name="estatisticas-gerais" title="Estatísticas Gerais do Sistema" maxWidth="2xl">
    <div id="estatisticasModalBody"></div>
</x-modal>
@endsection
