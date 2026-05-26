@extends('layouts.app')

@section('title', 'Grupos de Ações')

@section('content')
@php
    $badge = fn($color) => in_array($color, ['success','secondary','warning','info','danger','primary']) ? $color : 'secondary';
    $categoriaBadge = fn($cat) => match($cat) {
        'saude' => 'danger',
        'educacao' => 'success',
        'assistencia_social' => 'warning',
        default => 'info',
    };
    $statusBadge = fn($st) => match($st) {
        'pendente' => 'warning',
        'em_andamento' => 'info',
        'concluido' => 'success',
        default => 'secondary',
    };
@endphp
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-users-cog text-alert-primary"></i>
                Grupos de Ações
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('grupo-acoes.relatorio') }}" variant="info" size="sm"><i class="fas fa-chart-bar"></i> Relatório</x-button>
            <x-button href="{{ route('grupo-acoes.create') }}" variant="primary" size="sm"><i class="fas fa-plus"></i> Nova Ação</x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success" class="mb-4">{{ session('success') }}</x-alert>
        @endif

        <x-card title="Filtros" icon="filter" class="mb-6">
            <form method="GET" action="{{ route('grupo-acoes.index') }}">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <x-select label="Categoria" name="categoria" >
                            <option value="">Todas as categorias</option>
                            <option value="saude" {{ request('categoria') == 'saude' ? 'selected' : '' }}>Saúde</option>
                            <option value="educacao" {{ request('categoria') == 'educacao' ? 'selected' : '' }}>Educação</option>
                            <option value="somar" {{ request('categoria') == 'somar' ? 'selected' : '' }}>SOMAR</option>
                            <option value="sanemar" {{ request('categoria') == 'sanemar' ? 'selected' : '' }}>SANEMAR</option>
                            <option value="bem_estar_animal" {{ request('categoria') == 'bem_estar_animal' ? 'selected' : '' }}>Bem-Estar Animal</option>
                            <option value="assistencia_social" {{ request('categoria') == 'assistencia_social' ? 'selected' : '' }}>Assistência Social</option>
                            <option value="emprego" {{ request('categoria') == 'emprego' ? 'selected' : '' }}>Emprego</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-3">
                        <x-select label="Status" name="status" >
                            <option value="">Todos os status</option>
                            <option value="pendente" {{ request('status') == 'pendente' ? 'selected' : '' }}>Pendente</option>
                            <option value="em_andamento" {{ request('status') == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                            <option value="concluido" {{ request('status') == 'concluido' ? 'selected' : '' }}>Concluído</option>
                            <option value="cancelado" {{ request('status') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-3">
                        <x-input label="Data Início" name="data_inicio" type="date" :value="request('data_inicio')" />
                    </div>
                    <div class="md:col-span-3">
                        <x-input label="Data Fim" name="data_fim" type="date" :value="request('data_fim')" />
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <x-button type="submit" variant="primary" size="sm"><i class="fas fa-search"></i> Filtrar</x-button>
                    <x-button href="{{ route('grupo-acoes.index') }}" variant="secondary" size="sm"><i class="fas fa-times"></i> Limpar</x-button>
                </div>
            </form>
        </x-card>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['label' => 'Saúde', 'value' => $estatisticas['saude'] ?? 0, 'bg' => 'bg-red-50', 'icon' => 'bg-red-600', 'fa' => 'heartbeat'],
                ['label' => 'Educação', 'value' => $estatisticas['educacao'] ?? 0, 'bg' => 'bg-green-50', 'icon' => 'bg-green-600', 'fa' => 'graduation-cap'],
                ['label' => 'Assistência Social', 'value' => $estatisticas['assistencia_social'] ?? 0, 'bg' => 'bg-amber-50', 'icon' => 'bg-amber-500', 'fa' => 'hands-helping'],
                ['label' => 'Emprego', 'value' => $estatisticas['emprego'] ?? 0, 'bg' => 'bg-cyan-50', 'icon' => 'bg-cyan-600', 'fa' => 'briefcase'],
            ] as $stat)
                <div class="flex items-center gap-3 rounded-lg {{ $stat['bg'] }} p-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg {{ $stat['icon'] }} text-white">
                        <i class="fas fa-{{ $stat['fa'] }}"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600">{{ $stat['label'] }}</p>
                        <p class="text-xl font-bold text-gray-900">{{ number_format($stat['value']) }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <x-card title="Lista de Ações" icon="list">
            @if($grupoAcoes->count() > 0)
                <x-table>
                    <x-slot:head>
                        <tr>
                            <th class="px-3 py-2 font-semibold text-gray-700">Nome</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Categoria</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Subcategoria</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Data Solicitação</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                        </tr>
                    </x-slot:head>
                    @foreach($grupoAcoes as $acao)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2">
                                <span class="font-semibold text-gray-900">{{ $acao->nome }}</span>
                                @if($acao->descricao)
                                    <br><span class="text-xs text-gray-500">{{ Str::limit($acao->descricao, 50) }}</span>
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                <x-badge variant="{{ $badge($categoriaBadge($acao->categoria)) }}">{{ $acao->categoria_label }}</x-badge>
                            </td>
                            <td class="px-3 py-2">
                                @if($acao->subcategoria)
                                    <x-badge variant="secondary">{{ $acao->subcategoria_label }}</x-badge>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                <x-badge variant="{{ $badge($statusBadge($acao->status)) }}">
                                    @if($acao->status == 'pendente') Pendente
                                    @elseif($acao->status == 'em_andamento') Em Andamento
                                    @elseif($acao->status == 'concluido') Concluído
                                    @else {{ ucfirst($acao->status) }}
                                    @endif
                                </x-badge>
                            </td>
                            <td class="px-3 py-2 text-gray-600">
                                {{ $acao->data_solicitacao ? $acao->data_solicitacao->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-3 py-2">
                                @if($acao && $acao->id)
                                    <div class="flex items-center gap-1">
                                        <x-button href="{{ route('grupo-acoes.show', $acao) }}" variant="info" size="sm" title="Ver"><i class="fas fa-eye"></i></x-button>
                                        <x-button href="{{ route('grupo-acoes.edit', $acao) }}" variant="warning" size="sm" title="Editar"><i class="fas fa-edit"></i></x-button>
                                        <x-confirm-form action="{{ route('grupo-acoes.destroy', $acao) }}" method="DELETE" message="Tem certeza que deseja excluir esta ação?">
                                            @csrf
                                            @method('DELETE')
                                            <x-button type="submit" variant="danger" size="sm" title="Excluir"><i class="fas fa-trash"></i></x-button>
                                        </x-confirm-form>
                                    </div>
                                @else
                                    <span class="text-gray-400">Ação inválida</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </x-table>
                @if(method_exists($grupoAcoes, 'hasPages') && $grupoAcoes->hasPages())
                    <div class="mt-4 flex justify-center">{{ $grupoAcoes->links() }}</div>
                @endif
            @else
                <div class="py-8 text-center">
                    <i class="fas fa-users-cog mb-3 text-4xl text-gray-300"></i>
                    <h5 class="font-semibold text-gray-700">Nenhuma ação encontrada</h5>
                    <p class="mb-4 text-gray-500">Clique em "Nova Ação" para começar.</p>
                    <x-button href="{{ route('grupo-acoes.create') }}" variant="primary"><i class="fas fa-plus"></i> Nova Ação</x-button>
                </div>
            @endif
        </x-card>
    </x-card>
</div>
@endsection
