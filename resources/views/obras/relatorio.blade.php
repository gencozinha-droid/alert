@extends('layouts.app')

@section('title', 'Relatório de Obras - ALERT')

@section('page-title', 'Relatório de Obras')

@section('content')
<div class="row">
    <!-- Estatísticas Gerais -->
    <div class="col-12 mb-4">
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">{{ $estatisticas['total'] }}</h4>
                                <small>Total de Obras</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-tools fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">{{ $estatisticas['concluidas'] }}</h4>
                                <small>Concluídas</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">{{ $estatisticas['em_andamento'] }}</h4>
                                <small>Em Andamento</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-play-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">{{ number_format($estatisticas['progresso_medio'], 1) }}%</h4>
                                <small>Progresso Médio</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-chart-line fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estatísticas por Status -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Obras por Status</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="h4 text-success">{{ $estatisticas['concluidas'] }}</div>
                        <small class="text-muted">Concluídas</small>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="h4 text-primary">{{ $estatisticas['em_andamento'] }}</div>
                        <small class="text-muted">Em Andamento</small>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="h4 text-warning">{{ $estatisticas['pausadas'] }}</div>
                        <small class="text-muted">Pausadas</small>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="h4 text-secondary">{{ $estatisticas['previstas'] }}</div>
                        <small class="text-muted">Previstas</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estatísticas por Categoria -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Obras por Categoria</h5>
            </div>
            <div class="card-body">
                @foreach($estatisticas['por_categoria'] as $categoria => $quantidade)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-capitalize">{{ $categoria }}</span>
                        <span class="badge bg-primary">{{ $quantidade }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Informações Financeiras -->
    @if($estatisticas['orcamento_total'] > 0)
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-dollar-sign"></i> Informações Financeiras</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4 mb-3">
                            <div class="h4 text-success">R$ {{ number_format($estatisticas['orcamento_total'], 2, ',', '.') }}</div>
                            <small class="text-muted">Orçamento Total</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="h4 text-info">R$ {{ number_format($estatisticas['orcamento_total'] * ($estatisticas['progresso_medio'] / 100), 2, ',', '.') }}</div>
                            <small class="text-muted">Valor Executado</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="h4 text-warning">R$ {{ number_format($estatisticas['orcamento_total'] * (1 - $estatisticas['progresso_medio'] / 100), 2, ',', '.') }}</div>
                            <small class="text-muted">Valor Restante</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Ações -->
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h5><i class="fas fa-list"></i> Lista Completa de Obras</h5>
            <div>
                <a href="{{ route('obras.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
                <a href="{{ route('obras.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Nova Obra
                </a>
            </div>
        </div>
    </div>

    <!-- Tabela Completa -->
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                @if($obras->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Título</th>
                                    <th>Apoiador</th>
                                    <th>Categoria</th>
                                    <th>Status</th>
                                    <th>Progresso</th>
                                    <th>Data Início</th>
                                    <th>Previsão</th>
                                    <th>Orçamento</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($obras as $obra)
                                    <tr>
                                        <td>
                                            <strong>{{ $obra->titulo }}</strong>
                                            @if($obra->local)
                                                <br><small class="text-muted">{{ $obra->local }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($obra->apoiador)
                                                <span class="badge bg-info">{{ $obra->apoiador->nome }}</span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $obra->categoria_color }}">
                                                <i class="{{ $obra->categoria_icon }}"></i>
                                                {{ $obra->categoria_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $obra->status_color }}">
                                                <i class="{{ $obra->status_icon }}"></i>
                                                {{ $obra->status_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-{{ $obra->progresso_color }}" 
                                                     role="progressbar" 
                                                     style="width: {{ $obra->percentual_conclusao }}%" 
                                                     aria-valuenow="{{ $obra->percentual_conclusao }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                    {{ $obra->formatted_percentual }}
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $obra->formatted_data_inicio }}</td>
                                        <td>
                                            @if($obra->data_prevista_conclusao)
                                                {{ $obra->formatted_data_prevista }}
                                                @if($obra->dias_atraso > 0)
                                                    <br><small class="text-danger">Atraso: {{ $obra->dias_atraso }} dias</small>
                                                @elseif($obra->dias_restantes)
                                                    <br><small class="text-info">Restam: {{ $obra->dias_restantes }} dias</small>
                                                @endif
                                            @else
                                                <span class="text-muted">Não definida</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($obra->orcamento)
                                                {{ $obra->formatted_orcamento }}
                                            @else
                                                <span class="text-muted">Não informado</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('obras.show', $obra) }}" 
                                                   class="btn btn-outline-info" 
                                                   title="Ver detalhes">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('obras.edit', $obra) }}" 
                                                   class="btn btn-outline-warning" 
                                                   title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-tools fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Nenhuma obra registrada</h5>
                        <p class="text-muted">Comece registrando a primeira obra do município.</p>
                        <a href="{{ route('obras.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Registrar Primeira Obra
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 