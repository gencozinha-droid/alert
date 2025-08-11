@extends('layouts.app')

@section('title', 'Detalhes do Engajamento - ALERT')
@section('page-title', 'Detalhes do Engajamento')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-handshake me-2"></i>
                    Engajamento de {{ $engajamento->apoiador->nome }}
                </h5>
                <div>
                    <a href="{{ route('engajamentos.edit', $engajamento) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit me-2"></i>Editar
                    </a>
                    <a href="{{ route('engajamentos.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-2"></i>Voltar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Informações do Engajamento</h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Tipo:</strong></td>
                                        <td>
                                            @switch($engajamento->tipo)
                                                @case('voluntario')
                                                    <span class="badge bg-success">Voluntário</span>
                                                    @break
                                                @case('apoio')
                                                    <span class="badge bg-info">Apoio</span>
                                                    @break
                                                @case('participacao')
                                                    <span class="badge bg-warning">Participação</span>
                                                    @break
                                                @case('doacao')
                                                    <span class="badge bg-primary">Doação</span>
                                                    @break
                                                @case('evento')
                                                    <span class="badge bg-secondary">Evento</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">{{ ucfirst($engajamento->tipo) }}</span>
                                            @endswitch
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Data:</strong></td>
                                        <td>{{ $engajamento->data_engajamento->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    @if($engajamento->duracao)
                                    <tr>
                                        <td><strong>Duração:</strong></td>
                                        <td>{{ $engajamento->duracao }} horas</td>
                                    </tr>
                                    @endif
                                    @if($engajamento->local)
                                    <tr>
                                        <td><strong>Local:</strong></td>
                                        <td>{{ $engajamento->local }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td>
                                            @if($engajamento->ativo)
                                                <span class="badge bg-success">Ativo</span>
                                            @else
                                                <span class="badge bg-secondary">Inativo</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @if($engajamento->impacto)
                                    <tr>
                                        <td><strong>Impacto:</strong></td>
                                        <td>
                                            @switch($engajamento->impacto)
                                                @case('baixo')
                                                    <span class="badge bg-secondary">Baixo</span>
                                                    @break
                                                @case('medio')
                                                    <span class="badge bg-warning">Médio</span>
                                                    @break
                                                @case('alto')
                                                    <span class="badge bg-info">Alto</span>
                                                    @break
                                                @case('muito_alto')
                                                    <span class="badge bg-success">Muito Alto</span>
                                                    @break
                                            @endswitch
                                        </td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                            
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Informações do Apoiador</h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Nome:</strong></td>
                                        <td>{{ $engajamento->apoiador->nome }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td>{{ $engajamento->apoiador->email }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Telefone:</strong></td>
                                        <td>{{ $engajamento->apoiador->telefone }}</td>
                                    </tr>
                                    @if($engajamento->apoiador->cidade)
                                    <tr>
                                        <td><strong>Cidade:</strong></td>
                                        <td>{{ $engajamento->apoiador->cidade }}, {{ $engajamento->apoiador->estado }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <h6 class="text-muted mb-3">Descrição</h6>
                            <div class="p-3 bg-light rounded">
                                {{ $engajamento->descricao }}
                            </div>
                        </div>
                        
                        @if($engajamento->observacoes)
                        <div class="mt-4">
                            <h6 class="text-muted mb-3">Observações</h6>
                            <div class="p-3 bg-light rounded">
                                {{ $engajamento->observacoes }}
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <div class="avatar-lg mx-auto mb-3">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 80px; height: 80px; font-size: 2rem;">
                                        {{ strtoupper(substr($engajamento->apoiador->nome, 0, 1)) }}
                                    </div>
                                </div>
                                <h5>{{ $engajamento->apoiador->nome }}</h5>
                                <p class="text-muted">{{ $engajamento->apoiador->email }}</p>
                                
                                <div class="row text-center mt-4">
                                    <div class="col-6">
                                        <h4 class="text-primary">{{ $engajamento->apoiador->engajamentos->count() }}</h4>
                                        <small class="text-muted">Total Engajamentos</small>
                                    </div>
                                    <div class="col-6">
                                        <h4 class="text-success">{{ $engajamento->apoiador->engajamentos->where('ativo', true)->count() }}</h4>
                                        <small class="text-muted">Ativos</small>
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <h6 class="text-muted">Pontuação deste Engajamento</h6>
                                    <div class="progress mb-2" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: {{ $engajamento->pontuacao }}%">
                                            {{ $engajamento->pontuacao }}/100
                                        </div>
                                    </div>
                                    <small class="text-muted">
                                        @if($engajamento->pontuacao >= 76)
                                            <i class="fas fa-star text-warning"></i> Liderança/Impacto Alto
                                        @elseif($engajamento->pontuacao >= 51)
                                            <i class="fas fa-star text-warning"></i> Participação Ativa
                                        @elseif($engajamento->pontuacao >= 26)
                                            <i class="fas fa-star text-warning"></i> Envolvimento Moderado
                                        @else
                                            <i class="fas fa-star text-warning"></i> Participação Básica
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
                                        <h5 class="text-warning">{{ $totalHoras }}</h5>
                                        <small class="text-muted">Horas Totais</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($engajamentosRelacionados->count() > 0)
                <div class="mt-4">
                    <h6 class="text-muted mb-3">
                        <i class="fas fa-history me-2"></i>
                        Outros Engajamentos deste Apoiador
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Tipo</th>
                                    <th>Descrição</th>
                                    <th>Pontuação</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($engajamentosRelacionados->take(5) as $relacionado)
                                <tr>
                                    <td>{{ $relacionado->data_engajamento->format('d/m/Y') }}</td>
                                    <td>
                                        @switch($relacionado->tipo)
                                            @case('voluntario')
                                                <span class="badge bg-success">Voluntário</span>
                                                @break
                                            @case('apoio')
                                                <span class="badge bg-info">Apoio</span>
                                                @break
                                            @case('participacao')
                                                <span class="badge bg-warning">Participação</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ ucfirst($relacionado->tipo) }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 150px;" title="{{ $relacionado->descricao }}">
                                            {{ $relacionado->descricao }}
                                        </div>
                                    </td>
                                    <td>
                                        <small>{{ $relacionado->pontuacao }}/100</small>
                                    </td>
                                    <td>
                                        @if($relacionado->ativo)
                                            <span class="badge bg-success">Ativo</span>
                                        @else
                                            <span class="badge bg-secondary">Inativo</span>
                                        @endif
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