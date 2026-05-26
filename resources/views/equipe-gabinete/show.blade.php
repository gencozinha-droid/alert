@extends('layouts.app')

@section('title', 'Detalhes do Membro')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-user text-alert-primary"></i>
                Detalhes do Membro
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('equipe-gabinete.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
            <x-button href="{{ route('equipe-gabinete.edit', $membro) }}" variant="primary">
                <i class="fas fa-edit"></i> Editar
            </x-button>
        </x-slot:actions>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <div class="rounded-lg border border-gray-200 p-6 text-center">
                    <i class="fas fa-user-circle text-6xl text-alert-primary"></i>
                    <h4 class="mt-3 text-xl font-semibold text-gray-900">{{ $membro->nome }}</h4>
                    <p class="text-gray-500">{{ $membro->funcao_label }}</p>
                    <div class="mt-3">
                        @if($membro->ativo)
                            <x-badge variant="success">Ativo</x-badge>
                        @else
                            <x-badge variant="secondary">Inativo</x-badge>
                        @endif
                    </div>
                </div>

                <x-card title="Contato" icon="phone" class="mt-4">
                    <dl class="space-y-2 text-sm">
                        <div>
                            <dt class="font-semibold text-gray-700">Telefone</dt>
                            <dd><a href="tel:{{ $membro->telefone }}" class="text-alert-primary hover:underline">{{ $membro->telefone }}</a></dd>
                        </div>
                        @if($membro->email)
                        <div>
                            <dt class="font-semibold text-gray-700">E-mail</dt>
                            <dd><a href="mailto:{{ $membro->email }}" class="text-alert-primary hover:underline">{{ $membro->email }}</a></dd>
                        </div>
                        @endif
                        @if($membro->facebook)
                        <div>
                            <dt class="font-semibold text-gray-700">Facebook</dt>
                            <dd><a href="{{ $membro->facebook }}" target="_blank" class="text-alert-primary hover:underline"><i class="fab fa-facebook"></i> Ver perfil</a></dd>
                        </div>
                        @endif
                        @if($membro->instagram)
                        <div>
                            <dt class="font-semibold text-gray-700">Instagram</dt>
                            <dd><a href="{{ $membro->instagram }}" target="_blank" class="text-alert-primary hover:underline"><i class="fab fa-instagram"></i> Ver perfil</a></dd>
                        </div>
                        @endif
                    </dl>
                </x-card>
            </div>

            <div class="lg:col-span-8 space-y-4">
                <x-card title="Informações Profissionais" icon="briefcase">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <dl class="space-y-2 text-sm">
                            <div class="flex justify-between gap-2"><dt class="font-semibold text-gray-700">Função:</dt><dd class="text-gray-600">{{ $membro->funcao_label }}</dd></div>
                            <div class="flex justify-between gap-2"><dt class="font-semibold text-gray-700">Data de Admissão:</dt><dd class="text-gray-600">{{ $membro->data_admissao ? $membro->data_admissao->format('d/m/Y') : '-' }}</dd></div>
                            <div class="flex justify-between gap-2"><dt class="font-semibold text-gray-700">Salário:</dt><dd class="text-gray-600">R$ {{ number_format($membro->salario, 2, ',', '.') }}</dd></div>
                            <div class="flex justify-between gap-2"><dt class="font-semibold text-gray-700">Regime:</dt><dd class="text-gray-600">{{ $membro->regime_contratacao_label ?? '-' }}</dd></div>
                        </dl>
                        <dl class="space-y-2 text-sm">
                            <div class="flex justify-between gap-2"><dt class="font-semibold text-gray-700">Tempo na Equipe:</dt><dd class="text-gray-600">{{ $membro->tempo_equipe }}</dd></div>
                            <div class="flex justify-between gap-2">
                                <dt class="font-semibold text-gray-700">Status:</dt>
                                <dd>
                                    @if($membro->ativo)
                                        <x-badge variant="success">Ativo</x-badge>
                                    @else
                                        <x-badge variant="secondary">Inativo</x-badge>
                                    @endif
                                </dd>
                            </div>
                            @if($membro->indicado_por)
                            <div class="flex justify-between gap-2"><dt class="font-semibold text-gray-700">Indicado por:</dt><dd class="text-gray-600">{{ $membro->indicado_por }}</dd></div>
                            @endif
                            <div class="flex justify-between gap-2"><dt class="font-semibold text-gray-700">Membro desde:</dt><dd class="text-gray-600">{{ $membro->created_at->format('d/m/Y') }}</dd></div>
                        </dl>
                    </div>
                </x-card>

                @if($membro->cpf || $membro->endereco)
                <x-card title="Informações Pessoais" icon="user">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 text-sm">
                        @if($membro->cpf)
                        <div>
                            <p class="font-semibold text-gray-700">CPF</p>
                            <p class="text-gray-600">{{ $membro->cpf }}</p>
                        </div>
                        @endif
                        @if($membro->endereco)
                        <div>
                            <p class="font-semibold text-gray-700">Endereço</p>
                            <p class="text-gray-600">{{ $membro->endereco }}</p>
                        </div>
                        @endif
                    </div>
                </x-card>
                @endif

                @if($membro->observacoes)
                <x-card title="Observações" icon="sticky-note">
                    <p class="text-sm text-gray-600">{{ $membro->observacoes }}</p>
                </x-card>
                @endif

                <x-card title="Estatísticas" icon="chart-bar">
                    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                        <div class="rounded-lg border border-gray-200 p-4 text-center">
                            <p class="text-2xl font-bold text-alert-primary">{{ $estatisticas['acoes_realizadas'] ?? 0 }}</p>
                            <p class="text-xs text-gray-500">Ações Realizadas</p>
                        </div>
                        <div class="rounded-lg border border-gray-200 p-4 text-center">
                            <p class="text-2xl font-bold text-green-600">{{ $estatisticas['projetos_coordenados'] ?? 0 }}</p>
                            <p class="text-xs text-gray-500">Projetos Coordenados</p>
                        </div>
                        <div class="rounded-lg border border-gray-200 p-4 text-center">
                            <p class="text-2xl font-bold text-cyan-600">{{ $estatisticas['reunioes_participadas'] ?? 0 }}</p>
                            <p class="text-xs text-gray-500">Reuniões Participadas</p>
                        </div>
                        <div class="rounded-lg border border-gray-200 p-4 text-center">
                            <p class="text-2xl font-bold text-amber-500">{{ $estatisticas['tempo_equipe_meses'] ?? 0 }}</p>
                            <p class="text-xs text-gray-500">Meses na Equipe</p>
                        </div>
                    </div>
                </x-card>
            </div>
        </div>
    </x-card>
</div>
@endsection
