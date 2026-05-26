@extends('layouts.app')

@section('title', 'Detalhes da Solicitação')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-clipboard-list text-alert-primary"></i>
                {{ $solicitacao->titulo }}
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('solicitacoes.edit', $solicitacao) }}" variant="warning">
                <i class="fas fa-edit"></i> Editar
            </x-button>
            <x-button href="{{ route('solicitacoes.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success">{{ session('success') }}</x-alert>
        @endif

        <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
            <div class="md:col-span-8">
                <h5 class="mb-4 text-base font-semibold text-gray-800">Informações da Solicitação</h5>
                <dl class="space-y-3 text-sm">
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Título:</dt>
                        <dd class="text-gray-600">{{ $solicitacao->titulo }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Descrição:</dt>
                        <dd class="text-gray-600">{{ $solicitacao->descricao }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Tipo:</dt>
                        <dd class="text-gray-600">{{ $solicitacao->tipo_text }}</dd>
                    </div>
                    <div class="flex items-center gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Status:</dt>
                        <dd>
                            <x-badge variant="{{ $solicitacao->status_color }}">{{ $solicitacao->status_text }}</x-badge>
                        </dd>
                    </div>
                    <div class="flex items-center gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Prioridade:</dt>
                        <dd>
                            <x-badge variant="{{ $solicitacao->prioridade_color }}">{{ $solicitacao->prioridade_text }}</x-badge>
                        </dd>
                    </div>
                    @if($solicitacao->data_limite)
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Data Limite:</dt>
                        <dd class="text-gray-600">{{ $solicitacao->data_limite->format('d/m/Y') }}</dd>
                    </div>
                    @endif
                    @if($solicitacao->observacoes)
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Observações:</dt>
                        <dd class="text-gray-600">{{ $solicitacao->observacoes }}</dd>
                    </div>
                    @endif
                </dl>
            </div>

            <div class="md:col-span-4">
                <h5 class="mb-4 text-base font-semibold text-gray-800">Informações do Solicitante</h5>
                <dl class="space-y-3 text-sm">
                    <div class="flex gap-4">
                        <dt class="w-32 font-semibold text-gray-700">Nome:</dt>
                        <dd class="text-gray-600">{{ $solicitacao->apoiador->nome }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-32 font-semibold text-gray-700">Telefone:</dt>
                        <dd class="text-gray-600">{{ $solicitacao->apoiador->telefone ?? 'Não informado' }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-32 font-semibold text-gray-700">Responsável:</dt>
                        <dd class="text-gray-600">{{ $solicitacao->user->name }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-32 font-semibold text-gray-700">Criado em:</dt>
                        <dd class="text-gray-600">{{ $solicitacao->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-32 font-semibold text-gray-700">Atualização:</dt>
                        <dd class="text-gray-600">{{ $solicitacao->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="mt-6">
            <x-confirm-form action="{{ route('solicitacoes.destroy', $solicitacao) }}" method="DELETE" message="Tem certeza que deseja excluir esta solicitação?">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="danger">
                    <i class="fas fa-trash"></i> Excluir Solicitação
                </x-button>
            </x-confirm-form>
        </div>
    </x-card>
</div>
@endsection
