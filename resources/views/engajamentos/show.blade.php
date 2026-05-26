@extends('layouts.app')

@section('title', 'Detalhes do Engajamento - ALERT')
@section('page-title', 'Detalhes do Engajamento')

@section('content')
@php
    $tipoBadge = fn($tipo) => match($tipo) {
        'voluntario' => 'success',
        'apoio' => 'info',
        'participacao' => 'warning',
        'doacao' => 'primary',
        'evento' => 'secondary',
        default => 'secondary',
    };
    $tipoLabel = fn($tipo) => match($tipo) {
        'voluntario' => 'Voluntário',
        'apoio' => 'Apoio',
        'participacao' => 'Participação',
        'doacao' => 'Doação',
        'evento' => 'Evento',
        default => ucfirst($tipo),
    };
    $sentimentoBadge = fn($s) => match($s) {
        'Positivo' => 'success',
        'Negativo' => 'danger',
        default => 'secondary',
    };
@endphp
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-handshake text-alert-primary"></i>
                Engajamento de {{ $engajamento->apoiador->nome }}
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('engajamentos.edit', $engajamento) }}" variant="warning" size="sm">
                <i class="fas fa-edit"></i> Editar
            </x-button>
            <x-button href="{{ route('engajamentos.index') }}" variant="secondary" size="sm">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <h5 class="mb-4 text-base font-semibold text-gray-800">Informações do Engajamento</h5>
                        <dl class="space-y-3 text-sm">
                            <div class="flex gap-4">
                                <dt class="w-36 font-semibold text-gray-700">Tipo:</dt>
                                <dd><x-badge variant="{{ $tipoBadge($engajamento->tipo_interacao) }}">{{ $tipoLabel($engajamento->tipo_interacao) }}</x-badge></dd>
                            </div>
                            <div class="flex gap-4">
                                <dt class="w-36 font-semibold text-gray-700">Data:</dt>
                                <dd class="text-gray-600">
                                    @if($engajamento->data_interacao)
                                        {{ $engajamento->data_interacao->format('d/m/Y H:i') }}
                                    @else
                                        <span class="text-gray-400">Data não informada</span>
                                    @endif
                                </dd>
                            </div>
                            <div class="flex gap-4">
                                <dt class="w-36 font-semibold text-gray-700">Rede Social:</dt>
                                <dd><x-badge variant="info">{{ $engajamento->rede_social }}</x-badge></dd>
                            </div>
                            <div class="flex gap-4">
                                <dt class="w-36 font-semibold text-gray-700">Sentimento:</dt>
                                <dd><x-badge variant="{{ $sentimentoBadge($engajamento->sentimento) }}">{{ $engajamento->sentimento }}</x-badge></dd>
                            </div>
                            @if($engajamento->tempo_resposta_minutos)
                            <div class="flex gap-4">
                                <dt class="w-36 font-semibold text-gray-700">Tempo de Resposta:</dt>
                                <dd class="text-gray-600">{{ $engajamento->tempo_resposta_minutos }} minutos</dd>
                            </div>
                            @endif
                            @if($engajamento->devolutiva)
                            <div class="flex gap-4">
                                <dt class="w-36 font-semibold text-gray-700">Devolutiva:</dt>
                                <dd class="text-gray-600">{{ $engajamento->devolutiva }}</dd>
                            </div>
                            @endif
                        </dl>
                    </div>

                    <div>
                        <h5 class="mb-4 text-base font-semibold text-gray-800">Informações do Apoiador</h5>
                        <dl class="space-y-3 text-sm">
                            <div class="flex gap-4">
                                <dt class="w-36 font-semibold text-gray-700">Nome:</dt>
                                <dd class="text-gray-600">{{ $engajamento->apoiador->nome }}</dd>
                            </div>
                            <div class="flex gap-4">
                                <dt class="w-36 font-semibold text-gray-700">Email:</dt>
                                <dd class="text-gray-600">{{ $engajamento->apoiador->email }}</dd>
                            </div>
                            <div class="flex gap-4">
                                <dt class="w-36 font-semibold text-gray-700">Telefone:</dt>
                                <dd class="text-gray-600">{{ $engajamento->apoiador->telefone }}</dd>
                            </div>
                            @if($engajamento->apoiador->cidade)
                            <div class="flex gap-4">
                                <dt class="w-36 font-semibold text-gray-700">Cidade:</dt>
                                <dd class="text-gray-600">{{ $engajamento->apoiador->cidade }}, {{ $engajamento->apoiador->estado }}</dd>
                            </div>
                            @endif
                        </dl>
                    </div>
                </div>

                @if($engajamento->conteudo)
                <div class="mt-6">
                    <h5 class="mb-3 text-base font-semibold text-gray-800">Conteúdo</h5>
                    <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-700">{{ $engajamento->conteudo }}</div>
                </div>
                @endif
            </div>

            <div class="lg:col-span-4 space-y-4">
                <x-card class="text-center">
                    <div class="mx-auto mb-3 flex h-20 w-20 items-center justify-center rounded-full bg-alert-primary text-3xl font-semibold text-white">
                        {{ strtoupper(substr($engajamento->apoiador->nome, 0, 1)) }}
                    </div>
                    <h5 class="text-lg font-semibold text-gray-900">{{ $engajamento->apoiador->nome }}</h5>
                    <p class="text-sm text-gray-500">{{ $engajamento->apoiador->email }}</p>

                    <div class="mt-4 grid grid-cols-2 gap-4 text-center">
                        <div>
                            <p class="text-2xl font-bold text-alert-primary">{{ $engajamento->apoiador->engajamentos->count() }}</p>
                            <p class="text-xs text-gray-500">Total Engajamentos</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-green-600">{{ $engajamento->apoiador->engajamentos->where('sentimento', 'Positivo')->count() }}</p>
                            <p class="text-xs text-gray-500">Positivos</p>
                        </div>
                    </div>

                    <div class="mt-4 border-t border-gray-100 pt-4">
                        <h6 class="mb-3 text-sm font-semibold text-gray-600">Informações da Interação</h6>
                        <div class="grid grid-cols-2 gap-4 text-center">
                            <div>
                                <p class="text-lg font-bold text-cyan-600">{{ $engajamento->rede_social }}</p>
                                <p class="text-xs text-gray-500">Rede Social</p>
                            </div>
                            <div>
                                @php
                                    $sentimentoColor = match($engajamento->sentimento) {
                                        'Positivo' => 'text-green-600',
                                        'Negativo' => 'text-red-600',
                                        default => 'text-gray-600',
                                    };
                                @endphp
                                <p class="text-lg font-bold {{ $sentimentoColor }}">{{ $engajamento->sentimento }}</p>
                                <p class="text-xs text-gray-500">Sentimento</p>
                            </div>
                        </div>
                        @if($engajamento->tempo_resposta_minutos)
                        <div class="mt-3 text-center">
                            <p class="text-lg font-bold text-amber-600">{{ $engajamento->tempo_resposta_minutos }} min</p>
                            <p class="text-xs text-gray-500">Tempo de Resposta</p>
                        </div>
                        @endif
                    </div>
                </x-card>

                <x-card title="Estatísticas do Apoiador" icon="chart-line">
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div>
                            <p class="text-xl font-bold text-cyan-600">{{ $engajamento->apoiador->engajamentos()->count() }}</p>
                            <p class="text-xs text-gray-500">Total de Interações</p>
                        </div>
                        <div>
                            <p class="text-xl font-bold text-amber-600">{{ $engajamento->apoiador->engajamentos()->where('sentimento', 'Positivo')->count() }}</p>
                            <p class="text-xs text-gray-500">Interações Positivas</p>
                        </div>
                    </div>
                </x-card>
            </div>
        </div>

        @if($engajamentosRelacionados->count() > 0)
        <div class="mt-6">
            <h5 class="mb-4 flex items-center gap-2 text-base font-semibold text-gray-800">
                <i class="fas fa-history text-gray-500"></i>
                Outros Engajamentos deste Apoiador
            </h5>
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">Data</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Tipo</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Conteúdo</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Sentimento</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Rede Social</th>
                    </tr>
                </x-slot:head>
                @foreach($engajamentosRelacionados->take(5) as $relacionado)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 text-sm text-gray-600">
                        @if($relacionado->data_interacao)
                            {{ $relacionado->data_interacao->format('d/m/Y') }}
                        @else
                            <span class="text-gray-400">Data não informada</span>
                        @endif
                    </td>
                    <td class="px-3 py-2">
                        <x-badge variant="{{ $tipoBadge($relacionado->tipo_interacao) }}">{{ $tipoLabel($relacionado->tipo_interacao) }}</x-badge>
                    </td>
                    <td class="px-3 py-2">
                        <div class="max-w-[150px] truncate text-sm text-gray-600" title="{{ $relacionado->conteudo }}">
                            {{ $relacionado->conteudo ?: 'Sem conteúdo' }}
                        </div>
                    </td>
                    <td class="px-3 py-2">
                        <x-badge variant="{{ $sentimentoBadge($relacionado->sentimento) }}">{{ $relacionado->sentimento }}</x-badge>
                    </td>
                    <td class="px-3 py-2">
                        <x-badge variant="info">{{ $relacionado->rede_social }}</x-badge>
                    </td>
                </tr>
                @endforeach
            </x-table>
        </div>
        @endif
    </x-card>
</div>
@endsection
