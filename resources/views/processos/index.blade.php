@extends('layouts.app')

@section('title', 'Processos')

@section('content')
<div class="mx-auto max-w-7xl p-4" x-data="processosBoard()">
    <x-card>
        <x-slot:header>
            <div>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-cogs text-alert-primary"></i>
                    Processos
                </h3>
                <p class="mt-1 text-sm text-gray-500">Gerencie obras, impedimentos, reclamações, solicitações e entregas de forma unificada</p>
            </div>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('processos.create') }}" variant="primary"><i class="fas fa-plus"></i> Novo Processo</x-button>
            <x-button href="{{ route('processos.relatorio') }}" variant="secondary"><i class="fas fa-chart-bar"></i> Relatório</x-button>
        </x-slot:actions>

        <div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach([
                ['label' => 'Total', 'value' => $estatisticas['total'], 'bg' => 'bg-blue-50', 'icon' => 'bg-blue-600'],
                ['label' => 'Obras', 'value' => $estatisticas['obras'], 'bg' => 'bg-cyan-50', 'icon' => 'bg-cyan-600'],
                ['label' => 'Impedimentos', 'value' => $estatisticas['impedimentos'], 'bg' => 'bg-amber-50', 'icon' => 'bg-amber-500'],
                ['label' => 'Reclamações', 'value' => $estatisticas['reclamacoes'], 'bg' => 'bg-red-50', 'icon' => 'bg-red-600'],
                ['label' => 'Entregas', 'value' => $estatisticas['entregas'], 'bg' => 'bg-green-50', 'icon' => 'bg-green-600'],
                ['label' => 'Urgentes', 'value' => $estatisticas['urgentes'], 'bg' => 'bg-gray-100', 'icon' => 'bg-gray-600'],
            ] as $stat)
                <div class="flex items-center gap-2 rounded-lg {{ $stat['bg'] }} p-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg {{ $stat['icon'] }} text-sm font-bold text-white">{{ $stat['value'] }}</div>
                    <span class="text-xs font-medium text-gray-600">{{ $stat['label'] }}</span>
                </div>
            @endforeach
        </div>

        <x-card title="Filtros Avançados" icon="filter" class="mb-6">
            <form method="GET" action="{{ route('processos.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-2">
                    <x-select label="Subtipo" name="subtipo">
                        <option value="">Todos os tipos</option>
                        @foreach($subtipos as $value => $label)
                            <option value="{{ $value }}" {{ request('subtipo') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-2">
                    <x-select label="Status" name="status">
                        <option value="">Todos os status</option>
                        @foreach($status as $value => $label)
                            <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-2">
                    <x-select label="Fase" name="fase">
                        <option value="">Todas as fases</option>
                        @foreach($fases as $value => $label)
                            <option value="{{ $value }}" {{ request('fase') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-2">
                    <x-select label="Bairro" name="bairro">
                        <option value="">Todos os bairros</option>
                        @foreach($bairros as $value => $label)
                            <option value="{{ $value }}" {{ request('bairro') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-2">
                    <x-input label="Buscar" name="search" :value="request('search')" placeholder="Título, descrição..." />
                </div>
                <div class="md:col-span-2 flex items-end gap-2">
                    <x-button type="submit" variant="primary"><i class="fas fa-search"></i> Filtrar</x-button>
                    <x-button href="{{ route('processos.index') }}" variant="secondary"><i class="fas fa-times"></i></x-button>
                </div>
            </form>
        </x-card>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse($processos as $processo)
                @php
                    $faseBg = match($processo->getFaseColor()) {
                        'info' => 'bg-cyan-600', 'warning' => 'bg-amber-500', 'danger' => 'bg-red-600',
                        'success' => 'bg-green-600', 'primary' => 'bg-alert-primary', default => 'bg-gray-500',
                    };
                @endphp
                <div class="flex h-full flex-col overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3">
                        <div class="flex items-center gap-3">
                            <i class="{{ $processo->getSubtipoIcon() }} text-xl text-alert-primary"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $processo->getSubtipoLabel() }}</p>
                                <p class="text-xs text-gray-500">{{ $processo->bairro ?: 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-1">
                            <x-badge variant="{{ $processo->getStatusColor() }}">{{ $processo->getStatusLabel() }}</x-badge>
                            <x-badge variant="{{ $processo->getFaseColor() }}">{{ $processo->getFaseLabel() }}</x-badge>
                        </div>
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <h4 class="mb-2 font-semibold text-gray-900">{{ $processo->titulo }}</h4>
                        <p class="mb-3 text-sm text-gray-500">{{ Str::limit($processo->descricao, 120) }}</p>
                        <p class="mb-3 text-sm text-gray-600"><i class="fas fa-user"></i> {{ $processo->responsavel ?: 'Não definido' }}</p>
                        <div class="mb-3">
                            <div class="mb-1 flex justify-between text-xs text-gray-500">
                                <span>Progresso da Fase</span>
                                <span class="font-semibold">{{ $processo->getProgressoPercentual() }}%</span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-gray-200">
                                <div class="h-2 rounded-full {{ $faseBg }}" style="width: {{ $processo->getProgressoPercentual() }}%"></div>
                            </div>
                        </div>
                        @if($processo->tags)
                            <div class="mb-3 flex flex-wrap gap-1">
                                @foreach(array_slice($processo->tags, 0, 3) as $tag)
                                    <x-badge variant="secondary">{{ $tag }}</x-badge>
                                @endforeach
                            </div>
                        @endif
                        <div class="mt-auto flex flex-wrap gap-2 border-t border-gray-100 pt-3">
                            <x-button href="{{ route('processos.show', $processo) }}" variant="primary" size="sm" class="flex-1"><i class="fas fa-eye"></i> Ver</x-button>
                            @if($processo->podeAvancarFase())
                                <x-button type="button" variant="success" size="sm" @click="processoIdAtual = {{ $processo->id }}; $dispatch('open-modal', 'avancar-fase')" title="Avançar Fase">
                                    <i class="fas fa-forward"></i>
                                </x-button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center">
                    <i class="fas fa-inbox mb-3 text-5xl text-gray-300"></i>
                    <h5 class="font-semibold text-gray-700">Nenhum processo encontrado</h5>
                    <p class="mb-4 text-gray-500">Crie seu primeiro processo para começar.</p>
                    <x-button href="{{ route('processos.create') }}" variant="primary"><i class="fas fa-plus"></i> Criar Primeiro Processo</x-button>
                </div>
            @endforelse
        </div>

        @if($processos->hasPages())
            <div class="mt-4 flex justify-center">{{ $processos->links() }}</div>
        @endif
    </x-card>

    <x-modal name="avancar-fase" title="Avançar Fase">
        <form @submit.prevent="avancarFase($event)">
            <x-textarea label="Comentário sobre a mudança de fase" name="comentario" rows="4" placeholder="Descreva o que foi realizado nesta fase..." />
            <p class="-mt-2 mb-4 text-xs text-gray-500">Este comentário será registrado no histórico do processo.</p>
            <div class="flex justify-end gap-2">
                <x-button type="button" variant="secondary" @click="$dispatch('close-modal', 'avancar-fase')">Cancelar</x-button>
                <x-button type="submit" variant="primary"><i class="fas fa-forward"></i> Avançar Fase</x-button>
            </div>
        </form>
    </x-modal>
</div>
@endsection
