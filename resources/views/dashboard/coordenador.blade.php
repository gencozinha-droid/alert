@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <div class="mb-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="flex items-center gap-2 text-2xl font-bold text-gray-900">
                <i class="fas fa-user-cog text-amber-500"></i>
                Dashboard Operacional - Coordenador
            </h1>
            <p class="text-gray-500">Gestão de atendimentos, impedimentos e projetos</p>
        </div>
        <div class="flex items-center gap-3">
            <x-badge variant="warning">
                <i class="fas fa-user-cog mr-1"></i>
                {{ optional(auth()->user())->getRoleLabel() ?? 'Visitante' }}
            </x-badge>
            <small class="text-gray-500">{{ now()->format('d/m/Y H:i') }}</small>
        </div>
    </div>

    <div class="mb-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-lg bg-red-600 p-4 text-center text-white shadow transition-shadow hover:shadow-lg">
            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
            <h4 class="text-2xl font-bold">{{ number_format($estatisticas['total_reclamacoes']) }}</h4>
            <small class="text-white/90">Reclamações</small>
        </div>
        <div class="rounded-lg bg-amber-500 p-4 text-center text-white shadow transition-shadow hover:shadow-lg">
            <i class="fas fa-ban fa-2x mb-2"></i>
            <h4 class="text-2xl font-bold">{{ number_format($estatisticas['total_impedimentos']) }}</h4>
            <small class="text-white/90">Impedimentos</small>
        </div>
        <div class="rounded-lg bg-cyan-600 p-4 text-center text-white shadow transition-shadow hover:shadow-lg">
            <i class="fas fa-hard-hat fa-2x mb-2"></i>
            <h4 class="text-2xl font-bold">{{ number_format($estatisticas['total_obras']) }}</h4>
            <small class="text-white/90">Obras</small>
        </div>
        <div class="rounded-lg bg-green-600 p-4 text-center text-white shadow transition-shadow hover:shadow-lg">
            <i class="fas fa-clipboard-list fa-2x mb-2"></i>
            <h4 class="text-2xl font-bold">{{ number_format($estatisticas['total_registros']) }}</h4>
            <small class="text-white/90">Atividades</small>
        </div>
    </div>

    <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-card>
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-chart-pie text-alert-primary"></i>
                    Reclamações por Status
                </h3>
            </x-slot:header>
            <canvas id="reclamacoesPorStatusChart" height="200"
                x-data="chartWidget('reclamacoesPorStatusChart', 'doughnut',
                    @js(['labels' => ['Pendentes', 'Resolvidas'], 'datasets' => [['data' => [$reclamacoesPorStatus['Aberto'] ?? 0, $reclamacoesPorStatus['Feito'] ?? 0], 'backgroundColor' => ['#ffc107', '#28a745']]]]),
                    { responsive: true, plugins: { legend: { position: 'bottom' } } }
                )"
            ></canvas>
        </x-card>
        <x-card>
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-chart-bar text-alert-primary"></i>
                    Impedimentos por Tipo
                </h3>
            </x-slot:header>
            <canvas id="impedimentosPorTipoChart" height="200"
                x-data="chartWidget('impedimentosPorTipoChart', 'bar',
                    @js(['labels' => ['Infraestrutura', 'Licenciamento', 'Recursos', 'Outros'], 'datasets' => [['label' => 'Quantidade', 'data' => [$impedimentosPorTipo['infraestrutura'] ?? 0, $impedimentosPorTipo['licenciamento'] ?? 0, $impedimentosPorTipo['recursos'] ?? 0, $impedimentosPorTipo['outros'] ?? 0], 'backgroundColor' => ['#007bff', '#28a745', '#ffc107', '#6c757d']]]]),
                    { responsive: true, scales: { y: { beginAtZero: true } } }
                )"
            ></canvas>
        </x-card>
    </div>

    <div class="mb-4 grid grid-cols-1 md:grid-cols-3 gap-4">
        <x-card>
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                    Reclamações
                </h3>
            </x-slot:header>
            <div class="text-center">
                <h3 class="text-3xl font-bold text-red-600">{{ number_format($estatisticas['reclamacoes_pendentes']) }}</h3>
                <p class="text-gray-500">Pendentes</p>
                @php
                    $percentual = $estatisticas['total_reclamacoes'] > 0
                        ? ($estatisticas['reclamacoes_resolvidas'] / $estatisticas['total_reclamacoes']) * 100
                        : 0;
                @endphp
                <div class="mb-2 mt-3 h-2 w-full overflow-hidden rounded-full bg-gray-200">
                    <div class="h-full rounded-full bg-green-600" style="width: {{ $percentual }}%"></div>
                </div>
                <small class="text-gray-500">{{ number_format($estatisticas['reclamacoes_resolvidas']) }} resolvidas</small>
            </div>
        </x-card>
        <x-card>
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-ban text-amber-500"></i>
                    Impedimentos
                </h3>
            </x-slot:header>
            <div class="text-center">
                <h3 class="text-3xl font-bold text-amber-500">{{ number_format($estatisticas['impedimentos_ativos']) }}</h3>
                <p class="text-gray-500">Ativos</p>
                @php
                    $percentual = $estatisticas['total_impedimentos'] > 0
                        ? ($estatisticas['impedimentos_resolvidos'] / $estatisticas['total_impedimentos']) * 100
                        : 0;
                @endphp
                <div class="mb-2 mt-3 h-2 w-full overflow-hidden rounded-full bg-gray-200">
                    <div class="h-full rounded-full bg-green-600" style="width: {{ $percentual }}%"></div>
                </div>
                <small class="text-gray-500">{{ number_format($estatisticas['impedimentos_resolvidos']) }} resolvidos</small>
            </div>
        </x-card>
        <x-card>
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-hard-hat text-cyan-600"></i>
                    Obras
                </h3>
            </x-slot:header>
            <div class="text-center">
                <h3 class="text-3xl font-bold text-cyan-600">{{ number_format($estatisticas['obras_em_andamento']) }}</h3>
                <p class="text-gray-500">Em Andamento</p>
                @php
                    $percentual = $estatisticas['total_obras'] > 0
                        ? ($estatisticas['obras_em_andamento'] / $estatisticas['total_obras']) * 100
                        : 0;
                @endphp
                <div class="mb-2 mt-3 h-2 w-full overflow-hidden rounded-full bg-gray-200">
                    <div class="h-full rounded-full bg-cyan-600" style="width: {{ $percentual }}%"></div>
                </div>
                <small class="text-gray-500">de {{ number_format($estatisticas['total_obras']) }} total</small>
            </div>
        </x-card>
    </div>

    <div class="mb-4 grid grid-cols-1 md:grid-cols-12 gap-4">
        <div class="md:col-span-8">
        <x-card>
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-chart-line text-alert-primary"></i>
                    Obras por Status
                </h3>
            </x-slot:header>
            <canvas id="obrasPorStatusChart" height="200"
                x-data="chartWidget('obrasPorStatusChart', 'line',
                    @js(['labels' => ['Planejamento', 'Em Andamento', 'Concluída', 'Suspensa'], 'datasets' => [['label' => 'Quantidade', 'data' => [$obrasPorStatus['planejamento'] ?? 0, $obrasPorStatus['em_andamento'] ?? 0, $obrasPorStatus['concluida'] ?? 0, $obrasPorStatus['suspensa'] ?? 0], 'borderColor' => '#17a2b8', 'backgroundColor' => 'rgba(23,162,184,0.1)', 'tension' => 0.4]]]),
                    { responsive: true, scales: { y: { beginAtZero: true } } }
                )"
            ></canvas>
        </x-card>
        </div>
        <div class="md:col-span-4">
            <x-card>
                <x-slot:header>
                    <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                        <i class="fas fa-lightbulb text-alert-primary"></i>
                        Insights Operacionais
                    </h3>
                </x-slot:header>
                <div class="space-y-3">
                    <x-alert variant="danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Urgente:</strong> {{ number_format($estatisticas['reclamacoes_pendentes']) }} reclamações pendentes
                    </x-alert>
                    <x-alert variant="warning">
                        <i class="fas fa-ban mr-2"></i>
                        <strong>Bloqueios:</strong> {{ number_format($estatisticas['impedimentos_ativos']) }} impedimentos ativos
                    </x-alert>
                    <x-alert variant="info">
                        <i class="fas fa-hard-hat mr-2"></i>
                        <strong>Projetos:</strong> {{ number_format($estatisticas['obras_em_andamento']) }} obras em andamento
                    </x-alert>
                    <x-alert variant="success">
                        <i class="fas fa-clipboard-list mr-2"></i>
                        <strong>Atividades:</strong> {{ number_format($estatisticas['registros_hoje']) }} atividades hoje
                    </x-alert>
                </div>
            </x-card>
        </div>
    </div>

    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-bolt text-alert-primary"></i>
                Ações Rápidas
            </h3>
        </x-slot:header>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-button href="{{ route('reclamacoes.index') }}" variant="outline-primary" class="w-full">
                <i class="fas fa-exclamation-triangle"></i>
                Gerenciar Reclamações
            </x-button>
            <x-button href="{{ route('impedimentos.index') }}" variant="warning" class="w-full">
                <i class="fas fa-ban"></i>
                Gerenciar Impedimentos
            </x-button>
            <x-button href="{{ route('obras.index') }}" variant="info" class="w-full">
                <i class="fas fa-hard-hat"></i>
                Gerenciar Obras
            </x-button>
            <x-button href="{{ route('registros.index') }}" variant="primary" class="w-full">
                <i class="fas fa-clipboard-list"></i>
                Gerenciar Atividades
            </x-button>
        </div>
    </x-card>
</div>
@endsection

