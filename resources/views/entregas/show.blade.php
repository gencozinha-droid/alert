@extends('layouts.app')

@section('title', 'Detalhes da Entrega')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-truck text-alert-primary"></i>
                Detalhes da Entrega
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('entregas.edit', $entrega) }}" variant="warning">
                <i class="fas fa-edit"></i> Editar
            </x-button>
            <x-button href="{{ route('entregas.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success">{{ session('success') }}</x-alert>
        @endif

        <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
            <div class="md:col-span-8">
                <h5 class="mb-4 text-base font-semibold text-gray-800">Informações da Entrega</h5>
                <dl class="space-y-3 text-sm">
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Título:</dt>
                        <dd class="text-gray-600">{{ $entrega->titulo }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Descrição:</dt>
                        <dd class="text-gray-600">{{ $entrega->descricao }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Tipo:</dt>
                        <dd class="text-gray-600">{{ $entrega->tipo_text }}</dd>
                    </div>
                    <div class="flex items-center gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Status:</dt>
                        <dd>
                            <x-badge variant="{{ $entrega->status_color }}">{{ $entrega->status_text }}</x-badge>
                        </dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Data de Entrega:</dt>
                        <dd class="text-gray-600">{{ $entrega->data_entrega->format('d/m/Y') }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Local:</dt>
                        <dd class="text-gray-600">{{ $entrega->local }}</dd>
                    </div>
                    @if($entrega->impacto)
                    <div class="flex items-center gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Impacto:</dt>
                        <dd>
                            <x-badge variant="{{ $entrega->impacto_color }}">{{ $entrega->impacto_text }}</x-badge>
                        </dd>
                    </div>
                    @endif
                    @if($entrega->observacoes)
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Observações:</dt>
                        <dd class="text-gray-600">{{ $entrega->observacoes }}</dd>
                    </div>
                    @endif
                </dl>
            </div>

            <div class="md:col-span-4">
                <h5 class="mb-4 text-base font-semibold text-gray-800">Informações do Sistema</h5>
                <dl class="space-y-3 text-sm">
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">ID:</dt>
                        <dd class="text-gray-600">#{{ $entrega->id }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Apoiador:</dt>
                        <dd class="text-gray-600">{{ $entrega->apoiador->nome }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Responsável:</dt>
                        <dd class="text-gray-600">{{ $entrega->user->name }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Criado em:</dt>
                        <dd class="text-gray-600">{{ $entrega->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-40 font-semibold text-gray-700">Última atualização:</dt>
                        <dd class="text-gray-600">{{ $entrega->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="mt-6 border-t border-gray-200 pt-4">
            <x-confirm-form action="{{ route('entregas.destroy', $entrega) }}" method="DELETE" message="Tem certeza que deseja excluir esta entrega?">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="danger">
                    <i class="fas fa-trash"></i> Excluir Entrega
                </x-button>
            </x-confirm-form>
        </div>
    </x-card>
</div>
@endsection
