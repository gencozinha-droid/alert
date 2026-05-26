@extends('layouts.app')

@section('title', 'Relatório da Equipe')

@section('content')
<div class="mx-auto max-w-7xl p-4 print:p-0">
    <x-card class="print:shadow-none">
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-chart-bar text-alert-primary"></i>
                Relatório da Equipe
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <div class="flex gap-2 print:hidden">
                <x-button href="{{ route('equipe-gabinete.index') }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
                <x-button type="button" variant="primary" @click="print()">
                    <i class="fas fa-print"></i> Imprimir
                </x-button>
            </div>
        </x-slot:actions>

        <x-card title="Filtros" icon="filter" class="mb-6 print:hidden">
            <form method="GET" action="{{ route('equipe-gabinete.relatorio') }}">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <x-select label="Função" name="funcao" >
                            <option value="">Todas as funções</option>
                            <option value="assessor" {{ request('funcao') == 'assessor' ? 'selected' : '' }}>Assessor</option>
                            <option value="coordenador" {{ request('funcao') == 'coordenador' ? 'selected' : '' }}>Coordenador</option>
                            <option value="assistente" {{ request('funcao') == 'assistente' ? 'selected' : '' }}>Assistente</option>
                            <option value="estagiario" {{ request('funcao') == 'estagiario' ? 'selected' : '' }}>Estagiário</option>
                            <option value="secretario" {{ request('funcao') == 'secretario' ? 'selected' : '' }}>Secretário</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-3">
                        <x-select label="Status" name="status" >
                            <option value="">Todos os status</option>
                            <option value="ativo" {{ request('status') == 'ativo' ? 'selected' : '' }}>Ativo</option>
                            <option value="inativo" {{ request('status') == 'inativo' ? 'selected' : '' }}>Inativo</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-3">
                        <x-input label="Data Admissão Início" name="data_inicio" type="date" :value="request('data_inicio')" />
                    </div>
                    <div class="md:col-span-3">
                        <x-input label="Data Admissão Fim" name="data_fim" type="date" :value="request('data_fim')" />
                    </div>
                </div>
                <div class="mt-2 flex flex-wrap gap-2">
                    <x-button type="submit" variant="primary"><i class="fas fa-search"></i> Filtrar</x-button>
                    <x-button href="{{ route('equipe-gabinete.relatorio') }}" variant="secondary"><i class="fas fa-times"></i> Limpar</x-button>
                </div>
            </form>
        </x-card>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg bg-alert-primary p-4 text-white shadow">
                <p class="text-sm opacity-90">Total de Membros</p>
                <p class="text-2xl font-bold">{{ $estatisticas['total'] ?? 0 }}</p>
            </div>
            <div class="rounded-lg bg-green-600 p-4 text-white shadow">
                <p class="text-sm opacity-90">Ativos</p>
                <p class="text-2xl font-bold">{{ $estatisticas['ativos'] ?? 0 }}</p>
            </div>
            <div class="rounded-lg bg-cyan-600 p-4 text-white shadow">
                <p class="text-sm opacity-90">Salário Médio</p>
                <p class="text-2xl font-bold">R$ {{ number_format($estatisticas['salario_medio'] ?? 0, 2, ',', '.') }}</p>
            </div>
            <div class="rounded-lg bg-amber-500 p-4 text-white shadow">
                <p class="text-sm opacity-90">Tempo Médio</p>
                <p class="text-2xl font-bold">{{ $estatisticas['tempo_medio'] ?? 0 }} meses</p>
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2">
            <x-card title="Distribuição por Função" icon="chart-pie">
                <canvas id="chartFuncoes" height="200"
                    x-data="chartWidget('chartFuncoes', 'pie',
                        @js(['labels' => ['Assessor', 'Coordenador', 'Assistente', 'Estagiário', 'Secretário'], 'datasets' => [['data' => [3, 2, 5, 2, 1], 'backgroundColor' => ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF']]]]),
                        { responsive: true, plugins: { legend: { position: 'bottom' } } }
                    )"
                ></canvas>
            </x-card>
            <x-card title="Salários por Função" icon="chart-bar">
                <canvas id="chartSalarios" height="200"
                    x-data="chartWidget('chartSalarios', 'bar',
                        @js(['labels' => ['Assessor', 'Coordenador', 'Assistente', 'Estagiário', 'Secretário'], 'datasets' => [['label' => 'Salário Médio (R$)', 'data' => [3500, 4200, 2800, 1500, 3200], 'backgroundColor' => ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF']]]]),
                        { responsive: true, scales: { y: { beginAtZero: true } } }
                    )"
                ></canvas>
            </x-card>
        </div>

        <x-card title="Lista de Membros" icon="table" class="mb-6">
            @php
                $funcoes = [
                    'assessor' => 'Assessor',
                    'coordenador' => 'Coordenador',
                    'assistente' => 'Assistente',
                    'estagiario' => 'Estagiário',
                    'secretario' => 'Secretário',
                ];
            @endphp
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">Nome</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Função</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Data Admissão</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Salário</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Tempo na Equipe</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                        <th class="px-3 py-2 font-semibold text-gray-700 print:hidden">Ações</th>
                    </tr>
                </x-slot:head>
                @forelse($membros as $membro)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2">
                            <strong class="text-gray-900">{{ $membro->nome }}</strong>
                            @if($membro->email)
                                <br><span class="text-sm text-gray-500">{{ $membro->email }}</span>
                            @endif
                        </td>
                        <td class="px-3 py-2"><x-badge variant="info">{{ $funcoes[$membro->funcao] ?? $membro->funcao }}</x-badge></td>
                        <td class="px-3 py-2 text-gray-600">{{ $membro->data_admissao ? $membro->data_admissao->format('d/m/Y') : '-' }}</td>
                        <td class="px-3 py-2 text-gray-600">R$ {{ number_format($membro->salario, 2, ',', '.') }}</td>
                        <td class="px-3 py-2 text-gray-600">{{ $membro->tempo_equipe }}</td>
                        <td class="px-3 py-2">
                            @if($membro->ativo)
                                <x-badge variant="success">Ativo</x-badge>
                            @else
                                <x-badge variant="secondary">Inativo</x-badge>
                            @endif
                        </td>
                        <td class="px-3 py-2 print:hidden">
                            <div class="flex gap-1">
                                <x-button href="{{ route('equipe-gabinete.show', $membro) }}" variant="info" size="sm"><i class="fas fa-eye"></i></x-button>
                                <x-button href="{{ route('equipe-gabinete.edit', $membro) }}" variant="warning" size="sm"><i class="fas fa-edit"></i></x-button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-3 py-4 text-center text-gray-500">Nenhum membro encontrado</td></tr>
                @endforelse
            </x-table>
            @if($membros->hasPages())
                <div class="mt-4 flex justify-center print:hidden">{{ $membros->links() }}</div>
            @endif
        </x-card>

        <x-card title="Resumo Financeiro" icon="calculator">
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                <div class="text-center">
                    <p class="text-2xl font-bold text-alert-primary">R$ {{ number_format($resumo_financeiro['total_folha'] ?? 0, 2, ',', '.') }}</p>
                    <p class="text-sm text-gray-500">Total da Folha</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-green-600">R$ {{ number_format($resumo_financeiro['maior_salario'] ?? 0, 2, ',', '.') }}</p>
                    <p class="text-sm text-gray-500">Maior Salário</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-cyan-600">R$ {{ number_format($resumo_financeiro['menor_salario'] ?? 0, 2, ',', '.') }}</p>
                    <p class="text-sm text-gray-500">Menor Salário</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-amber-500">{{ $resumo_financeiro['membros_ativos'] ?? 0 }}</p>
                    <p class="text-sm text-gray-500">Membros Ativos</p>
                </div>
            </div>
        </x-card>
    </x-card>
</div>

@endsection
