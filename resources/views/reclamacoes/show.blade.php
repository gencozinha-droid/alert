@extends('layouts.app')

@section('title', 'Detalhes da Reclamação - ALERT')
@section('page-title', 'Detalhes da Reclamação')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Reclamação #{{ $reclamacao->id }} - {{ $reclamacao->titulo }}
                </h5>
                <div>
                    <a href="{{ route('reclamacoes.edit', $reclamacao) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit me-2"></i>Editar
                    </a>
                    <a href="{{ route('reclamacoes.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-2"></i>Voltar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Informações da Reclamação</h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>ID:</strong></td>
                                        <td><span class="badge bg-secondary">#{{ $reclamacao->id }}</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Título:</strong></td>
                                        <td>{{ $reclamacao->titulo }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Categoria:</strong></td>
                                        <td>
                                            @switch($reclamacao->categoria)
                                                @case('infraestrutura')
                                                    <span class="badge bg-primary">Infraestrutura</span>
                                                    @break
                                                @case('saude')
                                                    <span class="badge bg-danger">Saúde</span>
                                                    @break
                                                @case('educacao')
                                                    <span class="badge bg-info">Educação</span>
                                                    @break
                                                @case('seguranca')
                                                    <span class="badge bg-dark">Segurança</span>
                                                    @break
                                                @case('transporte')
                                                    <span class="badge bg-warning">Transporte</span>
                                                    @break
                                                @case('meio_ambiente')
                                                    <span class="badge bg-success">Meio Ambiente</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">{{ ucfirst($reclamacao->categoria) }}</span>
                                            @endswitch
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td>
                                            @switch($reclamacao->status)
                                                @case('pendente')
                                                    <span class="badge bg-warning">Pendente</span>
                                                    @break
                                                @case('em_andamento')
                                                    <span class="badge bg-info">Em Andamento</span>
                                                    @break
                                                @case('resolvido')
                                                    <span class="badge bg-success">Resolvido</span>
                                                    @break
                                                @case('cancelado')
                                                    <span class="badge bg-secondary">Cancelado</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">{{ ucfirst($reclamacao->status) }}</span>
                                            @endswitch
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Prioridade:</strong></td>
                                        <td>
                                            @switch($reclamacao->prioridade)
                                                @case('baixa')
                                                    <span class="badge bg-success">Baixa</span>
                                                    @break
                                                @case('media')
                                                    <span class="badge bg-warning">Média</span>
                                                    @break
                                                @case('alta')
                                                    <span class="badge bg-danger">Alta</span>
                                                    @break
                                                @case('urgente')
                                                    <span class="badge bg-dark">Urgente</span>
                                                    @break
                                            @endswitch
                                        </td>
                                    </tr>
                                    @if($reclamacao->local)
                                    <tr>
                                        <td><strong>Local:</strong></td>
                                        <td>{{ $reclamacao->local }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td><strong>Data:</strong></td>
                                        <td>{{ $reclamacao->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Informações do Apoiador</h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Nome:</strong></td>
                                        <td>{{ $reclamacao->apoiador->nome }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td>{{ $reclamacao->apoiador->email }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Telefone:</strong></td>
                                        <td>{{ $reclamacao->apoiador->telefone }}</td>
                                    </tr>
                                    @if($reclamacao->apoiador->cidade)
                                    <tr>
                                        <td><strong>Cidade:</strong></td>
                                        <td>{{ $reclamacao->apoiador->cidade }}, {{ $reclamacao->apoiador->estado }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <h6 class="text-muted mb-3">Descrição</h6>
                            <div class="p-3 bg-light rounded">
                                {{ $reclamacao->descricao }}
                            </div>
                        </div>
                        
                        @if($reclamacao->observacoes)
                        <div class="mt-4">
                            <h6 class="text-muted mb-3">Observações</h6>
                            <div class="p-3 bg-light rounded">
                                {{ $reclamacao->observacoes }}
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <div class="avatar-lg mx-auto mb-3">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 80px; height: 80px; font-size: 2rem;">
                                        {{ strtoupper(substr($reclamacao->apoiador->nome, 0, 1)) }}
                                    </div>
                                </div>
                                <h5>{{ $reclamacao->apoiador->nome }}</h5>
                                <p class="text-muted">{{ $reclamacao->apoiador->email }}</p>
                                
                                <div class="row text-center mt-4">
                                    <div class="col-6">
                                        <h4 class="text-primary">{{ $reclamacao->apoiador->reclamacoes->count() }}</h4>
                                        <small class="text-muted">Total Reclamações</small>
                                    </div>
                                    <div class="col-6">
                                        <h4 class="text-success">{{ $reclamacao->apoiador->reclamacoes->where('status', 'resolvido')->count() }}</h4>
                                        <small class="text-muted">Resolvidas</small>
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <h6 class="text-muted">Pontuação desta Reclamação</h6>
                                    <div class="progress mb-2" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: {{ $reclamacao->pontuacao }}%">
                                            {{ $reclamacao->pontuacao }}/100
                                        </div>
                                    </div>
                                    <small class="text-muted">
                                        @if($reclamacao->pontuacao >= 76)
                                            <i class="fas fa-exclamation-triangle text-danger"></i> Problema Crítico
                                        @elseif($reclamacao->pontuacao >= 51)
                                            <i class="fas fa-exclamation-triangle text-warning"></i> Problema Importante
                                        @elseif($reclamacao->pontuacao >= 26)
                                            <i class="fas fa-info-circle text-info"></i> Problema Moderado
                                        @else
                                            <i class="fas fa-check-circle text-success"></i> Problema Menor
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mt-3">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-chart-line me-2"></i>
                                    Estatísticas do Apoiador
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <h5 class="text-info">{{ number_format($mediaPontuacao, 1) }}</h5>
                                        <small class="text-muted">Pontuação Média</small>
                                    </div>
                                    <div class="col-6">
                                        <h5 class="text-warning">{{ $reclamacoesResolvidas }}</h5>
                                        <small class="text-muted">Resolvidas</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($reclamacoesRelacionadas->count() > 0)
                <div class="mt-4">
                    <h6 class="text-muted mb-3">
                        <i class="fas fa-history me-2"></i>
                        Outras Reclamações deste Apoiador
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Título</th>
                                    <th>Status</th>
                                    <th>Prioridade</th>
                                    <th>Data</th>
                                    <th>Pontuação</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reclamacoesRelacionadas->take(5) as $relacionada)
                                <tr>
                                    <td><span class="badge bg-secondary">#{{ $relacionada->id }}</span></td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 150px;" title="{{ $relacionada->titulo }}">
                                            {{ $relacionada->titulo }}
                                        </div>
                                    </td>
                                    <td>
                                        @switch($relacionada->status)
                                            @case('pendente')
                                                <span class="badge bg-warning">Pendente</span>
                                                @break
                                            @case('em_andamento')
                                                <span class="badge bg-info">Em Andamento</span>
                                                @break
                                            @case('resolvido')
                                                <span class="badge bg-success">Resolvido</span>
                                                @break
                                            @case('cancelado')
                                                <span class="badge bg-secondary">Cancelado</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        @switch($relacionada->prioridade)
                                            @case('baixa')
                                                <span class="badge bg-success">Baixa</span>
                                                @break
                                            @case('media')
                                                <span class="badge bg-warning">Média</span>
                                                @break
                                            @case('alta')
                                                <span class="badge bg-danger">Alta</span>
                                                @break
                                            @case('urgente')
                                                <span class="badge bg-dark">Urgente</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <small>{{ $relacionada->created_at->format('d/m/Y') }}</small>
                                    </td>
                                    <td>
                                        <small>{{ $relacionada->pontuacao }}/100</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 