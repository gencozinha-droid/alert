@extends('layouts.app')

@section('title', 'Timeline - ' . $apoiador->nome . ' - ALERT')
@section('page-title', 'Timeline de Interações')

@section('content')
@php
    $tipoMarker = fn($tipo) => match($tipo ?? '') {
        'engajamento' => 'bg-blue-600 border-blue-600',
        'registro' => 'bg-green-600 border-green-600',
        'reclamacao' => 'bg-red-600 border-red-600',
        'tarefa' => 'bg-amber-500 border-amber-500',
        'obra' => 'bg-cyan-600 border-cyan-600',
        default => 'bg-alert-primary border-alert-primary',
    };
@endphp
<div class="mx-auto max-w-7xl p-4">
    <x-card class="mb-6">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-center">
            <div class="flex items-center gap-4 lg:col-span-8">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-100 text-3xl text-alert-primary">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $apoiador->nome }}</h2>
                    <p class="text-sm text-gray-500">
                        <i class="fas fa-map-marker-alt"></i>
                        {{ $apoiador->bairro->nome ?? 'Bairro não informado' }}
                    </p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <x-badge variant="primary">{{ $apoiador->telefone }}</x-badge>
                        <x-badge variant="info">{{ $apoiador->email }}</x-badge>
                        <x-badge variant="{{ $apoiador->ativo ? 'success' : 'danger' }}">{{ $apoiador->ativo ? 'Ativo' : 'Inativo' }}</x-badge>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-4 text-center lg:col-span-4">
                <div>
                    <p class="text-2xl font-bold text-alert-primary">{{ $estatisticas['total_engajamentos'] }}</p>
                    <p class="text-xs text-gray-500">Interações</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-green-600">{{ $estatisticas['total_registros'] }}</p>
                    <p class="text-xs text-gray-500">Atividades</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-amber-600">{{ $estatisticas['media_pontuacao'] }}</p>
                    <p class="text-xs text-gray-500">Pontuação</p>
                </div>
            </div>
        </div>
    </x-card>

    <div class="mb-6 grid grid-cols-2 gap-4 md:grid-cols-4">
        @foreach([
            ['label' => 'Engajamentos', 'value' => $estatisticas['total_engajamentos'], 'bg' => 'bg-blue-50', 'icon' => 'bg-blue-600', 'fa' => 'comments'],
            ['label' => 'Atividades', 'value' => $estatisticas['total_registros'], 'bg' => 'bg-green-50', 'icon' => 'bg-green-600', 'fa' => 'clipboard-list'],
            ['label' => 'Reclamações', 'value' => $estatisticas['total_reclamacoes'], 'bg' => 'bg-red-50', 'icon' => 'bg-red-600', 'fa' => 'exclamation-triangle'],
            ['label' => 'Tarefas', 'value' => $estatisticas['total_tarefas'], 'bg' => 'bg-cyan-50', 'icon' => 'bg-cyan-600', 'fa' => 'tasks'],
        ] as $stat)
            <div class="flex items-center gap-3 rounded-lg {{ $stat['bg'] }} p-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg {{ $stat['icon'] }} text-white">
                    <i class="fas fa-{{ $stat['fa'] }}"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-600">{{ $stat['label'] }}</p>
                    <p class="text-xl font-bold text-gray-900">{{ $stat['value'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <x-card title="Timeline de Interações - {{ $apoiador->nome }}" icon="clock">
        @if($timeline->count() > 0)
            <div class="relative space-y-6 pl-12 before:absolute before:bottom-0 before:left-[23px] before:top-0 before:w-0.5 before:bg-gray-200">
                @foreach($timeline as $item)
                    @php
                        $marker = $tipoMarker($item['tipo'] ?? null);
                        $borderColor = explode(' ', $marker)[1] ?? 'border-alert-primary';
                    @endphp
                    <div class="relative">
                        <div class="absolute -left-12 flex h-10 w-10 items-center justify-center rounded-full text-xs text-white {{ explode(' ', $marker)[0] }}">
                            <i class="fas fa-circle"></i>
                        </div>
                        <div class="rounded-lg border border-gray-200 border-l-4 {{ $borderColor }} bg-white p-4 shadow-sm transition hover:shadow-md">
                            <div class="mb-3 flex flex-wrap items-start justify-between gap-2">
                                <h6 class="font-semibold text-gray-900">{{ $item['titulo'] }}</h6>
                                <div class="flex flex-wrap items-center gap-2">
                                    @if(isset($item['status']))
                                        <x-badge variant="info">{{ ucfirst($item['status']) }}</x-badge>
                                    @endif
                                    @if(isset($item['prioridade']))
                                        <x-badge variant="warning">{{ ucfirst($item['prioridade']) }}</x-badge>
                                    @endif
                                    <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($item['data'])->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600">{{ $item['descricao'] }}</p>

                            @if(isset($item['pontuacao']))
                                <div class="mt-3">
                                    <p class="mb-1 text-xs text-gray-500">Pontuação: {{ $item['pontuacao'] }}/10</p>
                                    <div class="h-2 overflow-hidden rounded-full bg-gray-200">
                                        <div class="h-full rounded-full bg-amber-500" style="width: {{ ($item['pontuacao'] / 10) * 100 }}%"></div>
                                    </div>
                                </div>
                            @endif

                            @if(isset($item['duracao']))
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-clock"></i> Duração: {{ $item['duracao'] }} minutos
                                </p>
                            @endif

                            @if(isset($item['percentual']))
                                <div class="mt-3">
                                    <p class="mb-1 text-xs text-gray-500">Progresso: {{ $item['percentual'] }}%</p>
                                    <div class="h-2 overflow-hidden rounded-full bg-gray-200">
                                        <div class="h-full rounded-full bg-green-500" style="width: {{ $item['percentual'] }}%"></div>
                                    </div>
                                </div>
                            @endif

                            @if(isset($item['fotos']) && !empty($item['fotos']))
                                <div class="mt-3">
                                    <p class="mb-2 text-xs text-gray-500">Fotos:</p>
                                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                                        @foreach($item['fotos'] as $foto)
                                            <img src="{{ asset('storage/' . $foto) }}" class="max-h-24 rounded border border-gray-200 object-cover" alt="Foto da atividade">
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-8 text-center">
                <i class="fas fa-clock mb-3 text-4xl text-gray-300"></i>
                <h5 class="font-semibold text-gray-700">Nenhuma interação registrada</h5>
                <p class="text-gray-500">Este apoiador ainda não possui interações registradas no sistema.</p>
            </div>
        @endif
    </x-card>
</div>
@endsection
