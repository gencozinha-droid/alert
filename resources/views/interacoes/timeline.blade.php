@extends('layouts.app')

@section('title', 'Timeline Global - ALERT')
@section('page-title', 'Timeline Global')

@section('content')
@php
    $tipoMarker = fn($tipo) => match($tipo) {
        'engajamento' => ['bg' => 'bg-blue-600', 'border' => 'border-blue-600', 'badge' => 'primary'],
        'registro' => ['bg' => 'bg-green-600', 'border' => 'border-green-600', 'badge' => 'success'],
        'reclamacao' => ['bg' => 'bg-red-600', 'border' => 'border-red-600', 'badge' => 'danger'],
        'tarefa' => ['bg' => 'bg-amber-500', 'border' => 'border-amber-500', 'badge' => 'warning'],
        'obra' => ['bg' => 'bg-cyan-600', 'border' => 'border-cyan-600', 'badge' => 'info'],
        default => ['bg' => 'bg-alert-primary', 'border' => 'border-alert-primary', 'badge' => 'primary'],
    };
@endphp
<div
    class="mx-auto max-w-7xl p-4"
    x-data="{
        filtroTipo: '',
        filtroApoiador: '',
        filtroPeriodo: '',
        matchesPeriodo(dataIso) {
            if (!this.filtroPeriodo || !dataIso) return !this.filtroPeriodo;
            const data = new Date(dataIso);
            const hoje = new Date();
            hoje.setHours(23, 59, 59, 999);
            if (this.filtroPeriodo === 'hoje') {
                const inicio = new Date();
                inicio.setHours(0, 0, 0, 0);
                return data >= inicio && data <= hoje;
            }
            if (this.filtroPeriodo === 'semana') {
                const inicio = new Date(hoje);
                inicio.setDate(hoje.getDate() - 7);
                return data >= inicio && data <= hoje;
            }
            if (this.filtroPeriodo === 'mes') {
                const inicio = new Date(hoje);
                inicio.setDate(hoje.getDate() - 30);
                return data >= inicio && data <= hoje;
            }
            if (this.filtroPeriodo === 'trimestre') {
                const inicio = new Date(hoje);
                inicio.setDate(hoje.getDate() - 90);
                return data >= inicio && data <= hoje;
            }
            return true;
        },
        matchesItem(tipo, apoiadorId, dataIso) {
            if (this.filtroTipo && this.filtroTipo !== tipo) return false;
            if (this.filtroApoiador && String(this.filtroApoiador) !== String(apoiadorId)) return false;
            if (!this.matchesPeriodo(dataIso)) return false;
            return true;
        },
        limpar() {
            this.filtroTipo = '';
            this.filtroApoiador = '';
            this.filtroPeriodo = '';
        }
    }"
>
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-clock text-alert-primary"></i>
                Timeline Global - Todas as Interações
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('interacoes.index') }}" variant="outline-primary" size="sm">
                <i class="fas fa-users"></i> CRM Político
            </x-button>
            <x-button href="{{ route('interacoes.relatorio') }}" variant="info" size="sm">
                <i class="fas fa-chart-bar"></i> Relatório
            </x-button>
        </x-slot:actions>

        <x-card title="Filtros" icon="filter" class="mb-6">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-3">
                    <x-select label="Tipo de Interação" name="filtro_tipo" x-model="filtroTipo">
                        <option value="">Todos os tipos</option>
                        <option value="engajamento">Engajamentos</option>
                        <option value="registro">Atividades</option>
                        <option value="reclamacao">Reclamações</option>
                        <option value="tarefa">Tarefas</option>
                        <option value="obra">Obras</option>
                    </x-select>
                </div>
                <div class="md:col-span-3">
                    <x-select label="Apoiador" name="filtro_apoiador" x-model="filtroApoiador">
                        <option value="">Todos os apoiadores</option>
                        @foreach(\App\Models\Apoiador::orderBy('nome')->get() as $apoiador)
                            <option value="{{ $apoiador->id }}">{{ $apoiador->nome }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-3">
                    <x-select label="Período" name="filtro_periodo" x-model="filtroPeriodo">
                        <option value="">Todos os períodos</option>
                        <option value="hoje">Hoje</option>
                        <option value="semana">Última semana</option>
                        <option value="mes">Último mês</option>
                        <option value="trimestre">Último trimestre</option>
                    </x-select>
                </div>
                <div class="flex items-end gap-2 md:col-span-3">
                    <x-button type="button" variant="secondary" @click="limpar()">
                        <i class="fas fa-times"></i> Limpar
                    </x-button>
                </div>
            </div>
        </x-card>

        <x-card title="Timeline de Interações ({{ $timelineGlobal->total() }} registros)" icon="stream">
            @if($timelineGlobal->count() > 0)
                <div class="relative space-y-6 pl-12 before:absolute before:bottom-0 before:left-[23px] before:top-0 before:w-0.5 before:bg-gray-200">
                    @foreach($timelineGlobal as $item)
                        @php
                            $config = $tipoMarker($item['tipo']);
                            $dataIso = \Carbon\Carbon::parse($item['data'])->toIso8601String();
                        @endphp
                        <div
                            class="relative"
                            x-show="matchesItem('{{ $item['tipo'] }}', '{{ $item['apoiador']->id }}', '{{ $dataIso }}')"
                            x-transition
                        >
                            <div class="absolute -left-12 flex h-10 w-10 items-center justify-center rounded-full text-xs text-white {{ $config['bg'] }}">
                                <i class="fas fa-circle"></i>
                            </div>
                            <div class="rounded-lg border border-gray-200 border-l-4 {{ $config['border'] }} bg-white p-4 shadow-sm transition hover:shadow-md">
                                <div class="mb-3 flex flex-wrap items-start justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-alert-primary">
                                            <i class="fas fa-user-circle text-xl"></i>
                                        </div>
                                        <div>
                                            <h6 class="font-semibold text-gray-900">{{ $item['titulo'] }}</h6>
                                            <p class="text-xs text-gray-500">{{ $item['apoiador']->nome }}</p>
                                        </div>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <x-badge variant="{{ $config['badge'] }}">{{ ucfirst($item['tipo']) }}</x-badge>
                                        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($item['data'])->format('d/m/Y H:i') }}</span>
                                    </div>
                                </div>

                                <p class="text-sm text-gray-600">{{ $item['descricao'] }}</p>

                                @if($item['tipo'] == 'engajamento' && isset($item['item']->pontuacao))
                                    <div class="mt-3">
                                        <p class="mb-1 text-xs text-gray-500">Pontuação: {{ $item['item']->pontuacao }}/10</p>
                                        <div class="h-2 overflow-hidden rounded-full bg-gray-200">
                                            <div class="h-full rounded-full bg-amber-500" style="width: {{ ($item['item']->pontuacao / 10) * 100 }}%"></div>
                                        </div>
                                    </div>
                                @endif

                                @if($item['tipo'] == 'registro' && isset($item['item']->duracao))
                                    <p class="mt-2 text-xs text-gray-500">
                                        <i class="fas fa-clock"></i> Duração: {{ $item['item']->duracao }} minutos
                                    </p>
                                @endif

                                @if($item['tipo'] == 'tarefa' && isset($item['item']->prioridade))
                                    <div class="mt-2">
                                        <x-badge variant="warning">{{ ucfirst($item['item']->prioridade) }}</x-badge>
                                    </div>
                                @endif

                                @if($item['tipo'] == 'obra' && isset($item['item']->percentual_conclusao))
                                    <div class="mt-3">
                                        <p class="mb-1 text-xs text-gray-500">Progresso: {{ $item['item']->percentual_conclusao }}%</p>
                                        <div class="h-2 overflow-hidden rounded-full bg-gray-200">
                                            <div class="h-full rounded-full bg-green-500" style="width: {{ $item['item']->percentual_conclusao }}%"></div>
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-3 flex flex-wrap gap-2">
                                    <x-button href="{{ route('interacoes.show', $item['apoiador']->id) }}" variant="outline-primary" size="sm">
                                        <i class="fas fa-user"></i> Apoiador
                                    </x-button>
                                    @if($item['tipo'] == 'engajamento')
                                        <x-button href="{{ route('engajamentos.show', $item['item']->id) }}" variant="info" size="sm">
                                            <i class="fas fa-eye"></i> Detalhes
                                        </x-button>
                                    @endif
                                    @if($item['tipo'] == 'registro')
                                        <x-button href="{{ route('registros.show', $item['item']->id) }}" variant="success" size="sm">
                                            <i class="fas fa-eye"></i> Detalhes
                                        </x-button>
                                    @endif
                                    @if($item['tipo'] == 'reclamacao')
                                        <x-button href="{{ route('reclamacoes.show', $item['item']->id) }}" variant="danger" size="sm">
                                            <i class="fas fa-eye"></i> Detalhes
                                        </x-button>
                                    @endif
                                    @if($item['tipo'] == 'tarefa')
                                        <x-button href="{{ route('kanban.show', $item['item']->id) }}" variant="warning" size="sm">
                                            <i class="fas fa-eye"></i> Detalhes
                                        </x-button>
                                    @endif
                                    @if($item['tipo'] == 'obra')
                                        <x-button href="{{ route('obras.show', $item['item']->id) }}" variant="info" size="sm">
                                            <i class="fas fa-eye"></i> Detalhes
                                        </x-button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 flex justify-center">{{ $timelineGlobal->links() }}</div>
            @else
                <div class="py-8 text-center">
                    <i class="fas fa-clock mb-3 text-4xl text-gray-300"></i>
                    <h5 class="font-semibold text-gray-700">Nenhuma interação encontrada</h5>
                    <p class="text-gray-500">Não há interações registradas no período selecionado.</p>
                </div>
            @endif
        </x-card>
    </x-card>
</div>
@endsection
