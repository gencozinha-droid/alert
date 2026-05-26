@extends('layouts.app')

@section('title', 'Relatórios Personalizados')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <div>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-chart-pie text-alert-primary"></i>
                    Relatórios Personalizados
                </h3>
                <p class="mt-1 text-sm text-gray-500">Gere relatórios customizados com múltiplas fontes de dados</p>
            </div>
        </x-slot:header>

        <x-card title="Filtros Avançados" icon="filter">
            <form method="POST" action="{{ route('relatorios-personalizados.gerar') }}">
                @csrf
                <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <p class="mb-3 text-sm font-semibold text-gray-700">Fontes de Dados</p>
                        <div class="space-y-2">
                            <label class="flex cursor-pointer items-center gap-2">
                                <input class="h-4 w-4 rounded border-gray-300 text-alert-primary focus:ring-alert-primary" type="checkbox" name="fontes[]" value="processos" id="fonte_processos">
                                <span class="text-sm text-gray-700">Processos</span>
                            </label>
                            <label class="flex cursor-pointer items-center gap-2">
                                <input class="h-4 w-4 rounded border-gray-300 text-alert-primary focus:ring-alert-primary" type="checkbox" name="fontes[]" value="apoiadores" id="fonte_apoiadores">
                                <span class="text-sm text-gray-700">Apoiadores</span>
                            </label>
                            <label class="flex cursor-pointer items-center gap-2">
                                <input class="h-4 w-4 rounded border-gray-300 text-alert-primary focus:ring-alert-primary" type="checkbox" name="fontes[]" value="reclamacoes" id="fonte_reclamacoes">
                                <span class="text-sm text-gray-700">Reclamações</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <p class="mb-3 text-sm font-semibold text-gray-700">Período</p>
                        <div class="grid grid-cols-2 gap-3">
                            <x-input name="periodo_inicio" type="date" placeholder="Data Início" />
                            <x-input name="periodo_fim" type="date" placeholder="Data Fim" />
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    <x-button type="submit" variant="primary">
                        <i class="fas fa-search"></i> Gerar Relatório
                    </x-button>
                    <x-button type="button" variant="success">
                        <i class="fas fa-file-excel"></i> Exportar Excel
                    </x-button>
                    <x-button type="button" variant="danger">
                        <i class="fas fa-file-pdf"></i> Exportar PDF
                    </x-button>
                </div>
            </form>
        </x-card>
    </x-card>
</div>
@endsection
