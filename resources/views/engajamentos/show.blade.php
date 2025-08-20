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
                                                                                    @switch($engajamento->tipo_interacao)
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
                                                <span class="badge bg-secondary">{{ ucfirst($engajamento->tipo_interacao) }}</span>
                                        @endswitch
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Data:</strong></td>
                                        <td>
                                            @if($engajamento->data_interacao)
                                                {{ $engajamento->data_interacao->format('d/m/Y H:i') }}
                                            @else
                                                <span class="text-muted">Data não informada</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Rede Social:</strong></td>
                                        <td>
                                            <span class="badge bg-info">{{ $engajamento->rede_social }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Sentimento:</strong></td>
                                        <td>
                                            <span class="badge bg-{{ $engajamento->sentimento == 'Positivo' ? 'success' : ($engajamento->sentimento == 'Negativo' ? 'danger' : 'secondary') }}">
                                                {{ $engajamento->sentimento }}
                                            </span>
                                        </td>
                                    </tr>
                                    @if($engajamento->tempo_resposta_minutos)
                                    <tr>
                                        <td><strong>Tempo de Resposta:</strong></td>
                                        <td>{{ $engajamento->tempo_resposta_minutos }} minutos</td>
                                    </tr>
                                    @endif
                                    @if($engajamento->devolutiva)
                                    <tr>
                                        <td><strong>Devolutiva:</strong></td>
                                        <td>{{ $engajamento->devolutiva }}</td>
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
                        
                        @if($engajamento->conteudo)
                        <div class="mt-4">
                            <h6 class="text-muted mb-3">Conteúdo</h6>
                            <div class="p-3 bg-light rounded">
                                {{ $engajamento->conteudo }}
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
                                        <h4 class="text-success">{{ $engajamento->apoiador->engajamentos->where('sentimento', 'Positivo')->count() }}</h4>
                                        <small class="text-muted">Positivos</small>
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <h6 class="text-muted">Informações da Interação</h6>
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <h5 class="text-info">{{ $engajamento->rede_social }}</h5>
                                            <small class="text-muted">Rede Social</small>
                                        </div>
                                        <div class="col-6">
                                            <h5 class="text-{{ $engajamento->sentimento == 'Positivo' ? 'success' : ($engajamento->sentimento == 'Negativo' ? 'danger' : 'secondary') }}">
                                                {{ $engajamento->sentimento }}
                                            </h5>
                                            <small class="text-muted">Sentimento</small>
                                        </div>
                                    </div>
                                    @if($engajamento->tempo_resposta_minutos)
                                    <div class="mt-3 text-center">
                                        <h5 class="text-warning">{{ $engajamento->tempo_resposta_minutos }} min</h5>
                                        <small class="text-muted">Tempo de Resposta</small>
                                    </div>
                                    @endif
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
                                        <h5 class="text-info">{{ $engajamento->apoiador->engajamentos()->count() }}</h5>
                                        <small class="text-muted">Total de Interações</small>
                                    </div>
                                    <div class="col-6">
                                        <h5 class="text-warning">{{ $engajamento->apoiador->engajamentos()->where('sentimento', 'Positivo')->count() }}</h5>
                                        <small class="text-muted">Interações Positivas</small>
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
                                <th>Conteúdo</th>
                                <th>Sentimento</th>
                                <th>Rede Social</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($engajamentosRelacionados->take(5) as $relacionado)
                                <tr>
                                    <td>
                                        @if($relacionado->data_interacao)
                                            {{ $relacionado->data_interacao->format('d/m/Y') }}
                                        @else
                                            <span class="text-muted">Data não informada</span>
                                        @endif
                                    </td>
                                    <td>
                                        @switch($relacionado->tipo_interacao)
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
                                                <span class="badge bg-secondary">{{ ucfirst($relacionado->tipo_interacao) }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 150px;" title="{{ $relacionado->conteudo }}">
                                            {{ $relacionado->conteudo ?: 'Sem conteúdo' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $relacionado->sentimento == 'Positivo' ? 'success' : ($relacionado->sentimento == 'Negativo' ? 'danger' : 'secondary') }}">
                                            {{ $relacionado->sentimento }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $relacionado->rede_social }}</span>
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