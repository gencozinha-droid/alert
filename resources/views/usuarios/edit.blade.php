@extends('layouts.app')

@section('title', 'Editar Usuário')

@section('content')
<div class="mx-auto max-w-7xl p-4" x-data="{ tab: 'dados' }">
    <x-page-header
        title="Editar Usuário"
        :subtitle="$usuario->name"
        icon="user-edit"
    >
        <x-slot:actions>
            <x-badge :variant="$usuario->ativo ? 'success' : 'danger'">
                {{ $usuario->ativo ? 'Ativo' : 'Inativo' }}
            </x-badge>
            <x-badge variant="primary">
                <i class="{{ $usuario->getRoleIcon() }}"></i>
                {{ $usuario->getRoleLabel() }}
            </x-badge>
        </x-slot:actions>
    </x-page-header>

    <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-6 flex flex-wrap gap-2 border-b border-gray-200 pb-2">
            <button type="button" @click="tab = 'dados'"
                :class="tab === 'dados' ? 'border-alert-primary text-alert-primary' : 'border-transparent text-gray-500'"
                class="border-b-2 px-4 py-2 text-sm font-medium">
                <i class="fas fa-user mr-1"></i> Dados Básicos
            </button>
            <button type="button" @click="tab = 'permissoes'"
                :class="tab === 'permissoes' ? 'border-alert-primary text-alert-primary' : 'border-transparent text-gray-500'"
                class="border-b-2 px-4 py-2 text-sm font-medium">
                <i class="fas fa-shield-alt mr-1"></i> Configurações Avançadas
            </button>
        </div>

        <div x-show="tab === 'dados'" class="grid grid-cols-1 gap-4">
            <x-card>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-6">
                        <x-input label="Nome" name="name" :value="old('name', $usuario->name)" required />
                    </div>
                    <div class="md:col-span-6">
                        <x-input label="E-mail" name="email" type="email" :value="old('email', $usuario->email)" required />
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-6">
                        <x-input label="Nova Senha (deixe em branco para manter)" name="password" type="password" />
                    </div>
                    <div class="md:col-span-6">
                        <x-input label="Confirmar Nova Senha" name="password_confirmation" type="password" />
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-6">
                        <x-select label="Função" name="role"  required>
                            <option value="">Selecione uma função</option>
                            <option value="vereador" {{ old('role', $usuario->role) == 'vereador' ? 'selected' : '' }}>Vereador</option>
                            <option value="assessor" {{ old('role', $usuario->role) == 'assessor' ? 'selected' : '' }}>Assessor</option>
                            <option value="coordenador" {{ old('role', $usuario->role) == 'coordenador' ? 'selected' : '' }}>Coordenador</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-6">
                        <x-input label="Cargo/Função Específica" name="cargo" :value="old('cargo', $usuario->cargo)" />
                    </div>
                </div>
                <div class="mt-2">
                    <x-input label="Usuário Ativo" name="ativo" type="checkbox" :value="old('ativo', $usuario->ativo)" />
                </div>
            </x-card>
        </div>

        <div x-show="tab === 'permissoes'" x-cloak class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @php
                $permissoes = [
                    'Demandas' => [
                        ['id' => 'demandas_view', 'label' => 'Visualizar demandas', 'default' => true],
                        ['id' => 'demandas_create', 'label' => 'Criar demandas', 'default' => in_array($usuario->role, ['vereador', 'coordenador'])],
                        ['id' => 'demandas_edit', 'label' => 'Editar demandas', 'default' => $usuario->role === 'coordenador'],
                    ],
                    'Relatórios' => [
                        ['id' => 'relatorios_view', 'label' => 'Visualizar relatórios', 'default' => true],
                        ['id' => 'relatorios_export', 'label' => 'Exportar relatórios', 'default' => $usuario->role !== 'assessor'],
                    ],
                    'Sistema' => [
                        ['id' => 'config_view', 'label' => 'Acessar configurações', 'default' => $usuario->role === 'coordenador'],
                        ['id' => 'usuarios_manage', 'label' => 'Gerenciar usuários', 'default' => $usuario->role === 'coordenador'],
                        ['id' => 'backup_manage', 'label' => 'Gerenciar backups', 'default' => false],
                    ],
                ];
            @endphp

            @foreach($permissoes as $categoria => $items)
                <x-card>
                    <x-slot:header>
                        <h3 class="text-sm font-semibold text-gray-800">{{ $categoria }}</h3>
                    </x-slot:header>
                    <div class="space-y-3">
                        @foreach($items as $perm)
                            <div class="flex items-center justify-between rounded-lg border border-gray-100 p-2"
                                 x-data="{ on: {{ $perm['default'] ? 'true' : 'false' }} }">
                                <span class="text-sm text-gray-700">{{ $perm['label'] }}</span>
                                <button type="button" @click="on = !on"
                                    :class="on ? 'bg-alert-primary' : 'bg-gray-300'"
                                    class="relative h-6 w-11 shrink-0 rounded-full transition-colors"
                                    aria-label="{{ $perm['label'] }}">
                                    <span :class="on ? 'translate-x-5' : 'translate-x-0.5'"
                                        class="absolute top-0.5 left-0 h-5 w-5 rounded-full bg-white shadow transition-transform"></span>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </x-card>
            @endforeach

            <x-alert variant="info" class="md:col-span-2 lg:col-span-3">
                <i class="fas fa-info-circle"></i>
                Permissões avançadas são definidas pela função do usuário. Alterações futuras serão persistidas via Spatie Permission.
            </x-alert>
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-2">
            <x-button href="{{ route('usuarios.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
            <x-button type="submit" variant="primary">
                <i class="fas fa-save"></i> Atualizar Usuário
            </x-button>
        </div>
    </form>
</div>
@endsection
