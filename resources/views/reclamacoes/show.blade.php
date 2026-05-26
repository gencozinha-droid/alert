@extends('layouts.app')

@section('title', 'Detalhes da Reclamação - ALERT')
@section('page-title', 'Detalhes da Reclamação')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-exclamation-triangle text-alert-primary"></i>
                Reclamação #{{ $reclamacao->id }} - {{ $reclamacao->titulo }}
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('reclamacoes.edit', $reclamacao) }}" variant="warning" size="sm">
                <i class="fas fa-edit"></i> Editar
            </x-button>
            <x-button href="{{ route('reclamacoes.index') }}" variant="secondary" size="sm">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
            <div class="md:col-span-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
                    <div class="md:col-span-6">
                        <h6 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">Informações da Reclamação</h6>
                        <dl class="space-y-3 text-sm">
                            <div class="flex gap-4">
                                <dt class="w-28 font-semibold text-gray-700">ID:</dt>
                                <dd><x-badge variant="secondary">#{{ $reclamacao->id }}</x-badge></dd>
                            </div>
                            <div class="flex gap-4">
                                <dt class="w-28 font-semibold text-gray-700">Título:</dt>
                                <dd class="text-gray-600">{{ $reclamacao->titulo }}</dd>
                            </div>
                            <div class="flex items-center gap-4">
                                <dt class="w-28 font-semibold text-gray-700">Categoria:</dt>
                                <dd>
                                    @switch($reclamacao->categoria)
                                        @case('infraestrutura') <x-badge variant="primary">Infraestrutura</x-badge> @break
                                        @case('saude') <x-badge variant="danger">Saúde</x-badge> @break
                                        @case('educacao') <x-badge variant="info">Educação</x-badge> @break
                                        @case('seguranca') <x-badge variant="secondary">Segurança</x-badge> @break
                                        @case('transporte') <x-badge variant="warning">Transporte</x-badge> @break
                                        @case('meio_ambiente') <x-badge variant="success">Meio Ambiente</x-badge> @break
                                        @default <x-badge variant="secondary">{{ ucfirst($reclamacao->categoria) }}</x-badge>
                                    @endswitch
                                </dd>
                            </div>
                            <div class="flex items-center gap-4">
                                <dt class="w-28 font-semibold text-gray-700">Status:</dt>
                                <dd>
                                    @switch($reclamacao->status)
                                        @case('pendente') <x-badge variant="warning">Pendente</x-badge> @break
                                        @case('em_andamento') <x-badge variant="info">Em Andamento</x-badge> @break
                                        @case('resolvido') <x-badge variant="success">Resolvido</x-badge> @break
                                        @case('cancelado') <x-badge variant="secondary">Cancelado</x-badge> @break
                                        @default <x-badge variant="secondary">{{ ucfirst($reclamacao->status) }}</x-badge>
                                    @endswitch
                                </dd>
                            </div>
                            <div class="flex items-center gap-4">
                                <dt class="w-28 font-semibold text-gray-700">Prioridade:</dt>
                                <dd>
                                    @switch($reclamacao->prioridade)
                                        @case('baixa') <x-badge variant="success">Baixa</x-badge> @break
                                        @case('media') <x-badge variant="warning">Média</x-badge> @break
                                        @case('alta') <x-badge variant="danger">Alta</x-badge> @break
                                        @case('urgente') <x-badge variant="secondary">Urgente</x-badge> @break
                                    @endswitch
                                </dd>
                            </div>
                            @if($reclamacao->local)
                            <div class="flex gap-4">
                                <dt class="w-28 font-semibold text-gray-700">Local:</dt>
                                <dd class="text-gray-600">{{ $reclamacao->local }}</dd>
                            </div>
                            @endif
                            <div class="flex gap-4">
                                <dt class="w-28 font-semibold text-gray-700">Data:</dt>
                                <dd class="text-gray-600">{{ $reclamacao->created_at->format('d/m/Y H:i') }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="md:col-span-6">
                        <h6 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">Informações do Apoiador</h6>
                        <dl class="space-y-3 text-sm">
                            <div class="flex gap-4">
                                <dt class="w-28 font-semibold text-gray-700">Nome:</dt>
                                <dd class="text-gray-600">{{ $reclamacao->apoiador->nome }}</dd>
                            </div>
                            <div class="flex gap-4">
                                <dt class="w-28 font-semibold text-gray-700">Email:</dt>
                                <dd class="text-gray-600">{{ $reclamacao->apoiador->email }}</dd>
                            </div>
                            <div class="flex gap-4">
                                <dt class="w-28 font-semibold text-gray-700">Telefone:</dt>
                                <dd class="text-gray-600">{{ $reclamacao->apoiador->telefone }}</dd>
                            </div>
                            @if($reclamacao->apoiador->cidade)
                            <div class="flex gap-4">
                                <dt class="w-28 font-semibold text-gray-700">Cidade:</dt>
                                <dd class="text-gray-600">{{ $reclamacao->apoiador->cidade }}, {{ $reclamacao->apoiador->estado }}</dd>
                            </div>
                            @endif
                        </dl>
                    </div>
                </div>

                <div class="mt-6">
                    <h6 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">Descrição</h6>
                    <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-700">{{ $reclamacao->descricao }}</div>
                </div>

                @if($reclamacao->observacoes)
                <div class="mt-6">
                    <h6 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">Observações</h6>
                    <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-700">{{ $reclamacao->observacoes }}</div>
                </div>
                @endif
            </div>

            <div class="md:col-span-4">
                <x-card>
                    <div class="text-center">
                        <div class="mx-auto mb-3 flex h-20 w-20 items-center justify-center rounded-full bg-alert-primary text-2xl font-bold text-white">
                            {{ strtoupper(substr($reclamacao->apoiador->nome, 0, 1)) }}
                        </div>
                        <h5 class="font-semibold text-gray-900">{{ $reclamacao->apoiador->nome }}</h5>
                        <p class="text-sm text-gray-500">{{ $reclamacao->apoiador->email }}</p>

                        <div class="mt-4 grid grid-cols-2 gap-4 text-center">
                            <div>
                                <p class="text-xl font-bold text-alert-primary">{{ $reclamacao->apoiador->reclamacoes->count() }}</p>
                                <p class="text-xs text-gray-500">Total Reclamações</p>
                            </div>
                            <div>
                                <p class="text-xl font-bold text-green-600">{{ $reclamacao->apoiador->reclamacoes->where('status', 'resolvido')->count() }}</p>
                                <p class="text-xs text-gray-500">Resolvidas</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h6 class="mb-2 text-sm text-gray-500">Pontuação desta Reclamação</h6>
                            <div class="mx-auto h-5 w-full max-w-xs overflow-hidden rounded-full bg-gray-200">
                                <div class="flex h-full items-center justify-center rounded-full bg-green-500 text-xs font-semibold text-white" style="width: {{ $reclamacao->pontuacao }}%">
                                    {{ $reclamacao->pontuacao }}/100
                                </div>
                            </div>
                            <p class="mt-2 text-xs text-gray-500">
                                @if($reclamacao->pontuacao >= 76)
                                    <i class="fas fa-exclamation-triangle text-red-600"></i> Problema Crítico
                                @elseif($reclamacao->pontuacao >= 51)
                                    <i class="fas fa-exclamation-triangle text-amber-500"></i> Problema Importante
                                @elseif($reclamacao->pontuacao >= 26)
                                    <i class="fas fa-info-circle text-cyan-600"></i> Problema Moderado
                                @else
                                    <i class="fas fa-check-circle text-green-600"></i> Problema Menor
                                @endif
                            </p>
                        </div>
                    </div>
                </x-card>

                <x-card title="Estatísticas do Apoiador" icon="chart-line" class="mt-4">
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div>
                            <p class="text-lg font-bold text-cyan-600">{{ number_format($mediaPontuacao, 1) }}</p>
                            <p class="text-xs text-gray-500">Pontuação Média</p>
                        </div>
                        <div>
                            <p class="text-lg font-bold text-amber-500">{{ $reclamacoesResolvidas }}</p>
                            <p class="text-xs text-gray-500">Resolvidas</p>
                        </div>
                    </div>
                </x-card>
            </div>
        </div>

        @if($reclamacoesRelacionadas->count() > 0)
        <div class="mt-8 border-t border-gray-200 pt-6">
            <h6 class="mb-4 flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-gray-500">
                <i class="fas fa-history"></i> Outras Reclamações deste Apoiador
            </h6>
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">ID</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Prioridade</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Data</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Pontuação</th>
                    </tr>
                </x-slot:head>
                @foreach($reclamacoesRelacionadas->take(5) as $relacionada)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2"><x-badge variant="secondary">#{{ $relacionada->id }}</x-badge></td>
                    <td class="max-w-[150px] truncate px-3 py-2 text-gray-700" title="{{ $relacionada->titulo }}">{{ $relacionada->titulo }}</td>
                    <td class="px-3 py-2">
                        @switch($relacionada->status)
                            @case('pendente') <x-badge variant="warning">Pendente</x-badge> @break
                            @case('em_andamento') <x-badge variant="info">Em Andamento</x-badge> @break
                            @case('resolvido') <x-badge variant="success">Resolvido</x-badge> @break
                            @case('cancelado') <x-badge variant="secondary">Cancelado</x-badge> @break
                        @endswitch
                    </td>
                    <td class="px-3 py-2">
                        @switch($relacionada->prioridade)
                            @case('baixa') <x-badge variant="success">Baixa</x-badge> @break
                            @case('media') <x-badge variant="warning">Média</x-badge> @break
                            @case('alta') <x-badge variant="danger">Alta</x-badge> @break
                            @case('urgente') <x-badge variant="secondary">Urgente</x-badge> @break
                        @endswitch
                    </td>
                    <td class="px-3 py-2 text-sm text-gray-600">{{ $relacionada->created_at->format('d/m/Y') }}</td>
                    <td class="px-3 py-2 text-sm text-gray-600">{{ $relacionada->pontuacao }}/100</td>
                </tr>
                @endforeach
            </x-table>
        </div>
        @endif
    </x-card>
</div>
@endsection
