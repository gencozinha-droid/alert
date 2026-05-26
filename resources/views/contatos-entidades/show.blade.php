@extends('layouts.app')

@section('title', 'Detalhes do Contato')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-user text-alert-primary"></i>
                Detalhes do Contato
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('contatos-entidades.edit', $contatoEntidade) }}" variant="warning">
                <i class="fas fa-edit"></i> Editar
            </x-button>
            <x-button href="{{ route('contatos-entidades.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success">{{ session('success') }}</x-alert>
        @endif

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <h5 class="mb-3 text-sm font-semibold text-gray-500">Informações Pessoais</h5>
                <dl class="space-y-2 text-sm">
                    <div class="flex gap-2"><dt class="w-36 font-semibold text-gray-700">Nome:</dt><dd class="text-gray-600">{{ $contatoEntidade->nome }}</dd></div>
                    <div class="flex gap-2"><dt class="w-36 font-semibold text-gray-700">Cargo:</dt><dd class="text-gray-600">{{ $contatoEntidade->cargo ?? 'N/A' }}</dd></div>
                    <div class="flex gap-2"><dt class="w-36 font-semibold text-gray-700">Departamento:</dt><dd class="text-gray-600">{{ $contatoEntidade->departamento ?? 'N/A' }}</dd></div>
                    <div class="flex items-center gap-2">
                        <dt class="w-36 font-semibold text-gray-700">Status:</dt>
                        <dd>
                            @if($contatoEntidade->ativo)
                                <x-badge variant="success">Ativo</x-badge>
                            @else
                                <x-badge variant="secondary">Inativo</x-badge>
                            @endif
                        </dd>
                    </div>
                    <div class="flex items-center gap-2">
                        <dt class="w-36 font-semibold text-gray-700">Contato Principal:</dt>
                        <dd>
                            @if($contatoEntidade->contato_principal)
                                <x-badge variant="primary">Sim</x-badge>
                            @else
                                <x-badge variant="secondary">Não</x-badge>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
            <div>
                <h5 class="mb-3 text-sm font-semibold text-gray-500">Informações de Contato</h5>
                <dl class="space-y-2 text-sm">
                    <div class="flex gap-2">
                        <dt class="w-36 font-semibold text-gray-700">Telefone:</dt>
                        <dd class="text-gray-600">
                            @if($contatoEntidade->telefone)
                                <i class="fas fa-phone"></i> {{ $contatoEntidade->telefone }}
                            @else N/A @endif
                        </dd>
                    </div>
                    <div class="flex gap-2">
                        <dt class="w-36 font-semibold text-gray-700">Celular:</dt>
                        <dd class="text-gray-600">
                            @if($contatoEntidade->celular)
                                <i class="fas fa-mobile-alt"></i> {{ $contatoEntidade->celular }}
                            @else N/A @endif
                        </dd>
                    </div>
                    <div class="flex gap-2">
                        <dt class="w-36 font-semibold text-gray-700">Email:</dt>
                        <dd class="text-gray-600">
                            @if($contatoEntidade->email)
                                <a href="mailto:{{ $contatoEntidade->email }}" class="text-alert-primary hover:underline">{{ $contatoEntidade->email }}</a>
                            @else N/A @endif
                        </dd>
                    </div>
                    <div class="flex gap-2">
                        <dt class="w-36 font-semibold text-gray-700">WhatsApp:</dt>
                        <dd class="text-gray-600">
                            @if($contatoEntidade->whatsapp)
                                <i class="fab fa-whatsapp"></i> {{ $contatoEntidade->whatsapp }}
                            @else N/A @endif
                        </dd>
                    </div>
                    <div class="flex gap-2">
                        <dt class="w-36 font-semibold text-gray-700">LinkedIn:</dt>
                        <dd class="text-gray-600">
                            @if($contatoEntidade->linkedin)
                                <a href="{{ $contatoEntidade->linkedin }}" target="_blank" class="text-alert-primary hover:underline"><i class="fab fa-linkedin"></i> Ver perfil</a>
                            @else N/A @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="mt-6">
            <h5 class="mb-3 text-sm font-semibold text-gray-500">Entidade</h5>
            <div class="rounded-lg border border-gray-200 p-4">
                <h6 class="font-semibold text-gray-900">{{ $contatoEntidade->entidade->nome ?? 'N/A' }}</h6>
                @if($contatoEntidade->entidade)
                    <p class="mt-1 text-sm text-gray-500">{{ $contatoEntidade->entidade->descricao ?? 'Sem descrição' }}</p>
                @endif
            </div>
        </div>

        @if($contatoEntidade->observacoes)
        <div class="mt-6">
            <h5 class="mb-3 text-sm font-semibold text-gray-500">Observações</h5>
            <div class="rounded-lg border border-gray-200 p-4">
                <p class="text-sm text-gray-600">{{ $contatoEntidade->observacoes }}</p>
            </div>
        </div>
        @endif

        <div class="mt-6 border-t border-gray-200 pt-6">
            <h5 class="mb-3 text-sm font-semibold text-gray-700">Ações Rápidas</h5>
            <div class="flex flex-wrap gap-2">
                @if($contatoEntidade->telefone)
                    <x-button href="tel:{{ $contatoEntidade->telefone }}" variant="success"><i class="fas fa-phone"></i> Ligar</x-button>
                @endif
                @if($contatoEntidade->celular)
                    <x-button href="tel:{{ $contatoEntidade->celular }}" variant="info"><i class="fas fa-mobile-alt"></i> Celular</x-button>
                @endif
                @if($contatoEntidade->whatsapp)
                    <x-button href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contatoEntidade->whatsapp) }}" variant="success" target="_blank">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </x-button>
                @endif
                @if($contatoEntidade->email)
                    <x-button href="mailto:{{ $contatoEntidade->email }}" variant="primary"><i class="fas fa-envelope"></i> Email</x-button>
                @endif
            </div>
        </div>
    </x-card>
</div>
@endsection
