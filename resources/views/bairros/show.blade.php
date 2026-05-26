@extends('layouts.app')

@section('title', 'Detalhes do Bairro')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-map-marker-alt text-alert-primary"></i>
                {{ $bairro->nome }}
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('bairros.edit', $bairro) }}" variant="warning">
                <i class="fas fa-edit"></i> Editar
            </x-button>
            <x-button href="{{ route('bairros.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success">{{ session('success') }}</x-alert>
        @endif

        <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
            <div class="md:col-span-6">
                <h5 class="mb-4 text-base font-semibold text-gray-800">Informações do Bairro</h5>
                <dl class="space-y-3 text-sm">
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Nome:</dt>
                        <dd class="text-gray-600">{{ $bairro->nome }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Distrito:</dt>
                        <dd class="text-gray-600">{{ $bairro->distrito->nome ?? 'N/A' }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Descrição:</dt>
                        <dd class="text-gray-600">{{ $bairro->descricao ?? 'Sem descrição' }}</dd>
                    </div>
                    <div class="flex items-center gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Status:</dt>
                        <dd>
                            @if($bairro->ativo)
                                <x-badge variant="success">Ativo</x-badge>
                            @else
                                <x-badge variant="secondary">Inativo</x-badge>
                            @endif
                        </dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Criado em:</dt>
                        <dd class="text-gray-600">{{ $bairro->created_at->format('d/m/Y H:i:s') }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Última atualização:</dt>
                        <dd class="text-gray-600">{{ $bairro->updated_at->format('d/m/Y H:i:s') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="md:col-span-6">
                <h5 class="mb-4 text-base font-semibold text-gray-800">Estatísticas</h5>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex items-center gap-3 rounded-lg bg-blue-50 p-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-600 text-white">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600">Total de Apoiadores</p>
                            <p class="text-xl font-bold text-gray-900">{{ $estatisticas['total_apoiadores'] }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 rounded-lg bg-green-50 p-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-green-600 text-white">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600">Apoiadores Ativos</p>
                            <p class="text-xl font-bold text-gray-900">{{ $estatisticas['apoiadores_ativos'] }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 rounded-lg bg-amber-50 p-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-amber-500 text-white">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600">Total de Reclamações</p>
                            <p class="text-xl font-bold text-gray-900">{{ $estatisticas['total_reclamacoes'] }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 rounded-lg bg-cyan-50 p-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-cyan-600 text-white">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600">Reclamações Resolvidas</p>
                            <p class="text-xl font-bold text-gray-900">{{ $estatisticas['reclamacoes_resolvidas'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-12">
            <div class="md:col-span-6">
                <x-card title="Apoiadores ({{ $bairro->apoiadores->count() }})" icon="users">
                    @if($bairro->apoiadores->count() > 0)
                        <x-table>
                            <x-slot:head>
                                <tr>
                                    <th class="px-3 py-2 font-semibold text-gray-700">Nome</th>
                                    <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                                    <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                                </tr>
                            </x-slot:head>
                            @foreach($bairro->apoiadores->take(5) as $apoiador)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2">{{ $apoiador->nome }}</td>
                                    <td class="px-3 py-2">
                                        @if($apoiador->ativo)
                                            <x-badge variant="success">Ativo</x-badge>
                                        @else
                                            <x-badge variant="secondary">Inativo</x-badge>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        <x-button href="{{ route('apoiadores.show', $apoiador) }}" variant="info" size="sm">
                                            <i class="fas fa-eye"></i>
                                        </x-button>
                                    </td>
                                </tr>
                            @endforeach
                        </x-table>
                        @if($bairro->apoiadores->count() > 5)
                            <div class="mt-3 text-center">
                                <x-button href="{{ route('apoiadores.index', ['bairro_id' => $bairro->id]) }}" variant="outline-primary" size="sm">
                                    Ver todos os apoiadores
                                </x-button>
                            </div>
                        @endif
                    @else
                        <x-alert variant="info">
                            <i class="fas fa-info-circle"></i>
                            Nenhum apoiador registrado neste bairro.
                        </x-alert>
                    @endif
                </x-card>
            </div>

            <div class="md:col-span-6">
                <x-card title="Reclamações ({{ $bairro->reclamacoes->count() }})" icon="exclamation-circle">
                    @if($bairro->reclamacoes->count() > 0)
                        <x-table>
                            <x-slot:head>
                                <tr>
                                    <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                                    <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                                    <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                                </tr>
                            </x-slot:head>
                            @foreach($bairro->reclamacoes->take(5) as $reclamacao)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2">{{ Str::limit($reclamacao->titulo, 30) }}</td>
                                    <td class="px-3 py-2">
                                        @if($reclamacao->status == 'pendente')
                                            <x-badge variant="warning">Pendente</x-badge>
                                        @elseif($reclamacao->status == 'em_andamento')
                                            <x-badge variant="info">Em Andamento</x-badge>
                                        @elseif($reclamacao->status == 'resolvida')
                                            <x-badge variant="success">Resolvida</x-badge>
                                        @else
                                            <x-badge variant="secondary">{{ $reclamacao->status }}</x-badge>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        <x-button href="{{ route('reclamacoes.show', $reclamacao) }}" variant="info" size="sm">
                                            <i class="fas fa-eye"></i>
                                        </x-button>
                                    </td>
                                </tr>
                            @endforeach
                        </x-table>
                        @if($bairro->reclamacoes->count() > 5)
                            <div class="mt-3 text-center">
                                <x-button href="{{ route('reclamacoes.index', ['bairro_id' => $bairro->id]) }}" variant="outline-primary" size="sm">
                                    Ver todas as reclamações
                                </x-button>
                            </div>
                        @endif
                    @else
                        <x-alert variant="info">
                            <i class="fas fa-info-circle"></i>
                            Nenhuma reclamação registrada neste bairro.
                        </x-alert>
                    @endif
                </x-card>
            </div>
        </div>
    </x-card>
</div>
@endsection
