@extends('layouts.app')

@section('title', 'Finanças - ALERT')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-calculator text-alert-primary"></i>
                Prestação de Contas
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('financas.create') }}" variant="primary" size="sm">
                <i class="fas fa-plus"></i> Nova Transação
            </x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success" class="mb-4">{{ session('success') }}</x-alert>
        @endif

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['label' => 'Receitas', 'value' => 'R$ ' . number_format($dados['receitas'], 2, ',', '.'), 'bg' => 'bg-green-50', 'icon' => 'bg-green-600', 'fa' => 'arrow-up'],
                ['label' => 'Despesas', 'value' => 'R$ ' . number_format($dados['despesas'], 2, ',', '.'), 'bg' => 'bg-red-50', 'icon' => 'bg-red-600', 'fa' => 'arrow-down'],
                ['label' => 'Saldo', 'value' => 'R$ ' . number_format($dados['saldo'], 2, ',', '.'), 'bg' => 'bg-cyan-50', 'icon' => 'bg-cyan-600', 'fa' => 'balance-scale'],
                ['label' => 'Período', 'value' => $dados['periodo'], 'bg' => 'bg-amber-50', 'icon' => 'bg-amber-500', 'fa' => 'calendar'],
            ] as $stat)
                <div class="flex items-center gap-3 rounded-lg {{ $stat['bg'] }} p-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg {{ $stat['icon'] }} text-white">
                        <i class="fas fa-{{ $stat['fa'] }}"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600">{{ $stat['label'] }}</p>
                        <p class="text-xl font-bold text-gray-900">{{ $stat['value'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <x-card title="Nova Transação" icon="plus" class="mb-6">
            <form action="{{ route('financas.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <x-select label="Tipo" name="tipo"  required>
                            <option value="">Selecione o tipo</option>
                            <option value="receita" {{ old('tipo') == 'receita' ? 'selected' : '' }}>Receita</option>
                            <option value="despesa" {{ old('tipo') == 'despesa' ? 'selected' : '' }}>Despesa</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-3">
                        <x-select label="Categoria" name="categoria"  required>
                            <option value="">Selecione a categoria</option>
                            <option value="campanha" {{ old('categoria') == 'campanha' ? 'selected' : '' }}>Campanha</option>
                            <option value="eventos" {{ old('categoria') == 'eventos' ? 'selected' : '' }}>Eventos</option>
                            <option value="material" {{ old('categoria') == 'material' ? 'selected' : '' }}>Material</option>
                            <option value="transporte" {{ old('categoria') == 'transporte' ? 'selected' : '' }}>Transporte</option>
                            <option value="alimentacao" {{ old('categoria') == 'alimentacao' ? 'selected' : '' }}>Alimentação</option>
                            <option value="outros" {{ old('categoria') == 'outros' ? 'selected' : '' }}>Outros</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-3">
                        <x-input label="Valor" name="valor" type="number" step="0.01" :value="old('valor')" required />
                    </div>
                    <div class="md:col-span-3">
                        <x-input label="Data" name="data" type="date" :value="old('data', date('Y-m-d'))" required />
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-8">
                        <x-input label="Descrição" name="descricao" :value="old('descricao')" required />
                    </div>
                    <div class="md:col-span-4">
                        <x-select label="Forma de Pagamento" name="forma_pagamento" >
                            <option value="dinheiro" {{ old('forma_pagamento') == 'dinheiro' ? 'selected' : '' }}>Dinheiro</option>
                            <option value="pix" {{ old('forma_pagamento') == 'pix' ? 'selected' : '' }}>PIX</option>
                            <option value="cartao" {{ old('forma_pagamento') == 'cartao' ? 'selected' : '' }}>Cartão</option>
                            <option value="transferencia" {{ old('forma_pagamento') == 'transferencia' ? 'selected' : '' }}>Transferência</option>
                            <option value="cheque" {{ old('forma_pagamento') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                        </x-select>
                    </div>
                </div>
                <div class="mt-2">
                    <x-button type="submit" variant="primary">
                        <i class="fas fa-save"></i> Salvar Transação
                    </x-button>
                </div>
            </form>
        </x-card>

        <x-card title="Histórico de Transações" icon="history" class="mb-6">
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">Data</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Tipo</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Categoria</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Descrição</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Valor</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Forma Pagamento</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                    </tr>
                </x-slot:head>
                <tr>
                    <td colspan="7" class="px-3 py-8 text-center">
                        <x-alert variant="info">
                            <i class="fas fa-info-circle"></i>
                            Nenhuma transação registrada ainda.
                        </x-alert>
                    </td>
                </tr>
            </x-table>
        </x-card>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <x-card title="Receitas vs Despesas" icon="chart-pie">
                <canvas id="graficoReceitasDespesas" height="200"
                    x-data="chartWidget('graficoReceitasDespesas', 'doughnut',
                        @js(['labels' => ['Receitas', 'Despesas'], 'datasets' => [['data' => [$dados['receitas'], $dados['despesas']], 'backgroundColor' => ['#16a34a', '#dc2626']]]]),
                        { responsive: true, plugins: { legend: { position: 'bottom' } } }
                    )"
                ></canvas>
            </x-card>
            <x-card title="Por Categoria" icon="chart-bar">
                <canvas id="graficoCategorias" height="200"
                    x-data="chartWidget('graficoCategorias', 'bar',
                        @js(['labels' => ['Campanha', 'Eventos', 'Material', 'Transporte', 'Alimentação', 'Outros'], 'datasets' => [['label' => 'Valor (R$)', 'data' => [0, 0, 0, 0, 0, 0], 'backgroundColor' => 'rgba(54,162,235,0.8)']]]),
                        { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
                    )"
                ></canvas>
            </x-card>
        </div>
    </x-card>
</div>
@endsection

