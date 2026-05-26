@extends('layouts.app')

@section('title', 'Detalhes do Usuário')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-page-header title="Detalhes do Usuário" :subtitle="$usuario->name" icon="user">
        <x-slot:actions>
            <x-button href="{{ route('usuarios.edit', $usuario) }}" variant="primary">
                <i class="fas fa-edit"></i> Editar
            </x-button>
            <x-button href="{{ route('usuarios.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <x-card>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
            <div class="md:col-span-6">
                <dl class="space-y-3 text-sm">
                    <div class="flex gap-4">
                        <dt class="w-44 font-semibold text-gray-700">Nome:</dt>
                        <dd class="text-gray-600">{{ $usuario->name }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-44 font-semibold text-gray-700">E-mail:</dt>
                        <dd class="text-gray-600">{{ $usuario->email }}</dd>
                    </div>
                    <div class="flex items-center gap-4">
                        <dt class="w-44 font-semibold text-gray-700">Função:</dt>
                        <dd>
                            <x-badge variant="{{ $usuario->getRoleColor() }}">
                                <i class="{{ $usuario->getRoleIcon() }}"></i>
                                {{ $usuario->getRoleLabel() }}
                            </x-badge>
                        </dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-44 font-semibold text-gray-700">Cargo/Função Específica:</dt>
                        <dd class="text-gray-600">{{ $usuario->cargo ?? 'Não informado' }}</dd>
                    </div>
                </dl>
            </div>
            <div class="md:col-span-6">
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center gap-4">
                        <dt class="w-44 font-semibold text-gray-700">Status:</dt>
                        <dd>
                            @if($usuario->ativo)
                                <x-badge variant="success"><i class="fas fa-check-circle"></i> Ativo</x-badge>
                            @else
                                <x-badge variant="danger"><i class="fas fa-times-circle"></i> Inativo</x-badge>
                            @endif
                        </dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-44 font-semibold text-gray-700">Data de Criação:</dt>
                        <dd class="text-gray-600">{{ $usuario->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-44 font-semibold text-gray-700">Última Atualização:</dt>
                        <dd class="text-gray-600">{{ $usuario->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="w-44 font-semibold text-gray-700">Último Login:</dt>
                        <dd class="text-gray-600">{{ $usuario->last_login_at ? $usuario->last_login_at->format('d/m/Y H:i') : 'Nunca' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        @if($usuario->id !== auth()->id())
            <div class="mt-6 border-t border-gray-200 pt-4">
                <x-confirm-form action="{{ route('usuarios.destroy', $usuario) }}" method="DELETE" message="Tem certeza que deseja excluir este usuário?" class="inline">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="danger">
                        <i class="fas fa-trash"></i> Excluir
                    </x-button>
                </x-confirm-form>
            </div>
        @endif
    </x-card>
</div>
@endsection
