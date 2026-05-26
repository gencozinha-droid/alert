@extends('layouts.app')

@section('title', 'Interações - CRM Político - ALERT')
@section('page-title', 'Interações')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-users-cog text-alert-primary"></i>
                Interações - CRM Político
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('interacoes.timeline') }}" variant="outline-primary" size="sm">
                <i class="fas fa-clock"></i> Linha do Tempo
            </x-button>
            <x-button href="{{ route('interacoes.relatorio') }}" variant="info" size="sm">
                <i class="fas fa-chart-bar"></i> Relatório
            </x-button>
        </x-slot:actions>

        <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-6">
            @foreach([
                ['label' => 'Apoiadores', 'value' => $estatisticas['total_apoiadores'], 'bg' => 'bg-blue-50', 'icon' => 'bg-blue-600', 'fa' => 'users'],
                ['label' => 'Interações', 'value' => $estatisticas['total_interacoes'], 'bg' => 'bg-green-50', 'icon' => 'bg-green-600', 'fa' => 'comments'],
                ['label' => 'Mensagens', 'value' => $estatisticas['total_mensagens'], 'bg' => 'bg-cyan-50', 'icon' => 'bg-cyan-600', 'fa' => 'envelope'],
                ['label' => 'Atividades', 'value' => $estatisticas['total_atividades'], 'bg' => 'bg-amber-50', 'icon' => 'bg-amber-500', 'fa' => 'clipboard-list'],
                ['label' => 'Reclamações', 'value' => $estatisticas['total_reclamacoes'], 'bg' => 'bg-red-50', 'icon' => 'bg-red-600', 'fa' => 'exclamation-triangle'],
                ['label' => 'Tarefas', 'value' => $estatisticas['total_tarefas'], 'bg' => 'bg-gray-100', 'icon' => 'bg-gray-600', 'fa' => 'tasks'],
            ] as $stat)
                <div class="flex flex-col items-center gap-2 rounded-lg {{ $stat['bg'] }} p-4 text-center">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg {{ $stat['icon'] }} text-white">
                        <i class="fas fa-{{ $stat['fa'] }}"></i>
                    </div>
                    <p class="text-xl font-bold text-gray-900">{{ number_format($stat['value']) }}</p>
                    <p class="text-xs text-gray-600">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>

        <x-card title="Apoiadores e suas Interações" icon="list">
            @if($apoiadores->count() > 0)
                <x-table>
                    <x-slot:head>
                        <tr>
                            <th class="px-3 py-2 font-semibold text-gray-700">Apoiador</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Contato</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Última Interação</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Total Interações</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                        </tr>
                    </x-slot:head>
                    @foreach($apoiadores as $apoiador)
                        @php
                            $ultimaInteracao = collect();
                            if($apoiador->engajamentos->count() > 0) {
                                $ultimaInteracao->push($apoiador->engajamentos->first()->data_interacao);
                            }
                            if($apoiador->registros->count() > 0) {
                                $ultimaInteracao->push($apoiador->registros->first()->created_at);
                            }
                            if($apoiador->reclamacoes->count() > 0) {
                                $ultimaInteracao->push($apoiador->reclamacoes->first()->created_at);
                            }
                            $ultimaData = $ultimaInteracao->max();
                            $totalInteracoes = $apoiador->engajamentos->count() + $apoiador->registros->count();
                            $percentual = $totalInteracoes > 0 ? min(100, ($totalInteracoes / 10) * 100) : 0;
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-alert-primary">
                                        <i class="fas fa-user-circle text-xl"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $apoiador->nome }}</p>
                                        <p class="text-xs text-gray-500">{{ $apoiador->bairro->nome ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-2 text-sm text-gray-600">
                                <p>{{ $apoiador->telefone }}</p>
                                <p class="text-xs text-gray-500">{{ $apoiador->email }}</p>
                            </td>
                            <td class="px-3 py-2">
                                @if($ultimaData)
                                    <x-badge variant="info">{{ \Carbon\Carbon::parse($ultimaData)->diffForHumans() }}</x-badge>
                                @else
                                    <x-badge variant="secondary">Nunca</x-badge>
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                <div class="flex items-center gap-2">
                                    <x-badge variant="primary">{{ $totalInteracoes }}</x-badge>
                                    <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-gray-200">
                                        <div class="h-full rounded-full bg-green-500" style="width: {{ $percentual }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-2">
                                @if($apoiador->ativo)
                                    <x-badge variant="success">Ativo</x-badge>
                                @else
                                    <x-badge variant="danger">Inativo</x-badge>
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                <div class="flex items-center gap-1">
                                    <x-button href="{{ route('interacoes.show', $apoiador->id) }}" variant="primary" size="sm" title="Ver Timeline">
                                        <i class="fas fa-clock"></i>
                                    </x-button>
                                    <x-button href="{{ route('apoiadores.show', $apoiador->id) }}" variant="info" size="sm" title="Ver Detalhes">
                                        <i class="fas fa-eye"></i>
                                    </x-button>
                                    <x-button href="{{ route('apoiadores.edit', $apoiador->id) }}" variant="warning" size="sm" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
                <div class="mt-4 flex justify-center">{{ $apoiadores->links() }}</div>
            @else
                <div class="py-8 text-center">
                    <i class="fas fa-users mb-3 text-4xl text-gray-300"></i>
                    <h5 class="font-semibold text-gray-700">Nenhum apoiador encontrado</h5>
                    <p class="mb-4 text-gray-500">Adicione apoiadores para começar a usar o CRM político.</p>
                    <x-button href="{{ route('apoiadores.create') }}" variant="primary">
                        <i class="fas fa-plus"></i> Adicionar Apoiador
                    </x-button>
                </div>
            @endif
        </x-card>
    </x-card>
</div>
@endsection
