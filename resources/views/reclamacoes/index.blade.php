@extends('layouts.app')

@section('title', 'Reclamações - ALERT')
@section('page-title', 'Reclamações')

@section('content')
<div
    class="mx-auto max-w-7xl p-4"
    x-data="{
        filtroStatus: '',
        filtroPrioridade: '',
        filtroData: '',
        busca: '',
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
        matchesRow(status, prioridade, dataIso, texto) {
            if (this.filtroStatus && status !== this.filtroStatus) return false;
            if (this.filtroPrioridade && prioridade !== this.filtroPrioridade) return false;
            if (!this.matchesPeriodo(dataIso)) return false;
            if (this.busca && !texto.includes(this.busca.toLowerCase())) return false;
            return true;
        }
    }"
>
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-exclamation-triangle text-alert-primary"></i>
                Gestão de Reclamações
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('reclamacoes.relatorio') }}" variant="info" size="sm">
                <i class="fas fa-chart-bar"></i> Relatório
            </x-button>
            <x-button href="{{ route('reclamacoes.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Nova Reclamação
            </x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success">{{ session('success') }}</x-alert>
        @endif

        @if(session('error'))
            <x-alert variant="danger">{{ session('error') }}</x-alert>
        @endif

        <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-12">
            <div class="md:col-span-3">
                <x-select label="Status" name="filtro_status" x-model="filtroStatus">
                    <option value="">Todos</option>
                    <option value="pendente">Pendente</option>
                    <option value="em_andamento">Em Andamento</option>
                    <option value="resolvido">Resolvido</option>
                    <option value="cancelado">Cancelado</option>
                </x-select>
            </div>
            <div class="md:col-span-3">
                <x-select label="Prioridade" name="filtro_prioridade" x-model="filtroPrioridade">
                    <option value="">Todas</option>
                    <option value="baixa">Baixa</option>
                    <option value="media">Média</option>
                    <option value="alta">Alta</option>
                    <option value="urgente">Urgente</option>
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
                <x-input label="Buscar" name="busca" x-model.debounce.300ms="busca" placeholder="Título, descrição..." />
            </div>
        </div>

        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-3 py-2 font-semibold text-gray-700">ID</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Apoiador</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Prioridade</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Data</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Pontuação</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                </tr>
            </x-slot:head>

            @forelse($reclamacoes as $reclamacao)
                @php
                    $dataIso = $reclamacao->created_at->format('Y-m-d');
                    $buscaTexto = strtolower(
                        $reclamacao->titulo . ' ' .
                        ($reclamacao->descricao ?? '') . ' ' .
                        ($reclamacao->apoiador->nome ?? '')
                    );
                @endphp
                <tr
                    class="hover:bg-gray-50"
                    x-show="matchesRow('{{ $reclamacao->status }}', '{{ $reclamacao->prioridade }}', '{{ $dataIso }}', @js($buscaTexto))"
                    x-transition
                >
                    <td class="px-3 py-2">
                        <x-badge variant="secondary">#{{ $reclamacao->id }}</x-badge>
                    </td>
                    <td class="px-3 py-2">
                        <div class="font-semibold text-gray-900">{{ $reclamacao->titulo }}</div>
                        <div class="text-xs text-gray-500">{{ Str::limit($reclamacao->descricao, 50) }}</div>
                    </td>
                    <td class="px-3 py-2">
                        <div class="flex items-center gap-2">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-alert-primary text-xs font-semibold text-white">
                                {{ strtoupper(substr($reclamacao->apoiador->nome, 0, 1)) }}
                            </div>
                            <div>
                                <strong class="text-gray-900">{{ $reclamacao->apoiador->nome }}</strong>
                                <div class="text-xs text-gray-500">{{ $reclamacao->apoiador->cidade ?: 'Cidade não informada' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-3 py-2">
                        @switch($reclamacao->status)
                            @case('pendente')
                                <x-badge variant="warning">Pendente</x-badge>
                                @break
                            @case('em_andamento')
                                <x-badge variant="info">Em Andamento</x-badge>
                                @break
                            @case('resolvido')
                                <x-badge variant="success">Resolvido</x-badge>
                                @break
                            @case('cancelado')
                                <x-badge variant="secondary">Cancelado</x-badge>
                                @break
                            @default
                                <x-badge variant="secondary">{{ ucfirst($reclamacao->status) }}</x-badge>
                        @endswitch
                    </td>
                    <td class="px-3 py-2">
                        @switch($reclamacao->prioridade)
                            @case('baixa')
                                <x-badge variant="success">Baixa</x-badge>
                                @break
                            @case('media')
                                <x-badge variant="warning">Média</x-badge>
                                @break
                            @case('alta')
                                <x-badge variant="danger">Alta</x-badge>
                                @break
                            @case('urgente')
                                <x-badge variant="secondary">Urgente</x-badge>
                                @break
                            @default
                                <x-badge variant="secondary">{{ ucfirst($reclamacao->prioridade) }}</x-badge>
                        @endswitch
                    </td>
                    <td class="px-3 py-2 text-sm text-gray-600">
                        {{ $reclamacao->created_at->format('d/m/Y') }}
                        <span class="block text-xs text-gray-400">{{ $reclamacao->created_at->format('H:i') }}</span>
                    </td>
                    <td class="px-3 py-2">
                        <div class="flex items-center gap-2">
                            <div class="h-1.5 w-16 overflow-hidden rounded-full bg-gray-200">
                                <div class="h-full rounded-full bg-green-500" style="width: {{ $reclamacao->pontuacao }}%"></div>
                            </div>
                            <span class="text-xs text-gray-600">{{ $reclamacao->pontuacao }}/100</span>
                        </div>
                    </td>
                    <td class="px-3 py-2">
                        <div class="flex items-center gap-1">
                            <x-button href="{{ route('reclamacoes.show', $reclamacao) }}" variant="info" size="sm" title="Visualizar">
                                <i class="fas fa-eye"></i>
                            </x-button>
                            <x-button href="{{ route('reclamacoes.edit', $reclamacao) }}" variant="warning" size="sm" title="Editar">
                                <i class="fas fa-edit"></i>
                            </x-button>
                            <x-confirm-form
                                action="{{ route('reclamacoes.destroy', $reclamacao) }}"
                                method="DELETE"
                                message="Tem certeza que deseja excluir esta reclamação?"
                            >
                                @csrf
                                <x-button type="submit" variant="danger" size="sm" title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </x-button>
                            </x-confirm-form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-3 py-12 text-center">
                        <i class="fas fa-exclamation-triangle mb-3 text-4xl text-gray-300"></i>
                        <p class="font-semibold text-gray-700">Nenhuma reclamação registrada</p>
                        <p class="text-sm text-gray-500">Clique em "Nova Reclamação" para começar.</p>
                    </td>
                </tr>
            @endforelse
        </x-table>

        @if(method_exists($reclamacoes, 'hasPages') && $reclamacoes->hasPages())
            <div class="mt-4 flex justify-center">
                {{ $reclamacoes->links() }}
            </div>
        @endif
    </x-card>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex items-center gap-3 rounded-lg bg-blue-50 p-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-600 text-white">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <p class="text-xs text-gray-600">Total de Reclamações</p>
                <p class="text-xl font-bold text-gray-900">{{ $totalReclamacoes }}</p>
            </div>
        </div>
        <div class="flex items-center gap-3 rounded-lg bg-amber-50 p-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-amber-500 text-white">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <p class="text-xs text-gray-600">Pendentes</p>
                <p class="text-xl font-bold text-gray-900">{{ $reclamacoesPendentes }}</p>
            </div>
        </div>
        <div class="flex items-center gap-3 rounded-lg bg-green-50 p-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-green-600 text-white">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <p class="text-xs text-gray-600">Resolvidas</p>
                <p class="text-xl font-bold text-gray-900">{{ $reclamacoesResolvidas }}</p>
            </div>
        </div>
        <div class="flex items-center gap-3 rounded-lg bg-cyan-50 p-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-cyan-600 text-white">
                <i class="fas fa-star"></i>
            </div>
            <div>
                <p class="text-xs text-gray-600">Pontuação Média</p>
                <p class="text-xl font-bold text-gray-900">{{ $mediaPontuacao }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
