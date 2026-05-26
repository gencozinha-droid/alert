@extends('layouts.app')

@section('title', 'Equipe do Gabinete')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-users text-alert-primary"></i>
                Equipe do Gabinete
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('equipe-gabinete.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Novo Membro
            </x-button>
            <x-button href="{{ route('equipe-gabinete.relatorio') }}" variant="info">
                <i class="fas fa-chart-bar"></i> Relatório
            </x-button>
        </x-slot:actions>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg bg-alert-primary p-4 text-white shadow">
                <p class="text-sm opacity-90">Total de Membros</p>
                <p class="text-2xl font-bold">{{ $estatisticas['total'] ?? 0 }}</p>
                <i class="fas fa-users float-right text-2xl opacity-50"></i>
            </div>
            <div class="rounded-lg bg-green-600 p-4 text-white shadow">
                <p class="text-sm opacity-90">Ativos</p>
                <p class="text-2xl font-bold">{{ $estatisticas['ativos'] ?? 0 }}</p>
                <i class="fas fa-user-check float-right text-2xl opacity-50"></i>
            </div>
            <div class="rounded-lg bg-cyan-600 p-4 text-white shadow">
                <p class="text-sm opacity-90">Salário Médio</p>
                <p class="text-2xl font-bold">R$ {{ number_format($estatisticas['salario_medio'] ?? 0, 2, ',', '.') }}</p>
                <i class="fas fa-dollar-sign float-right text-2xl opacity-50"></i>
            </div>
            <div class="rounded-lg bg-amber-500 p-4 text-white shadow">
                <p class="text-sm opacity-90">Tempo Médio</p>
                <p class="text-2xl font-bold">{{ $estatisticas['tempo_medio'] ?? 0 }} meses</p>
                <i class="fas fa-clock float-right text-2xl opacity-50"></i>
            </div>
        </div>

        <x-card title="Filtros" icon="filter" class="mb-6">
            <form method="GET" action="{{ route('equipe-gabinete.index') }}">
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
                    <x-button href="{{ route('equipe-gabinete.index') }}" variant="secondary"><i class="fas fa-times"></i> Limpar</x-button>
                </div>
            </form>
        </x-card>

        <h4 class="mb-3 flex items-center gap-2 font-semibold text-gray-800">
            <i class="fas fa-list text-alert-primary"></i> Membros da Equipe
        </h4>

        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-3 py-2 font-semibold text-gray-700">Nome</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Telefone</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Função</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Data Admissão</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Salário</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                </tr>
            </x-slot:head>
            @php
                $funcoes = [
                    'assessor' => 'Assessor',
                    'coordenador' => 'Coordenador',
                    'assistente' => 'Assistente',
                    'estagiario' => 'Estagiário',
                    'secretario' => 'Secretário',
                ];
            @endphp
            @forelse($membros as $membro)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center">
                                <i class="fas fa-user-circle text-2xl text-alert-primary"></i>
                            </div>
                            <div>
                                <strong class="text-gray-900">{{ $membro->nome }}</strong>
                                @if($membro->email)
                                    <br><span class="text-sm text-gray-500">{{ $membro->email }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-3 py-2 text-gray-600">{{ $membro->telefone }}</td>
                    <td class="px-3 py-2">
                        <x-badge variant="info">{{ $funcoes[$membro->funcao] ?? $membro->funcao }}</x-badge>
                    </td>
                    <td class="px-3 py-2 text-gray-600">{{ $membro->data_admissao ? $membro->data_admissao->format('d/m/Y') : '-' }}</td>
                    <td class="px-3 py-2 text-gray-600">R$ {{ number_format($membro->salario, 2, ',', '.') }}</td>
                    <td class="px-3 py-2">
                        @if($membro->ativo)
                            <x-badge variant="success">Ativo</x-badge>
                        @else
                            <x-badge variant="secondary">Inativo</x-badge>
                        @endif
                    </td>
                    <td class="px-3 py-2">
                        <div class="flex items-center gap-1">
                            <x-button href="{{ route('equipe-gabinete.show', $membro) }}" variant="info" size="sm" title="Visualizar">
                                <i class="fas fa-eye"></i>
                            </x-button>
                            <x-button href="{{ route('equipe-gabinete.edit', $membro) }}" variant="warning" size="sm" title="Editar">
                                <i class="fas fa-edit"></i>
                            </x-button>
                            <x-confirm-form action="{{ route('equipe-gabinete.destroy', $membro) }}" method="DELETE" message="Tem certeza que deseja excluir este membro?" class="inline">
                                @csrf
                                @method('DELETE')
                                <x-button type="submit" variant="danger" size="sm" title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </x-button>
                            </x-confirm-form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-3 py-8 text-center">
                        <i class="fas fa-users mb-3 text-4xl text-gray-300"></i>
                        <p class="text-gray-500">Nenhum membro encontrado</p>
                        <div class="mt-3">
                            <x-button href="{{ route('equipe-gabinete.create') }}" variant="primary">
                                <i class="fas fa-plus"></i> Adicionar Primeiro Membro
                            </x-button>
                        </div>
                    </td>
                </tr>
            @endforelse
        </x-table>

        @if($membros->hasPages())
            <div class="mt-4 flex justify-center">
                {{ $membros->links() }}
            </div>
        @endif
    </x-card>
</div>
@endsection
