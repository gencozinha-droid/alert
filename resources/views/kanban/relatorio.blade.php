@extends('layouts.app')

@section('title', 'Relatório Kanban - ALERT')

@section('page-title', 'Relatório Kanban')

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
                                <h4 class="mb-0">{{ $totalTarefas }}</h4>
                                <small>Total de Tarefas</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-tasks fa-2x"></i>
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
                                <h4 class="mb-0">{{ $tarefasConcluidas }}</h4>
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
                                <h4 class="mb-0">{{ $tarefasUrgentes }}</h4>
                                <small>Urgentes</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">{{ $tarefasAtrasadas }}</h4>
                                <small>Atrasadas</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progresso Geral -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> Progresso Geral</h5>
            </div>
            <div class="card-body">
                <div class="progress" style="height: 25px;">
                    <div class="progress-bar bg-success" role="progressbar" 
                         style="width: {{ $progressoGeral }}%" 
                         aria-valuenow="{{ $progressoGeral }}" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                        {{ $progressoGeral }}%
                    </div>
                </div>
                <small class="text-muted">Percentual de tarefas concluídas</small>
            </div>
        </div>
    </div>

    <!-- Estatísticas por Coluna -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-columns"></i> Estatísticas por Coluna</h5>
            </div>
            <div class="card-body">
                @foreach($estatisticasColunas as $estatistica)
                    <div class="row mb-3">
                        <div class="col-8">
                            <h6 class="mb-1">{{ $estatistica['nome'] }}</h6>
                            <small class="text-muted">
                                {{ $estatistica['tarefas_concluidas'] }} de {{ $estatistica['total_tarefas'] }} concluídas
                            </small>
                        </div>
                        <div class="col-4 text-end">
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: {{ $estatistica['progresso'] }}%" 
                                     aria-valuenow="{{ $estatistica['progresso'] }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    {{ $estatistica['progresso'] }}%
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($estatistica['tarefas_urgentes'] > 0)
                        <div class="mb-2">
                            <small class="text-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $estatistica['tarefas_urgentes'] }} urgentes
                            </small>
                        </div>
                    @endif
                    
                    @if($estatistica['tarefas_atrasadas'] > 0)
                        <div class="mb-2">
                            <small class="text-danger">
                                <i class="fas fa-clock"></i>
                                {{ $estatistica['tarefas_atrasadas'] }} atrasadas
                            </small>
                        </div>
                    @endif
                    
                    @if(!$loop->last)
                        <hr>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- Estatísticas por Responsável -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-users"></i> Estatísticas por Responsável</h5>
            </div>
            <div class="card-body">
                @foreach($estatisticasResponsaveis as $estatistica)
                    <div class="row mb-3">
                        <div class="col-8">
                            <h6 class="mb-1">{{ $estatistica['nome'] }}</h6>
                            <small class="text-muted">
                                {{ $estatistica['tarefas_concluidas'] }} de {{ $estatistica['total_tarefas'] }} concluídas
                            </small>
                        </div>
                        <div class="col-4 text-end">
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-info" role="progressbar" 
                                     style="width: {{ $estatistica['progresso'] }}%" 
                                     aria-valuenow="{{ $estatistica['progresso'] }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    {{ $estatistica['progresso'] }}%
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($estatistica['tarefas_urgentes'] > 0)
                        <div class="mb-2">
                            <small class="text-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $estatistica['tarefas_urgentes'] }} urgentes
                            </small>
                        </div>
                    @endif
                    
                    @if($estatistica['tarefas_atrasadas'] > 0)
                        <div class="mb-2">
                            <small class="text-danger">
                                <i class="fas fa-clock"></i>
                                {{ $estatistica['tarefas_atrasadas'] }} atrasadas
                            </small>
                        </div>
                    @endif
                    
                    @if(!$loop->last)
                        <hr>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- Estatísticas por Tipo -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-tags"></i> Estatísticas por Tipo</h5>
            </div>
            <div class="card-body">
                @foreach($estatisticasTipos as $estatistica)
                    <div class="row mb-3">
                        <div class="col-8">
                            <h6 class="mb-1">{{ $estatistica['nome'] }}</h6>
                            <small class="text-muted">
                                {{ $estatistica['tarefas_concluidas'] }} de {{ $estatistica['total_tarefas'] }} concluídas
                            </small>
                        </div>
                        <div class="col-4 text-end">
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-warning" role="progressbar" 
                                     style="width: {{ $estatistica['progresso'] }}%" 
                                     aria-valuenow="{{ $estatistica['progresso'] }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    {{ $estatistica['progresso'] }}%
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($estatistica['tarefas_urgentes'] > 0)
                        <div class="mb-2">
                            <small class="text-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $estatistica['tarefas_urgentes'] }} urgentes
                            </small>
                        </div>
                    @endif
                    
                    @if($estatistica['tarefas_atrasadas'] > 0)
                        <div class="mb-2">
                            <small class="text-danger">
                                <i class="fas fa-clock"></i>
                                {{ $estatistica['tarefas_atrasadas'] }} atrasadas
                            </small>
                        </div>
                    @endif
                    
                    @if(!$loop->last)
                        <hr>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- Ações -->
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h5><i class="fas fa-list"></i> Lista Completa de Tarefas</h5>
            <div>
                <a href="{{ route('kanban.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar ao Kanban
                </a>
            </div>
        </div>
    </div>

    <!-- Tabela Completa -->
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                @if($colunas->sum('tarefas_count') > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Título</th>
                                    <th>Tipo</th>
                                    <th>Coluna</th>
                                    <th>Responsável</th>
                                    <th>Status</th>
                                    <th>Prioridade</th>
                                    <th>Data Limite</th>
                                    <th>Criado por</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($colunas as $coluna)
                                    @foreach($coluna->tarefas as $tarefa)
                                        <tr>
                                            <td>
                                                <strong>{{ $tarefa->titulo }}</strong>
                                                @if($tarefa->descricao)
                                                    <br><small class="text-muted">{{ Str::limit($tarefa->descricao, 50) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $tarefa->tipo_color }}">
                                                    <i class="{{ $tarefa->tipo_icon }}"></i>
                                                    {{ $tarefa->tipo_label }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge" style="background-color: {{ $coluna->cor }}; color: white;">
                                                    {{ $coluna->nome }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($tarefa->responsavel)
                                                    <span class="badge bg-info">{{ $tarefa->responsavel->nome }}</span>
                                                @else
                                                    <span class="text-muted">Não atribuído</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $tarefa->status_color }}">
                                                    <i class="{{ $tarefa->status_icon }}"></i>
                                                    {{ $tarefa->status_label }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $tarefa->prioridade_color }}">
                                                    <i class="{{ $tarefa->prioridade_icon }}"></i>
                                                    {{ $tarefa->prioridade_label }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($tarefa->data_limite)
                                                    <span class="text-{{ $tarefa->is_atrasada ? 'danger' : 'dark' }}">
                                                        {{ $tarefa->formatted_data_limite }}
                                                        @if($tarefa->is_atrasada)
                                                            <i class="fas fa-exclamation-triangle text-danger"></i>
                                                        @endif
                                                    </span>
                                                @else
                                                    <span class="text-muted">Não definida</span>
                                                @endif
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $tarefa->criadoPor->nome }}</small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('kanban.show', $tarefa) }}" 
                                                       class="btn btn-outline-info" 
                                                       title="Ver detalhes">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Nenhuma tarefa registrada</h5>
                        <p class="text-muted">Comece criando a primeira tarefa no quadro Kanban.</p>
                        <a href="{{ route('kanban.index') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Criar Primeira Tarefa
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 