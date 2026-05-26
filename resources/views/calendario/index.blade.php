@extends('layouts.app')

@section('title', 'Calendário')

@section('content')
<div class="mx-auto max-w-7xl p-4"
     x-data="{
        tipoEvento: '',
        statusEvento: '',
        responsavel: '',
        modalTitulo: 'Novo Evento',
        titulo: '',
        tipo: '',
        dataInicio: '',
        dataFim: '',
        status: 'agendado',
        descricao: '',
        local: '',
        resetForm() {
            this.titulo = '';
            this.tipo = '';
            this.dataInicio = '';
            this.dataFim = '';
            this.status = 'agendado';
            this.descricao = '';
            this.local = '';
        },
        abrirNovo(inicio = '', fim = '') {
            this.modalTitulo = 'Novo Evento';
            this.resetForm();
            this.dataInicio = inicio ? inicio.slice(0, 16) : '';
            this.dataFim = fim ? fim.slice(0, 16) : '';
            this.$dispatch('open-modal', { name: 'evento' });
        },
        abrirEditar(evento) {
            this.modalTitulo = 'Editar Evento';
            this.titulo = evento.title;
            this.dataInicio = evento.start ? evento.start.toISOString().slice(0, 16) : '';
            this.dataFim = evento.end ? evento.end.toISOString().slice(0, 16) : '';
            this.$dispatch('open-modal', { name: 'evento' });
        },
        salvarEvento() {
            Alpine.store('toast').show('Evento salvo com sucesso!', 'success');
            this.$dispatch('close-modal', 'evento');
        },
        aplicarFiltros() {
            Alpine.store('toast').show('Filtros aplicados!', 'info');
        },
        exportarCalendario() {
            Alpine.store('toast').show('Calendário exportado!', 'success');
        }
     }"
     @calendario-novo.window="abrirNovo($event.detail.inicio, $event.detail.fim)"
     @calendario-editar.window="abrirEditar($event.detail.evento)"
>
    <x-page-header title="Calendário" subtitle="Agende e acompanhe eventos, reuniões e visitas" icon="calendar-alt">
        <x-slot:actions>
            <x-button type="button" variant="primary" @click="abrirNovo()">
                <i class="fas fa-plus"></i> Novo Evento
            </x-button>
            <x-button type="button" variant="info" @click="exportarCalendario()">
                <i class="fas fa-download"></i> Exportar
            </x-button>
        </x-slot:actions>
    </x-page-header>

    @if(session('success'))
        <x-alert variant="success">{{ session('success') }}</x-alert>
    @endif

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        <div class="lg:col-span-3 space-y-4">
            <x-card>
                <x-slot:header>
                    <h3 class="text-base font-semibold text-gray-800">
                        <i class="fas fa-filter text-alert-primary mr-2"></i>Filtros
                    </h3>
                </x-slot:header>
                <div class="space-y-4">
                    <div class="space-y-2">
                        <label for="tipo_evento" class="block text-sm font-medium text-gray-700">Tipo de Evento</label>
                        <select id="tipo_evento" x-model="tipoEvento"
                            class="w-full rounded border border-gray-300 p-2 text-sm focus:border-alert-primary focus:ring-2 focus:ring-alert-primary/20">
                            <option value="">Todos</option>
                            <option value="encontro">Encontros</option>
                            <option value="reuniao">Reuniões</option>
                            <option value="visita">Visitas</option>
                            <option value="evento">Eventos</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label for="status_evento" class="block text-sm font-medium text-gray-700">Status</label>
                        <select id="status_evento" x-model="statusEvento"
                            class="w-full rounded border border-gray-300 p-2 text-sm focus:border-alert-primary focus:ring-2 focus:ring-alert-primary/20">
                            <option value="">Todos</option>
                            <option value="agendado">Agendado</option>
                            <option value="em_andamento">Em Andamento</option>
                            <option value="concluido">Concluído</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label for="filtro_responsavel" class="block text-sm font-medium text-gray-700">Responsável</label>
                        <select id="filtro_responsavel" x-model="responsavel"
                            class="w-full rounded border border-gray-300 p-2 text-sm focus:border-alert-primary focus:ring-2 focus:ring-alert-primary/20">
                            <option value="">Todos</option>
                            <option value="usuario1">Usuário 1</option>
                            <option value="usuario2">Usuário 2</option>
                        </select>
                    </div>
                    <x-button type="button" variant="primary" class="w-full" @click="aplicarFiltros()">
                        <i class="fas fa-search"></i> Aplicar Filtros
                    </x-button>
                </div>
            </x-card>

            <x-card>
                <x-slot:header>
                    <h3 class="text-base font-semibold text-gray-800">
                        <i class="fas fa-list text-alert-primary mr-2"></i>Próximos Eventos
                    </h3>
                </x-slot:header>
                <div id="proximos-eventos" class="grid grid-cols-1 gap-2">
                    <x-alert variant="info">
                        <i class="fas fa-info-circle"></i>
                        Nenhum evento próximo.
                    </x-alert>
                </div>
            </x-card>
        </div>

        <div class="lg:col-span-9">
            <x-card>
                <div
                    id="calendario"
                    class="min-h-[600px]"
                    x-data="calendarWidget('calendario', @js([
                        ['title' => 'Reunião com Apoiadores', 'start' => now()->format('Y-m') . '-15T10:00:00', 'end' => now()->format('Y-m') . '-15T12:00:00', 'color' => '#5F6F52'],
                        ['title' => 'Visita ao Bairro', 'start' => now()->format('Y-m') . '-16T14:00:00', 'end' => now()->format('Y-m') . '-16T16:00:00', 'color' => '#16a34a'],
                    ]))"
                ></div>
            </x-card>
        </div>
    </div>

    <x-modal name="evento" maxWidth="2xl">
        <x-slot:header>
            <h3 class="text-lg font-semibold text-gray-800" x-text="modalTitulo"></h3>
        </x-slot:header>
        <form id="eventoForm" @submit.prevent="salvarEvento()">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <label for="titulo" class="mb-1 block text-sm font-medium text-gray-700">Título *</label>
                    <input type="text" id="titulo" x-model="titulo" required
                        class="w-full rounded border border-gray-300 p-2 text-sm focus:border-alert-primary focus:ring-2 focus:ring-alert-primary/20">
                </div>
                <div class="md:col-span-6">
                    <label for="tipo" class="mb-1 block text-sm font-medium text-gray-700">Tipo *</label>
                    <select id="tipo" x-model="tipo" required
                        class="w-full rounded border border-gray-300 p-2 text-sm focus:border-alert-primary focus:ring-2 focus:ring-alert-primary/20">
                        <option value="">Selecione</option>
                        <option value="encontro">Encontro</option>
                        <option value="reuniao">Reunião</option>
                        <option value="visita">Visita</option>
                        <option value="evento">Evento</option>
                    </select>
                </div>
                <div class="md:col-span-6">
                    <label for="data_inicio" class="mb-1 block text-sm font-medium text-gray-700">Início *</label>
                    <input type="datetime-local" id="data_inicio" x-model="dataInicio" required
                        class="w-full rounded border border-gray-300 p-2 text-sm focus:border-alert-primary focus:ring-2 focus:ring-alert-primary/20">
                </div>
                <div class="md:col-span-6">
                    <label for="data_fim" class="mb-1 block text-sm font-medium text-gray-700">Fim *</label>
                    <input type="datetime-local" id="data_fim" x-model="dataFim" required
                        class="w-full rounded border border-gray-300 p-2 text-sm focus:border-alert-primary focus:ring-2 focus:ring-alert-primary/20">
                </div>
                <div class="md:col-span-6">
                    <label for="evento_responsavel" class="mb-1 block text-sm font-medium text-gray-700">Responsável</label>
                    <select id="evento_responsavel" x-model="responsavel"
                        class="w-full rounded border border-gray-300 p-2 text-sm focus:border-alert-primary focus:ring-2 focus:ring-alert-primary/20">
                        <option value="">Selecione</option>
                        <option value="usuario1">Usuário 1</option>
                        <option value="usuario2">Usuário 2</option>
                    </select>
                </div>
                <div class="md:col-span-6">
                    <label for="evento_status" class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                    <select id="evento_status" x-model="status"
                        class="w-full rounded border border-gray-300 p-2 text-sm focus:border-alert-primary focus:ring-2 focus:ring-alert-primary/20">
                        <option value="agendado">Agendado</option>
                        <option value="em_andamento">Em Andamento</option>
                        <option value="concluido">Concluído</option>
                        <option value="cancelado">Cancelado</option>
                    </select>
                </div>
                <div class="col-span-12">
                    <label for="descricao" class="mb-1 block text-sm font-medium text-gray-700">Descrição</label>
                    <textarea id="descricao" x-model="descricao" rows="3"
                        class="w-full rounded border border-gray-300 p-2 text-sm focus:border-alert-primary focus:ring-2 focus:ring-alert-primary/20"></textarea>
                </div>
                <div class="col-span-12">
                    <label for="local" class="mb-1 block text-sm font-medium text-gray-700">Local</label>
                    <input type="text" id="local" x-model="local"
                        class="w-full rounded border border-gray-300 p-2 text-sm focus:border-alert-primary focus:ring-2 focus:ring-alert-primary/20">
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <x-button type="button" variant="secondary" @click="$dispatch('close-modal', 'evento')">Cancelar</x-button>
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Salvar
                </x-button>
            </div>
        </form>
    </x-modal>
</div>
@endsection
