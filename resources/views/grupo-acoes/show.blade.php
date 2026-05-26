@extends('layouts.app')

@section('title', 'Detalhes da Ação')

@section('content')
@php
    $badge = fn($color) => in_array($color, ['success','secondary','warning','info','danger','primary']) ? $color : 'secondary';
    $statusColors = [
        'pendente' => 'warning',
        'em_andamento' => 'info',
        'concluida' => 'success',
        'cancelada' => 'danger',
    ];
    $statusLabels = [
        'pendente' => 'Pendente',
        'em_andamento' => 'Em Andamento',
        'concluida' => 'Concluída',
        'cancelada' => 'Cancelada',
    ];
@endphp
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-eye text-alert-primary"></i>
                Detalhes da Ação
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('grupo-acoes.index') }}" variant="secondary" size="sm">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
            @if($grupoAcao && $grupoAcao->id)
                <x-button href="{{ route('grupo-acoes.edit', $grupoAcao) }}" variant="primary" size="sm">
                    <i class="fas fa-edit"></i> Editar
                </x-button>
            @endif
        </x-slot:actions>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
            <div class="md:col-span-6">
                <h5 class="mb-4 text-base font-semibold text-gray-800">Informações Básicas</h5>
                <dl class="space-y-3 text-sm">
                    <div class="flex gap-4">
                        <dt class="w-36 font-semibold text-gray-700">Nome:</dt>
                        <dd class="text-gray-600">{{ $grupoAcao->nome }}</dd>
                    </div>
                    <div class="flex items-center gap-4">
                        <dt class="w-36 font-semibold text-gray-700">Categoria:</dt>
                        <dd><x-badge variant="primary">{{ $grupoAcao->categoria_label }}</x-badge></dd>
                    </div>
                    @if($grupoAcao->subcategoria)
                        <div class="flex items-center gap-4">
                            <dt class="w-36 font-semibold text-gray-700">Subcategoria:</dt>
                            <dd><x-badge variant="info">{{ $grupoAcao->subcategoria_label }}</x-badge></dd>
                        </div>
                    @endif
                    <div class="flex items-center gap-4">
                        <dt class="w-36 font-semibold text-gray-700">Status:</dt>
                        <dd>
                            <x-badge variant="{{ $badge($statusColors[$grupoAcao->status] ?? 'secondary') }}">
                                {{ $statusLabels[$grupoAcao->status] ?? $grupoAcao->status }}
                            </x-badge>
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="md:col-span-6">
                <h5 class="mb-4 text-base font-semibold text-gray-800">Datas</h5>
                <dl class="space-y-3 text-sm">
                    @if($grupoAcao->data_solicitacao)
                        <div class="flex gap-4">
                            <dt class="w-44 font-semibold text-gray-700">Data da Solicitação:</dt>
                            <dd class="text-gray-600">{{ $grupoAcao->data_solicitacao->format('d/m/Y') }}</dd>
                        </div>
                    @endif
                    @if($grupoAcao->data_encaminhamento)
                        <div class="flex gap-4">
                            <dt class="w-44 font-semibold text-gray-700">Data de Encaminhamento:</dt>
                            <dd class="text-gray-600">{{ $grupoAcao->data_encaminhamento->format('d/m/Y') }}</dd>
                        </div>
                    @endif
                    @if($grupoAcao->data_finalizacao)
                        <div class="flex gap-4">
                            <dt class="w-44 font-semibold text-gray-700">Data de Finalização:</dt>
                            <dd class="text-gray-600">{{ $grupoAcao->data_finalizacao->format('d/m/Y') }}</dd>
                        </div>
                    @endif
                    <div class="flex gap-4">
                        <dt class="w-44 font-semibold text-gray-700">Criado em:</dt>
                        <dd class="text-gray-600">{{ $grupoAcao->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-44 font-semibold text-gray-700">Última atualização:</dt>
                        <dd class="text-gray-600">{{ $grupoAcao->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        @if($grupoAcao->descricao)
            <div class="mt-6">
                <h5 class="mb-2 text-base font-semibold text-gray-800">Descrição</h5>
                <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-700">{{ $grupoAcao->descricao }}</div>
            </div>
        @endif

        @if($grupoAcao->observacoes)
            <div class="mt-6">
                <h5 class="mb-2 text-base font-semibold text-gray-800">Observações</h5>
                <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-700">{{ $grupoAcao->observacoes }}</div>
            </div>
        @endif

        @if($grupoAcao->arquivos && count($grupoAcao->arquivos) > 0)
            <div class="mt-6">
                <h5 class="mb-4 text-base font-semibold text-gray-800">Arquivos Anexados</h5>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3">
                    @foreach($grupoAcao->arquivos as $arquivo)
                        <x-card class="text-center">
                            <i class="fas fa-file mb-2 text-4xl text-alert-primary"></i>
                            <p class="mb-3 truncate text-sm text-gray-700">{{ basename($arquivo) }}</p>
                            <x-button href="{{ $arquivo }}" target="_blank" variant="outline-primary" size="sm">
                                <i class="fas fa-download"></i> Download
                            </x-button>
                        </x-card>
                    @endforeach
                </div>
            </div>
        @endif
    </x-card>
</div>
@endsection
