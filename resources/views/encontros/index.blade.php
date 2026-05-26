@extends('layouts.app')

@section('title', 'Encontros')

@section('content')
@php $badge = fn($color) => in_array($color, ['success', 'secondary', 'warning', 'info', 'danger', 'primary']) ? $color : 'secondary'; @endphp
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <div>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-calendar-alt text-alert-primary"></i>
                    Encontros
                </h3>
                <p class="mt-1 text-sm text-gray-500">Gestão de encontros com entidades e associações</p>
            </div>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('encontros.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Novo Encontro
            </x-button>
        </x-slot:actions>

        <x-card title="Filtros" icon="filter" class="mb-6">
            <form method="GET" action="{{ route('encontros.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-3">
                    <x-select label="Status" name="status" >
                        <option value="">Todos</option>
                        <option value="agendado" {{ request('status') == 'agendado' ? 'selected' : '' }}>Agendado</option>
                        <option value="realizado" {{ request('status') == 'realizado' ? 'selected' : '' }}>Realizado</option>
                        <option value="cancelado" {{ request('status') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                        <option value="adiado" {{ request('status') == 'adiado' ? 'selected' : '' }}>Adiado</option>
                    </x-select>
                </div>
                <div class="md:col-span-3">
                    <x-select label="Tipo" name="tipo" >
                        <option value="">Todos</option>
                        <option value="reuniao" {{ request('tipo') == 'reuniao' ? 'selected' : '' }}>Reunião</option>
                        <option value="evento" {{ request('tipo') == 'evento' ? 'selected' : '' }}>Evento</option>
                        <option value="visita" {{ request('tipo') == 'visita' ? 'selected' : '' }}>Visita</option>
                        <option value="parceria" {{ request('tipo') == 'parceria' ? 'selected' : '' }}>Parceria</option>
                        <option value="apresentacao" {{ request('tipo') == 'apresentacao' ? 'selected' : '' }}>Apresentação</option>
                    </x-select>
                </div>
                <div class="md:col-span-3">
                    <x-input label="Data Início" name="data_inicio" type="date" :value="request('data_inicio')" />
                </div>
                <div class="md:col-span-3">
                    <x-input label="Data Fim" name="data_fim" type="date" :value="request('data_fim')" />
                </div>
                <div class="md:col-span-12 flex gap-2">
                    <x-button type="submit" variant="primary">
                        <i class="fas fa-search"></i> Filtrar
                    </x-button>
                    <x-button href="{{ route('encontros.index') }}" variant="secondary">
                        <i class="fas fa-times"></i> Limpar
                    </x-button>
                </div>
            </form>
        </x-card>

        @if($encontros->count() > 0)
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">Data</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Entidade</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Tipo</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Responsável</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                    </tr>
                </x-slot:head>

                @foreach($encontros as $encontro)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2">
                            <strong class="text-gray-900">{{ $encontro->data_formatada }}</strong>
                            @if($encontro->hora_formatada)
                                <br><span class="text-xs text-gray-500">{{ $encontro->hora_formatada }}</span>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            <strong class="text-gray-900">{{ $encontro->titulo }}</strong>
                            @if($encontro->local)
                                <br><span class="text-xs text-gray-500">{{ $encontro->local }}</span>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            <a href="{{ route('entidades.show', $encontro->entidade) }}" class="text-alert-primary hover:underline">
                                {{ $encontro->entidade->nome }}
                            </a>
                        </td>
                        <td class="px-3 py-2">
                            <x-badge variant="info">{{ $encontro->tipo_label }}</x-badge>
                        </td>
                        <td class="px-3 py-2">
                            <x-badge variant="{{ $badge($encontro->status_color) }}">{{ $encontro->status_label }}</x-badge>
                        </td>
                        <td class="px-3 py-2 text-gray-600">{{ $encontro->user->name }}</td>
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-1">
                                <x-button href="{{ route('encontros.show', $encontro) }}" variant="info" size="sm" title="Ver detalhes">
                                    <i class="fas fa-eye"></i>
                                </x-button>
                                <x-button href="{{ route('encontros.edit', $encontro) }}" variant="warning" size="sm" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </x-button>
                                <x-confirm-form action="{{ route('encontros.destroy', $encontro) }}" method="DELETE" message="Tem certeza?">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger" size="sm" title="Excluir">
                                        <i class="fas fa-trash"></i>
                                    </x-button>
                                </x-confirm-form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div class="mt-4 flex justify-center">
                {{ $encontros->links() }}
            </div>
        @else
            <div class="py-12 text-center">
                <i class="fas fa-calendar-alt mb-3 text-5xl text-gray-300"></i>
                <h5 class="text-lg font-medium text-gray-500">Nenhum encontro encontrado</h5>
                <p class="mt-1 text-sm text-gray-400">Comece criando seu primeiro encontro.</p>
                <div class="mt-4">
                    <x-button href="{{ route('encontros.create') }}" variant="primary">
                        <i class="fas fa-plus"></i> Criar Encontro
                    </x-button>
                </div>
            </div>
        @endif
    </x-card>
</div>
@endsection
