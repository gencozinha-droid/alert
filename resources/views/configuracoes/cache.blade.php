@extends('layouts.app')

@section('title', 'Gerenciar Cache')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-page-header
        title="Gerenciar Cache"
        subtitle="Limpe e monitore os caches da aplicação"
        icon="broom"
    >
        <x-slot:actions>
            <x-button href="{{ route('configuracoes.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>
    </x-page-header>

    @if(session('success'))
        <x-alert variant="success">{{ session('success') }}</x-alert>
    @endif

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        <x-card>
            <x-slot:header>
                <h3 class="text-base font-semibold text-gray-800">
                    <i class="fas fa-trash text-amber-500 mr-2"></i>Limpar Cache
                </h3>
            </x-slot:header>
            <p class="mb-4 text-sm text-gray-600">
                Limpar o cache pode melhorar o desempenho do sistema, mas pode causar
                uma pequena lentidão na primeira requisição após a limpeza.
            </p>
            <x-confirm-form action="{{ route('configuracoes.limpar-cache') }}" method="POST" message="Tem certeza que deseja limpar todo o cache?">
                @csrf
                <x-button type="submit" variant="warning">
                    <i class="fas fa-broom"></i> Limpar Todo o Cache
                </x-button>
            </x-confirm-form>
        </x-card>

        <x-card class="lg:col-span-2">
            <x-slot:header>
                <h3 class="text-base font-semibold text-gray-800">
                    <i class="fas fa-info-circle text-cyan-600 mr-2"></i>Status do Cache
                </h3>
            </x-slot:header>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach([
                    ['icon' => 'database', 'label' => 'Cache de Aplicação', 'variant' => 'info'],
                    ['icon' => 'route', 'label' => 'Cache de Rotas', 'variant' => 'success'],
                    ['icon' => 'eye', 'label' => 'Cache de Views', 'variant' => 'warning'],
                    ['icon' => 'cog', 'label' => 'Cache de Config', 'variant' => 'primary'],
                ] as $item)
                    <div class="flex items-center gap-3 rounded-lg border border-gray-200 p-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gray-100">
                            <i class="fas fa-{{ $item['icon'] }} text-alert-primary"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-800">{{ $item['label'] }}</p>
                            <x-badge :variant="$item['variant']">Ativo</x-badge>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-card>
    </div>

    <x-card class="mt-4">
        <x-slot:header>
            <h3 class="text-base font-semibold text-gray-800">
                <i class="fas fa-tools text-alert-primary mr-2"></i>Comandos Artisan
            </h3>
        </x-slot:header>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            @foreach([
                ['icon' => 'route', 'title' => 'Cache de Rotas', 'desc' => 'Limpa o cache de rotas', 'variant' => 'outline-primary'],
                ['icon' => 'eye', 'title' => 'Cache de Views', 'desc' => 'Limpa o cache de views', 'variant' => 'outline-primary'],
                ['icon' => 'cog', 'title' => 'Cache de Config', 'desc' => 'Limpa o cache de configurações', 'variant' => 'outline-primary'],
            ] as $cmd)
                <div class="rounded-lg border border-gray-200 p-4 text-center">
                    <i class="fas fa-{{ $cmd['icon'] }} mb-2 text-2xl text-alert-primary"></i>
                    <h6 class="font-semibold text-gray-800">{{ $cmd['title'] }}</h6>
                    <p class="mt-1 text-xs text-gray-500">{{ $cmd['desc'] }}</p>
                    <x-button variant="{{ $cmd['variant'] }}" size="sm" class="mt-3" disabled>
                        <i class="fas fa-play"></i> Executar
                    </x-button>
                </div>
            @endforeach
        </div>
    </x-card>

    <x-alert variant="info" class="mt-4">
        <h5 class="mb-2 font-semibold"><i class="fas fa-info-circle"></i> Dicas sobre Cache</h5>
        <ul class="list-inside list-disc space-y-1 text-sm">
            <li><strong>Cache de Aplicação:</strong> Armazena dados frequentemente acessados</li>
            <li><strong>Cache de Rotas:</strong> Acelera o roteamento da aplicação</li>
            <li><strong>Cache de Views:</strong> Melhora o tempo de renderização</li>
            <li><strong>Cache de Config:</strong> Otimiza o carregamento de configurações</li>
        </ul>
        <p class="mt-2 text-sm">
            <strong>Nota:</strong> Em desenvolvimento, mantenha o cache desabilitado para facilitar o debug.
            Em produção, mantenha habilitado para melhor performance.
        </p>
    </x-alert>
</div>
@endsection
