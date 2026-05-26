@extends('layouts.app')

@section('title', 'Registros de Atividades - ALERT')
@section('page-title', 'Registros de Atividades')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-clipboard-list text-alert-primary"></i>
                Agenda de Registros
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('registros.create') }}" variant="primary" size="sm">
                <i class="fas fa-plus"></i> Novo Registro
            </x-button>
            <x-button href="{{ route('registros.relatorio') }}" variant="info" size="sm">
                <i class="fas fa-chart-bar"></i> Relatório
            </x-button>
        </x-slot:actions>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="flex items-center gap-3 rounded-lg bg-blue-50 p-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-600 text-white">
                    <i class="fas fa-clipboard"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-600">Total de Registros</p>
                    <p class="text-xl font-bold text-gray-900">{{ number_format($totalRegistros) }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3 rounded-lg bg-green-50 p-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-green-600 text-white">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-600">Este Mês</p>
                    <p class="text-xl font-bold text-gray-900">{{ number_format($registrosEsteMes) }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3 rounded-lg bg-cyan-50 p-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-cyan-600 text-white">
                    <i class="fas fa-camera"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-600">Com Fotos</p>
                    <p class="text-xl font-bold text-gray-900">{{ number_format($registrosComFotos) }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3 rounded-lg bg-amber-50 p-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-amber-500 text-white">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-600">Com Documentos</p>
                    <p class="text-xl font-bold text-gray-900">{{ number_format($registrosComDocumentos) }}</p>
                </div>
            </div>
        </div>

        <x-card title="Filtros" icon="filter" class="mb-6">
            <form method="GET" action="{{ route('registros.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-3">
                    <x-select label="Tipo de Atividade" name="tipo" >
                        <option value="">Todos</option>
                        <option value="visita" {{ request('tipo') == 'visita' ? 'selected' : '' }}>Visita</option>
                        <option value="evento" {{ request('tipo') == 'evento' ? 'selected' : '' }}>Evento</option>
                        <option value="reuniao" {{ request('tipo') == 'reuniao' ? 'selected' : '' }}>Reunião</option>
                        <option value="campanha" {{ request('tipo') == 'campanha' ? 'selected' : '' }}>Campanha</option>
                        <option value="outro" {{ request('tipo') == 'outro' ? 'selected' : '' }}>Outro</option>
                    </x-select>
                </div>
                <div class="md:col-span-3">
                    <x-input label="Data Início" name="data_inicio" type="date" :value="request('data_inicio')" />
                </div>
                <div class="md:col-span-3">
                    <x-input label="Data Fim" name="data_fim" type="date" :value="request('data_fim')" />
                </div>
                <div class="md:col-span-3 flex items-end gap-2">
                    <x-button type="submit" variant="primary">
                        <i class="fas fa-search"></i> Filtrar
                    </x-button>
                    <x-button href="{{ route('registros.index') }}" variant="secondary">
                        <i class="fas fa-times"></i> Limpar
                    </x-button>
                </div>
            </form>
        </x-card>

        <x-card title="Registros de Atividades" icon="list">
            @if($registros->count() > 0)
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($registros as $registro)
                        <div class="flex h-full flex-col overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                            <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3">
                                <x-badge variant="{{ $registro->tipo_atividade_color }}">
                                    <i class="{{ $registro->tipo_atividade_icon }}"></i>
                                    {{ $registro->tipo_atividade_label }}
                                </x-badge>
                                <div class="relative" x-data="{ open: false }">
                                    <button type="button" class="rounded border border-gray-300 px-2 py-1 text-sm text-gray-600 hover:bg-gray-50" @click="open = !open">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 z-10 mt-1 w-44 rounded-lg border border-gray-200 bg-white py-1 shadow-lg">
                                        <a href="{{ route('registros.show', $registro->id) }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                            <i class="fas fa-eye"></i> Ver Detalhes
                                        </a>
                                        <a href="{{ route('registros.edit', $registro->id) }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        <hr class="my-1 border-gray-200">
                                        <x-confirm-form action="{{ route('registros.destroy', $registro->id) }}" method="DELETE" message="Tem certeza que deseja excluir este registro?" class="w-full">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                <i class="fas fa-trash"></i> Excluir
                                            </button>
                                        </x-confirm-form>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-1 flex-col p-4">
                                <h6 class="mb-2 font-semibold text-gray-900">{{ $registro->titulo }}</h6>
                                <p class="mb-2 text-xs text-gray-500">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $registro->bairro->nome ?? 'N/A' }}
                                </p>
                                <p class="mb-4 flex-1 text-sm text-gray-600">{{ Str::limit($registro->descricao, 100) }}</p>

                                <div class="mb-4 grid grid-cols-3 gap-2 text-center text-xs text-gray-500">
                                    <div>
                                        <i class="fas fa-calendar"></i>
                                        {{ $registro->formatted_data }}
                                    </div>
                                    <div>
                                        @if($registro->duracao)
                                            <i class="fas fa-clock"></i>
                                            {{ $registro->duracao }}
                                        @endif
                                    </div>
                                    <div>
                                        <i class="fas fa-user"></i>
                                        {{ $registro->apoiadores_count }}
                                    </div>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div class="flex flex-wrap gap-1">
                                        @if($registro->fotos_count > 0)
                                            <x-badge variant="info">
                                                <i class="fas fa-camera"></i> {{ $registro->fotos_count }} foto(s)
                                            </x-badge>
                                        @endif
                                        @if($registro->documentos_count > 0)
                                            <x-badge variant="warning">
                                                <i class="fas fa-file"></i> {{ $registro->documentos_count }} doc(s)
                                            </x-badge>
                                        @endif
                                    </div>
                                    <span class="text-xs text-gray-500">
                                        <i class="fas fa-user"></i> {{ $registro->user->name ?? 'N/A' }}
                                    </span>
                                </div>
                            </div>

                            @if($registro->fotos && count($registro->fotos) > 0)
                                <div class="grid grid-cols-3 border-t border-gray-200">
                                    @foreach(array_slice($registro->fotos, 0, 3) as $index => $foto)
                                        <button type="button"
                                            class="h-20 overflow-hidden"
                                            @click="$dispatch('open-modal', { name: 'foto-modal', title: @js($registro->titulo), src: @js(Storage::url($foto)) })">
                                            <img src="{{ Storage::url($foto) }}" class="h-full w-full object-cover" alt="Foto {{ $index + 1 }}">
                                        </button>
                                    @endforeach
                                    @if(count($registro->fotos) > 3)
                                        <div class="flex h-20 items-center justify-center bg-gray-800 text-sm text-white">
                                            +{{ count($registro->fotos) - 3 }}
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex justify-center">
                    {{ $registros->links() }}
                </div>
            @else
                <div class="py-12 text-center">
                    <i class="fas fa-clipboard mb-3 text-4xl text-gray-300"></i>
                    <p class="font-semibold text-gray-700">Nenhum registro encontrado</p>
                    <p class="mb-4 text-sm text-gray-500">Comece criando seu primeiro registro de atividade.</p>
                    <x-button href="{{ route('registros.create') }}" variant="primary">
                        <i class="fas fa-plus"></i> Criar Primeiro Registro
                    </x-button>
                </div>
            @endif
        </x-card>
    </x-card>

    <x-modal name="foto-modal" maxWidth="4xl">
        <img x-bind:src="modalSrc" class="mx-auto max-h-[70vh] rounded object-contain" alt="Foto">
    </x-modal>
</div>
@endsection
