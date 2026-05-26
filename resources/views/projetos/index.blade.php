@extends('layouts.app')

@section('title', 'Projetos e Ações')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <div>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-project-diagram text-alert-primary"></i>
                    Projetos e Ações
                </h3>
                <p class="mt-1 text-sm text-gray-500">Gerencie obras, impedimentos, reclamações, solicitações e entregas</p>
            </div>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('projetos.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Novo Projeto
            </x-button>
            <x-button href="{{ route('projetos.relatorio') }}" variant="secondary">
                <i class="fas fa-chart-bar"></i> Relatório
            </x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success" class="mb-4">{{ session('success') }}</x-alert>
        @endif

        <div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach([
                ['label' => 'Total', 'value' => $estatisticas['total'], 'bg' => 'bg-blue-50', 'icon' => 'bg-blue-600'],
                ['label' => 'Obras', 'value' => $estatisticas['obras'], 'bg' => 'bg-cyan-50', 'icon' => 'bg-cyan-600'],
                ['label' => 'Impedimentos', 'value' => $estatisticas['impedimentos'], 'bg' => 'bg-amber-50', 'icon' => 'bg-amber-500'],
                ['label' => 'Reclamações', 'value' => $estatisticas['reclamacoes'], 'bg' => 'bg-red-50', 'icon' => 'bg-red-600'],
                ['label' => 'Entregas', 'value' => $estatisticas['entregas'], 'bg' => 'bg-green-50', 'icon' => 'bg-green-600'],
                ['label' => 'Urgentes', 'value' => $estatisticas['urgentes'], 'bg' => 'bg-gray-100', 'icon' => 'bg-gray-600'],
            ] as $stat)
                <div class="flex items-center gap-3 rounded-lg {{ $stat['bg'] }} p-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg {{ $stat['icon'] }} text-white text-sm font-bold">
                        {{ $stat['value'] }}
                    </div>
                    <p class="text-xs font-medium text-gray-600">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>

        <x-card title="Filtros" icon="filter" class="mb-6">
            <form method="GET" action="{{ route('projetos.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-3">
                    <x-select label="Tipo" name="tipo" >
                        <option value="">Todos os tipos</option>
                        @foreach($tipos as $value => $label)
                            <option value="{{ $value }}" {{ request('tipo') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-3">
                    <x-select label="Status" name="status" >
                        <option value="">Todos os status</option>
                        @foreach($status as $value => $label)
                            <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-3">
                    <x-select label="Bairro" name="bairro" >
                        <option value="">Todos os bairros</option>
                        @foreach($bairros as $value => $label)
                            <option value="{{ $value }}" {{ request('bairro') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-3">
                    <x-input label="Buscar" name="search" :value="request('search')" placeholder="Título, descrição..." />
                </div>
                <div class="col-span-12 flex flex-wrap gap-2">
                    <x-button type="submit" variant="primary"><i class="fas fa-search"></i> Filtrar</x-button>
                    <x-button href="{{ route('projetos.index') }}" variant="secondary"><i class="fas fa-times"></i> Limpar</x-button>
                </div>
            </form>
        </x-card>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse($projetos as $projeto)
                @php
                    $headerBg = match($projeto->getTipoColor()) {
                        'info' => 'bg-cyan-600',
                        'warning' => 'bg-amber-500',
                        'danger' => 'bg-red-600',
                        'primary' => 'bg-alert-primary',
                        'success' => 'bg-green-600',
                        default => 'bg-gray-600',
                    };
                    $progressBg = match($projeto->getStatusColor()) {
                        'info' => 'bg-cyan-600',
                        'warning' => 'bg-amber-500',
                        'danger' => 'bg-red-600',
                        'success' => 'bg-green-600',
                        default => 'bg-gray-500',
                    };
                @endphp
                <div class="flex h-full flex-col overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between px-4 py-3 text-white {{ $headerBg }}">
                        <div class="flex items-center gap-2 font-semibold">
                            <i class="{{ $projeto->getTipoIcon() }}"></i>
                            {{ $projeto->getTipoLabel() }}
                        </div>
                        <x-badge variant="{{ $projeto->getStatusColor() }}">{{ $projeto->getStatusLabel() }}</x-badge>
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <h4 class="mb-2 font-semibold text-gray-900">{{ $projeto->titulo }}</h4>
                        <p class="mb-3 text-sm text-gray-500">{{ Str::limit($projeto->descricao, 100) }}</p>
                        <div class="mb-3 grid grid-cols-2 gap-2 text-sm text-gray-500">
                            <span><i class="fas fa-map-marker-alt"></i> {{ $projeto->bairro ?: 'N/A' }}</span>
                            <span><i class="fas fa-user"></i> {{ $projeto->responsavel ?: 'N/A' }}</span>
                        </div>
                        @if($projeto->orcamento)
                            <p class="mb-2 text-sm text-gray-500"><i class="fas fa-dollar-sign"></i> {{ $projeto->formatted_orcamento }}</p>
                        @endif
                        @if($projeto->isEmAndamento() && $projeto->percentual_conclusao)
                            <div class="mb-2">
                                <small class="text-gray-500">Progresso: {{ $projeto->percentual_conclusao }}%</small>
                                <div class="mt-1 h-1.5 w-full rounded-full bg-gray-200">
                                    <div class="h-1.5 rounded-full {{ $progressBg }}" style="width: {{ $projeto->percentual_conclusao }}%"></div>
                                </div>
                            </div>
                        @endif
                        @if($projeto->tags)
                            <div class="mb-3 flex flex-wrap gap-1">
                                @foreach(array_slice($projeto->tags, 0, 3) as $tag)
                                    <x-badge variant="secondary">{{ $tag }}</x-badge>
                                @endforeach
                                @if(count($projeto->tags) > 3)
                                    <x-badge variant="secondary">+{{ count($projeto->tags) - 3 }}</x-badge>
                                @endif
                            </div>
                        @endif
                        <div class="mt-auto flex items-center justify-between border-t border-gray-100 pt-3">
                            <small class="text-gray-500"><i class="fas fa-calendar"></i> {{ $projeto->created_at->format('d/m/Y') }}</small>
                            <div class="flex items-center gap-2">
                                @if($projeto->anexos_count > 0)
                                    <x-badge variant="info"><i class="fas fa-paperclip"></i> {{ $projeto->anexos_count }}</x-badge>
                                @endif
                                <x-button href="{{ route('projetos.show', $projeto) }}" variant="primary" size="sm">
                                    <i class="fas fa-eye"></i> Ver
                                </x-button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center">
                    <i class="fas fa-project-diagram mb-3 text-5xl text-gray-300"></i>
                    <h5 class="font-semibold text-gray-700">Nenhum projeto encontrado</h5>
                    <p class="mb-4 text-gray-500">Crie seu primeiro projeto para começar</p>
                    <x-button href="{{ route('projetos.create') }}" variant="primary">
                        <i class="fas fa-plus"></i> Criar Projeto
                    </x-button>
                </div>
            @endforelse
        </div>

        @if($projetos->hasPages())
            <div class="mt-4 flex justify-center">{{ $projetos->links() }}</div>
        @endif
    </x-card>
</div>
@endsection
