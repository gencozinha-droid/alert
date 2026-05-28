@extends('layouts.app')

@section('title', 'Área Administrativa')

@section('content')
<div class="mx-auto max-w-7xl p-4 lg:p-6">

    {{-- Cabeçalho --}}
    <div class="mb-8 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-1 flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-alert-primary text-white shadow">
                    <i class="fas fa-tools text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Área Administrativa</h1>
                    <p class="text-sm text-gray-500">Gerencie todos os elementos do Sistema ALERT</p>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <i class="fas fa-clock"></i>
            <span>{{ now()->format('d/m/Y H:i') }}</span>
        </div>
    </div>

    @if(session('success'))
        <x-alert variant="success" class="mb-6">{{ session('success') }}</x-alert>
    @endif

    {{-- Cards de estatísticas --}}
    <div class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="rounded-xl border border-sky-100 bg-sky-50 p-4 text-center">
            <div class="text-3xl font-extrabold text-sky-600">{{ $stats['usuarios'] }}</div>
            <div class="mt-1 text-xs font-medium text-sky-700">Usuários cadastrados</div>
        </div>
        <div class="rounded-xl border border-violet-100 bg-violet-50 p-4 text-center">
            <div class="text-3xl font-extrabold text-violet-600">{{ $stats['configs'] }}</div>
            <div class="mt-1 text-xs font-medium text-violet-700">Configurações salvas</div>
        </div>
        <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-4 text-center">
            <div class="text-3xl font-extrabold text-emerald-600">
                <i class="fas fa-check-circle text-2xl"></i>
            </div>
            <div class="mt-1 text-xs font-medium text-emerald-700">Sistema ativo</div>
        </div>
        <div class="rounded-xl border border-amber-100 bg-amber-50 p-4 text-center">
            <div class="text-3xl font-extrabold text-amber-600">
                <i class="fas fa-shield-alt text-2xl"></i>
            </div>
            <div class="mt-1 text-xs font-medium text-amber-700">ALERT v1.0</div>
        </div>
    </div>

    {{-- Grid de módulos administrativos --}}
    <h2 class="mb-4 text-lg font-semibold text-gray-800">
        <i class="fas fa-th-large mr-2 text-alert-primary"></i>Módulos Administrativos
    </h2>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($modulos as $modulo)
            @if($modulo['disponivel'])
                <a href="{{ $modulo['rota'] }}"
                   class="group relative flex flex-col gap-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-alert-primary hover:shadow-md">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl {{ $modulo['bg'] }} transition group-hover:scale-105">
                            <i class="fas {{ $modulo['icone'] }} text-xl {{ $modulo['cor'] }}"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 group-hover:text-alert-primary">{{ $modulo['titulo'] }}</h3>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-gray-500">{{ $modulo['descricao'] }}</p>
                    <div class="mt-auto flex items-center gap-1 text-xs font-semibold text-alert-primary opacity-0 transition group-hover:opacity-100">
                        <span>Acessar</span>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            @else
                <div class="relative flex flex-col gap-3 rounded-xl border border-dashed border-gray-200 bg-gray-50 p-5 opacity-60">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl {{ $modulo['bg'] }}">
                            <i class="fas {{ $modulo['icone'] }} text-xl {{ $modulo['cor'] }}"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-700">{{ $modulo['titulo'] }}</h3>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-gray-400">{{ $modulo['descricao'] }}</p>
                    <span class="absolute right-4 top-4 rounded-full bg-gray-200 px-2 py-0.5 text-xs font-semibold text-gray-500">
                        Em breve
                    </span>
                </div>
            @endif
        @endforeach
    </div>

    {{-- Acesso rápido --}}
    <div class="mt-10">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">
            <i class="fas fa-bolt mr-2 text-amber-500"></i>Acesso Rápido
        </h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('layout-configs.edit') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-alert-primary hover:text-white hover:border-alert-primary">
                <i class="fas fa-palette"></i> Configurar Footer
            </a>
            <a href="{{ route('layout-configs.edit') }}#social"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-alert-primary hover:text-white hover:border-alert-primary">
                <i class="fas fa-share-alt"></i> Redes Sociais
            </a>
            <a href="{{ route('usuarios.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-alert-primary hover:text-white hover:border-alert-primary">
                <i class="fas fa-user-plus"></i> Novo Usuário
            </a>
            <a href="{{ route('configuracoes.limpar-cache') }}"
               onclick="return confirm('Deseja limpar o cache do sistema?')"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-amber-500 hover:text-white hover:border-amber-500">
                <i class="fas fa-broom"></i> Limpar Cache
            </a>
            <a href="{{ route('backup.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-emerald-600 hover:text-white hover:border-emerald-600">
                <i class="fas fa-download"></i> Criar Backup
            </a>
            <a href="{{ route('banner.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-rose-600 hover:text-white hover:border-rose-600">
                <i class="fas fa-image"></i> Editar Banner
            </a>
        </div>
    </div>
</div>
@endsection
