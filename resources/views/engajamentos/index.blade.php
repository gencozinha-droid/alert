@extends('layouts.app')

@section('title', 'Engajamentos - ALERT')
@section('page-title', 'Engajamentos')

@section('content')
@php
    $tipoBadge = fn($tipo) => match($tipo) {
        'voluntario' => 'success',
        'apoio' => 'info',
        'participacao' => 'warning',
        'doacao' => 'primary',
        'evento' => 'secondary',
        default => 'secondary',
    };
    $tipoLabel = fn($tipo) => match($tipo) {
        'voluntario' => 'Voluntário',
        'apoio' => 'Apoio',
        'participacao' => 'Participação',
        'doacao' => 'Doação',
        'evento' => 'Evento',
        default => ucfirst($tipo),
    };
    $sentimentoBadge = fn($s) => match($s) {
        'Positivo' => 'success',
        'Negativo' => 'danger',
        default => 'secondary',
    };
@endphp
<div
    class="mx-auto max-w-7xl p-4"
    x-data="{
        filtroStatus: '',
        filtroTipo: '',
        filtroData: '',
        busca: '',
        matchesSentimento(sentimento) {
            if (!this.filtroStatus) return true;
            const map = { ativo: 'Positivo', inativo: 'Negativo', pendente: 'Neutro' };
            return sentimento === map[this.filtroStatus];
        },
        matchesPeriodo(dataIso) {
            if (!this.filtroData || !dataIso) return !this.filtroData;
            const data = new Date(dataIso + 'T00:00:00');
            const hoje = new Date();
            hoje.setHours(0, 0, 0, 0);
            if (this.filtroData === 'hoje') {
                return data.getTime() === hoje.getTime();
            }
            if (this.filtroData === 'semana') {
                const inicio = new Date(hoje);
                inicio.setDate(hoje.getDate() - hoje.getDay());
                return data >= inicio && data <= hoje;
            }
            if (this.filtroData === 'mes') {
                return data.getMonth() === hoje.getMonth() && data.getFullYear() === hoje.getFullYear();
            }
            return true;
        },
        matchesRow(tipo, sentimento, dataIso, texto) {
            if (this.filtroTipo && tipo !== this.filtroTipo) return false;
            if (!this.matchesSentimento(sentimento)) return false;
            if (!this.matchesPeriodo(dataIso)) return false;
            if (this.busca && !texto.includes(this.busca.toLowerCase())) return false;
            return true;
        }
    }"
>
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-handshake text-alert-primary"></i>
                Gestão de Engajamentos
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('engajamentos.relatorio') }}" variant="info" size="sm"><i class="fas fa-chart-bar"></i> Relatório</x-button>
            <x-button href="{{ route('engajamentos.create') }}" variant="primary" size="sm"><i class="fas fa-plus"></i> Novo Engajamento</x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success" class="mb-4">{{ session('success') }}</x-alert>
        @endif

        @if(session('error'))
            <x-alert variant="danger" class="mb-4">{{ session('error') }}</x-alert>
        @endif

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['label' => 'Total de Engajamentos', 'value' => $totalEngajamentos, 'bg' => 'bg-blue-50', 'icon' => 'bg-blue-600', 'fa' => 'handshake'],
                ['label' => 'Engajamentos Positivos', 'value' => $engajamentosPositivos, 'bg' => 'bg-green-50', 'icon' => 'bg-green-600', 'fa' => 'check-circle'],
                ['label' => 'Tempo Médio de Resposta (min)', 'value' => number_format($mediaTempoResposta, 1), 'bg' => 'bg-cyan-50', 'icon' => 'bg-cyan-600', 'fa' => 'star'],
                ['label' => 'Este Mês', 'value' => $engajamentosMes, 'bg' => 'bg-amber-50', 'icon' => 'bg-amber-500', 'fa' => 'calendar'],
            ] as $stat)
                <div class="flex items-center gap-3 rounded-lg {{ $stat['bg'] }} p-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg {{ $stat['icon'] }} text-white">
                        <i class="fas fa-{{ $stat['fa'] }}"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600">{{ $stat['label'] }}</p>
                        <p class="text-xl font-bold text-gray-900">{{ is_numeric($stat['value']) ? number_format($stat['value']) : $stat['value'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <x-card title="Filtros" icon="filter" class="mb-6">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-3">
                    <x-select label="Status" name="filtro_status" x-model="filtroStatus">
                        <option value="">Todos</option>
                        <option value="ativo">Ativo</option>
                        <option value="inativo">Inativo</option>
                        <option value="pendente">Pendente</option>
                    </x-select>
                </div>
                <div class="md:col-span-3">
                    <x-select label="Tipo" name="filtro_tipo" x-model="filtroTipo">
                        <option value="">Todos</option>
                        <option value="voluntario">Voluntário</option>
                        <option value="apoio">Apoio</option>
                        <option value="participacao">Participação</option>
                    </x-select>
                </div>
                <div class="md:col-span-3">
                    <x-select label="Período" name="filtro_data" x-model="filtroData">
                        <option value="">Todos</option>
                        <option value="hoje">Hoje</option>
                        <option value="semana">Esta Semana</option>
                        <option value="mes">Este Mês</option>
                    </x-select>
                </div>
                <div class="md:col-span-3">
                    <x-input label="Buscar" name="busca" x-model.debounce.300ms="busca" placeholder="Nome, descrição..." />
                </div>
            </div>
        </x-card>

        <x-card title="Todos os Engajamentos" icon="list">
            @if($engajamentos->count() > 0)
                <x-table>
                    <x-slot:head>
                        <tr>
                            <th class="px-3 py-2 font-semibold text-gray-700">Apoiador</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Tipo</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Conteúdo</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Data</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Sentimento</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Rede Social</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                        </tr>
                    </x-slot:head>
                    @foreach($engajamentos as $engajamento)
                        @php
                            $dataIso = $engajamento->data_interacao?->format('Y-m-d') ?? '';
                            $buscaTexto = strtolower(
                                ($engajamento->apoiador->nome ?? '') . ' ' .
                                ($engajamento->conteudo ?? '') . ' ' .
                                ($engajamento->apoiador->cidade ?? '')
                            );
                        @endphp
                        <tr
                            class="hover:bg-gray-50"
                            x-show="matchesRow('{{ $engajamento->tipo_interacao }}', '{{ $engajamento->sentimento }}', '{{ $dataIso }}', @js($buscaTexto))"
                            x-transition
                        >
                            <td class="px-3 py-2">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-alert-primary text-sm font-semibold text-white">
                                        {{ strtoupper(substr($engajamento->apoiador->nome, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="font-semibold text-gray-900">{{ $engajamento->apoiador->nome }}</span>
                                        <br><span class="text-xs text-gray-500">{{ $engajamento->apoiador->cidade ?: 'Cidade não informada' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-2">
                                <x-badge variant="{{ $tipoBadge($engajamento->tipo_interacao) }}">{{ $tipoLabel($engajamento->tipo_interacao) }}</x-badge>
                            </td>
                            <td class="px-3 py-2">
                                <div class="max-w-[200px] truncate text-gray-600" title="{{ $engajamento->conteudo }}">
                                    {{ $engajamento->conteudo ?: 'Sem conteúdo' }}
                                </div>
                            </td>
                            <td class="px-3 py-2 text-sm text-gray-600">
                                @if($engajamento->data_interacao)
                                    {{ $engajamento->data_interacao->format('d/m/Y') }}
                                    <br><span class="text-xs text-gray-500">{{ $engajamento->data_interacao->format('H:i') }}</span>
                                @else
                                    <span class="text-gray-400">Data não informada</span>
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                <x-badge variant="{{ $sentimentoBadge($engajamento->sentimento) }}">{{ $engajamento->sentimento }}</x-badge>
                            </td>
                            <td class="px-3 py-2">
                                <x-badge variant="info">{{ $engajamento->rede_social }}</x-badge>
                            </td>
                            <td class="px-3 py-2">
                                <div class="flex items-center gap-1">
                                    <x-button href="{{ route('engajamentos.show', $engajamento) }}" variant="info" size="sm" title="Visualizar"><i class="fas fa-eye"></i></x-button>
                                    <x-button href="{{ route('engajamentos.edit', $engajamento) }}" variant="warning" size="sm" title="Editar"><i class="fas fa-edit"></i></x-button>
                                    <x-confirm-form action="{{ route('engajamentos.destroy', $engajamento) }}" method="DELETE" message="Tem certeza que deseja excluir este engajamento?">
                                        @csrf
                                        @method('DELETE')
                                        <x-button type="submit" variant="danger" size="sm" title="Excluir"><i class="fas fa-trash"></i></x-button>
                                    </x-confirm-form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
                <div class="mt-4 flex justify-center">{{ $engajamentos->links() }}</div>
            @else
                <div class="py-8 text-center">
                    <i class="fas fa-handshake mb-3 text-4xl text-gray-300"></i>
                    <h5 class="font-semibold text-gray-700">Nenhum engajamento registrado</h5>
                    <p class="mb-4 text-gray-500">Clique em "Novo Engajamento" para começar a registrar.</p>
                    <x-button href="{{ route('engajamentos.create') }}" variant="primary"><i class="fas fa-plus"></i> Novo Engajamento</x-button>
                </div>
            @endif
        </x-card>
    </x-card>
</div>
@endsection
