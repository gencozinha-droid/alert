@extends('layouts.app')

@section('title', 'Detalhes da Transação - Finanças')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Detalhes da Transação" icon="eye">
        <x-slot:actions>
            <x-button href="{{ route('financas.edit', 1) }}" variant="warning">
                <i class="fas fa-edit"></i> Editar
            </x-button>
            <x-button href="{{ route('financas.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success" class="mb-4">{{ session('success') }}</x-alert>
        @endif

        <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
            <div class="md:col-span-8">
                <h5 class="mb-4 text-sm font-semibold text-gray-800">Informações da Transação</h5>
                <dl class="space-y-3 text-sm">
                    <div class="flex flex-wrap gap-2">
                        <dt class="font-semibold text-gray-700">Tipo:</dt>
                        <dd>
                            <x-badge variant="{{ ($tipo ?? 'receita') == 'receita' ? 'success' : 'danger' }}">
                                {{ ucfirst($tipo ?? 'Receita') }}
                            </x-badge>
                        </dd>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <dt class="font-semibold text-gray-700">Categoria:</dt>
                        <dd class="text-gray-600">{{ ucfirst($categoria ?? 'Campanha') }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <dt class="font-semibold text-gray-700">Valor:</dt>
                        <dd class="text-gray-600">R$ {{ number_format($valor ?? 0, 2, ',', '.') }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <dt class="font-semibold text-gray-700">Data:</dt>
                        <dd class="text-gray-600">{{ $data ?? date('d/m/Y') }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <dt class="font-semibold text-gray-700">Descrição:</dt>
                        <dd class="text-gray-600">{{ $descricao ?? 'Descrição da transação' }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <dt class="font-semibold text-gray-700">Forma de Pagamento:</dt>
                        <dd class="text-gray-600">{{ ucfirst($forma_pagamento ?? 'Dinheiro') }}</dd>
                    </div>
                    @if(isset($observacoes) && $observacoes)
                        <div class="flex flex-wrap gap-2">
                            <dt class="font-semibold text-gray-700">Observações:</dt>
                            <dd class="text-gray-600">{{ $observacoes }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="md:col-span-4">
                <h5 class="mb-4 text-sm font-semibold text-gray-800">Informações do Sistema</h5>
                <dl class="space-y-3 text-sm">
                    <div class="flex flex-wrap gap-2">
                        <dt class="font-semibold text-gray-700">ID:</dt>
                        <dd class="text-gray-600">#{{ $id ?? 1 }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <dt class="font-semibold text-gray-700">Criado em:</dt>
                        <dd class="text-gray-600">{{ $created_at ?? date('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <dt class="font-semibold text-gray-700">Última atualização:</dt>
                        <dd class="text-gray-600">{{ $updated_at ?? date('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <dt class="font-semibold text-gray-700">Responsável:</dt>
                        <dd class="text-gray-600">{{ $user ?? 'Sistema' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="mt-6 border-t border-gray-200 pt-4">
            <x-confirm-form action="{{ route('financas.destroy', 1) }}" method="DELETE" message="Tem certeza que deseja excluir esta transação?" class="inline">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="danger">
                    <i class="fas fa-trash"></i> Excluir Transação
                </x-button>
            </x-confirm-form>
        </div>
    </x-card>
</div>
@endsection
