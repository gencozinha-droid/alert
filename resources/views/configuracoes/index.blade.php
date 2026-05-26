@extends('layouts.app')

@section('title', 'Configurações do Sistema')

@section('content')
<div class="mx-auto max-w-7xl p-4" x-data="{ tab: 'geral' }">
    <x-page-header
        title="Configurações do Sistema"
        subtitle="Gerencie informações gerais, sistema, notificações e dados"
        icon="cog"
    />

    @if(session('success'))
        <x-alert variant="success">{{ session('success') }}</x-alert>
    @endif

    <form action="{{ route('configuracoes.update') }}" method="POST">
        @csrf

        <div class="mb-6 flex flex-wrap gap-2 border-b border-gray-200 pb-2">
            <button type="button" @click="tab = 'geral'"
                :class="tab === 'geral' ? 'border-alert-primary text-alert-primary' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="border-b-2 px-4 py-2 text-sm font-medium transition">
                <i class="fas fa-info-circle mr-1"></i> Geral
            </button>
            <button type="button" @click="tab = 'sistema'"
                :class="tab === 'sistema' ? 'border-alert-primary text-alert-primary' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="border-b-2 px-4 py-2 text-sm font-medium transition">
                <i class="fas fa-server mr-1"></i> Sistema
            </button>
            <button type="button" @click="tab = 'dados'"
                :class="tab === 'dados' ? 'border-alert-primary text-alert-primary' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="border-b-2 px-4 py-2 text-sm font-medium transition">
                <i class="fas fa-database mr-1"></i> Dados & Notificações
            </button>
        </div>

        <div x-show="tab === 'geral'" x-cloak class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            <x-card class="lg:col-span-2">
                <x-slot:header>
                    <h3 class="text-base font-semibold text-gray-800">
                        <i class="fas fa-building text-alert-primary mr-2"></i>Informações Gerais
                    </h3>
                </x-slot:header>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-12">
                        <x-input label="Nome do Sistema" name="sistema_nome" :value="old('sistema_nome', $configuracoes['sistema_nome'])" required />
                    </div>
                    <div class="md:col-span-12">
                        <x-textarea label="Descrição do Sistema" name="sistema_descricao"  rows="3" :value="old('sistema_descricao', $configuracoes['sistema_descricao'])"/>
                    </div>
                    <div class="md:col-span-6">
                        <x-input label="Email de Contato" name="email_contato" type="email" :value="old('email_contato', $configuracoes['email_contato'])" required />
                    </div>
                    <div class="md:col-span-6">
                        <x-input label="Telefone de Contato" name="telefone_contato" :value="old('telefone_contato', $configuracoes['telefone_contato'])" />
                    </div>
                    <div class="md:col-span-12">
                        <x-input label="Endereço de Contato" name="endereco_contato" :value="old('endereco_contato', $configuracoes['endereco_contato'])" />
                    </div>
                </div>
            </x-card>

            <x-card>
                <x-slot:header>
                    <h3 class="text-base font-semibold text-gray-800">
                        <i class="fas fa-link text-alert-primary mr-2"></i>Atalhos
                    </h3>
                </x-slot:header>
                <div class="flex flex-col gap-2">
                    <x-button href="{{ route('configuracoes.cache') }}" variant="warning">
                        <i class="fas fa-broom"></i> Gerenciar Cache
                    </x-button>
                    <x-button href="{{ route('configuracoes.logs') }}" variant="info">
                        <i class="fas fa-file-alt"></i> Ver Logs
                    </x-button>
                </div>
            </x-card>
        </div>

        <div x-show="tab === 'sistema'" x-cloak class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <x-card>
                <x-slot:header>
                    <h3 class="text-base font-semibold text-gray-800">
                        <i class="fas fa-globe text-alert-primary mr-2"></i>Regionalização
                    </h3>
                </x-slot:header>

                <x-select label="Fuso Horário" name="timezone"  required>
                    <option value="America/Sao_Paulo" {{ old('timezone', $configuracoes['timezone']) == 'America/Sao_Paulo' ? 'selected' : '' }}>America/Sao_Paulo (Brasília)</option>
                    <option value="America/Manaus" {{ old('timezone', $configuracoes['timezone']) == 'America/Manaus' ? 'selected' : '' }}>America/Manaus (Manaus)</option>
                    <option value="America/Belem" {{ old('timezone', $configuracoes['timezone']) == 'America/Belem' ? 'selected' : '' }}>America/Belem (Belém)</option>
                    <option value="America/Fortaleza" {{ old('timezone', $configuracoes['timezone']) == 'America/Fortaleza' ? 'selected' : '' }}>America/Fortaleza (Fortaleza)</option>
                    <option value="America/Recife" {{ old('timezone', $configuracoes['timezone']) == 'America/Recife' ? 'selected' : '' }}>America/Recife (Recife)</option>
                    <option value="America/Noronha" {{ old('timezone', $configuracoes['timezone']) == 'America/Noronha' ? 'selected' : '' }}>America/Noronha (Fernando de Noronha)</option>
                </x-select>

                <x-select label="Idioma" name="locale"  required>
                    <option value="pt_BR" {{ old('locale', $configuracoes['locale']) == 'pt_BR' ? 'selected' : '' }}>Português (Brasil)</option>
                    <option value="en" {{ old('locale', $configuracoes['locale']) == 'en' ? 'selected' : '' }}>English</option>
                    <option value="es" {{ old('locale', $configuracoes['locale']) == 'es' ? 'selected' : '' }}>Español</option>
                </x-select>

                <x-input label="Limite de Upload (MB)" name="limite_upload" type="number" :value="old('limite_upload', $configuracoes['limite_upload'])" required />
            </x-card>

            <x-card>
                <x-slot:header>
                    <h3 class="text-base font-semibold text-gray-800">
                        <i class="fas fa-sliders-h text-alert-primary mr-2"></i>Modo & Manutenção
                    </h3>
                </x-slot:header>

                <div class="space-y-4">
                    @foreach([
                        ['name' => 'debug_mode', 'label' => 'Modo Debug', 'value' => old('debug_mode', $configuracoes['debug_mode'])],
                        ['name' => 'manutencao', 'label' => 'Modo Manutenção', 'value' => old('manutencao', $configuracoes['manutencao'])],
                    ] as $toggle)
                        <div class="flex items-center justify-between rounded-lg border border-gray-200 p-3"
                             x-data="{ on: {{ $toggle['value'] ? 'true' : 'false' }} }">
                            <span class="text-sm font-medium text-gray-700">{{ $toggle['label'] }}</span>
                            <label class="relative inline-flex cursor-pointer items-center">
                                <input type="checkbox" name="{{ $toggle['name'] }}" value="1" class="sr-only"
                                       x-model="on" @if($toggle['value']) checked @endif>
                                <button type="button" @click="on = !on"
                                    :class="on ? 'bg-alert-primary' : 'bg-gray-300'"
                                    class="relative h-6 w-11 rounded-full transition-colors">
                                    <span :class="on ? 'translate-x-5' : 'translate-x-0.5'"
                                        class="absolute top-0.5 left-0 h-5 w-5 rounded-full bg-white shadow transition-transform"></span>
                                </button>
                            </label>
                        </div>
                    @endforeach
                </div>
            </x-card>
        </div>

        <div x-show="tab === 'dados'" x-cloak class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            <x-card class="lg:col-span-2">
                <x-slot:header>
                    <h3 class="text-base font-semibold text-gray-800">
                        <i class="fas fa-bell text-alert-primary mr-2"></i>Notificações & Backup
                    </h3>
                </x-slot:header>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach([
                        ['name' => 'backup_automatico', 'label' => 'Backup Automático', 'value' => old('backup_automatico', $configuracoes['backup_automatico'])],
                        ['name' => 'notificacoes_email', 'label' => 'Notificações por Email', 'value' => old('notificacoes_email', $configuracoes['notificacoes_email'])],
                        ['name' => 'notificacoes_push', 'label' => 'Notificações Push', 'value' => old('notificacoes_push', $configuracoes['notificacoes_push'])],
                    ] as $toggle)
                        <div class="flex items-center justify-between rounded-lg border border-gray-200 p-3"
                             x-data="{ on: {{ $toggle['value'] ? 'true' : 'false' }} }">
                            <span class="text-sm font-medium text-gray-700">{{ $toggle['label'] }}</span>
                            <label class="relative inline-flex cursor-pointer items-center">
                                <input type="checkbox" name="{{ $toggle['name'] }}" value="1" class="sr-only"
                                       x-model="on" @if($toggle['value']) checked @endif>
                                <button type="button" @click="on = !on"
                                    :class="on ? 'bg-alert-primary' : 'bg-gray-300'"
                                    class="relative h-6 w-11 rounded-full transition-colors">
                                    <span :class="on ? 'translate-x-5' : 'translate-x-0.5'"
                                        class="absolute top-0.5 left-0 h-5 w-5 rounded-full bg-white shadow transition-transform"></span>
                                </button>
                            </label>
                        </div>
                    @endforeach
                </div>
            </x-card>

            <x-card>
                <x-slot:header>
                    <h3 class="text-base font-semibold text-gray-800">Status</h3>
                </x-slot:header>
                <div class="space-y-2 text-sm text-gray-600">
                    <div class="flex items-center justify-between">
                        <span>Backup automático</span>
                        <x-badge :variant="$configuracoes['backup_automatico'] ? 'success' : 'secondary'">
                            {{ $configuracoes['backup_automatico'] ? 'Ativo' : 'Inativo' }}
                        </x-badge>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Email</span>
                        <x-badge :variant="$configuracoes['notificacoes_email'] ? 'success' : 'secondary'">
                            {{ $configuracoes['notificacoes_email'] ? 'Ativo' : 'Inativo' }}
                        </x-badge>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Push</span>
                        <x-badge :variant="$configuracoes['notificacoes_push'] ? 'success' : 'secondary'">
                            {{ $configuracoes['notificacoes_push'] ? 'Ativo' : 'Inativo' }}
                        </x-badge>
                    </div>
                </div>
            </x-card>
        </div>

        <div class="mt-6 flex flex-wrap gap-2">
            <x-button type="submit" variant="primary">
                <i class="fas fa-save"></i> Salvar Configurações
            </x-button>
        </div>
    </form>
</div>
@endsection
