@extends('layouts.app')

@section('title', $impedimento->titulo . ' - ALERT')
@section('page-title', 'Detalhes do Impedimento')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ $impedimento->titulo }}
                </h5>
                <div>
                    <a href="{{ route('impedimentos.index') }}" class="btn btn-secondary btn-sm me-2">
                        <i class="fas fa-arrow-left me-1"></i>Voltar
                    </a>
                    <a href="{{ route('impedimentos.edit', $impedimento->id) }}" class="btn btn-warning btn-sm me-2">
                        <i class="fas fa-edit me-1"></i>Editar
                    </a>
                    <form action="{{ route('impedimentos.destroy', $impedimento->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir este impedimento?')">
                            <i class="fas fa-trash me-1"></i>Excluir
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <!-- Informações Principais -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <h6 class="text-muted mb-3">Informações do Impedimento</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Título:</strong> {{ $impedimento->titulo }}</p>
                                <p><strong>Descrição:</strong> {{ $impedimento->descricao }}</p>
                                @if($impedimento->observacoes)
                                    <p><strong>Observações:</strong> {{ $impedimento->observacoes }}</p>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <p><strong>Data de Início:</strong> {{ $impedimento->formatted_data_inicio }}</p>
                                @if($impedimento->formatted_data_prevista)
                                    <p><strong>Data Prevista:</strong> {{ $impedimento->formatted_data_prevista }}</p>
                                @endif
                                @if($impedimento->formatted_data_resolucao)
                                    <p><strong>Data de Resolução:</strong> {{ $impedimento->formatted_data_resolucao }}</p>
                                @endif
                                <p><strong>Dias Aberto:</strong> {{ $impedimento->dias_aberto }} dias</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <h6 class="text-muted mb-3">Status e Classificação</h6>
                        <div class="mb-3">
                            <span class="badge bg-{{ $impedimento->tipo_color }} fs-6">
                                <i class="{{ $impedimento->tipo_icon }} me-1"></i>
                                {{ $impedimento->tipo_label }}
                            </span>
                        </div>
                        <div class="mb-3">
                            <span class="badge bg-{{ $impedimento->prioridade_color }} fs-6">
                                {{ $impedimento->prioridade_label }}
                            </span>
                        </div>
                        <div class="mb-3">
                            <span class="badge bg-{{ $impedimento->status_color }} fs-6">
                                <i class="{{ $impedimento->status_icon }} me-1"></i>
                                {{ $impedimento->status_label }}
                            </span>
                        </div>
                        <div class="mb-3">
                            <span class="badge bg-{{ $impedimento->impacto_color }} fs-6">
                                {{ $impedimento->impacto_label }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Informações do Apoiador -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-user me-2"></i>
                                    Informações do Apoiador
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Nome:</strong> 
                                            <a href="{{ route('apoiadores.show', $impedimento->apoiador->id) }}" class="text-decoration-none">
                                                {{ $impedimento->apoiador->nome }}
                                            </a>
                                        </p>
                                        <p><strong>Email:</strong> {{ $impedimento->apoiador->email }}</p>
                                        <p><strong>Telefone:</strong> {{ $impedimento->apoiador->telefone }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Endereço:</strong> {{ $impedimento->apoiador->endereco }}</p>
                                        <p><strong>Cidade:</strong> {{ $impedimento->apoiador->cidade }}</p>
                                        <p><strong>Estado:</strong> {{ $impedimento->apoiador->estado }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estatísticas do Apoiador -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-chart-bar me-2"></i>
                                    Estatísticas do Apoiador
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <h4 class="text-primary mb-0">{{ number_format($mediaPontuacao, 1) }}</h4>
                                            <small class="text-muted">Média de Impacto</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <h4 class="text-success mb-0">{{ number_format($impedimentosResolvidos) }}</h4>
                                            <small class="text-muted">Impedimentos Resolvidos</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <h4 class="text-info mb-0">{{ $impedimentosRelacionados->count() }}</h4>
                                            <small class="text-muted">Outros Impedimentos</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Impedimentos Relacionados -->
                @if($impedimentosRelacionados->count() > 0)
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="fas fa-link me-2"></i>
                                        Outros Impedimentos do Apoiador
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Título</th>
                                                    <th>Tipo</th>
                                                    <th>Status</th>
                                                    <th>Prioridade</th>
                                                    <th>Data Início</th>
                                                    <th>Ações</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($impedimentosRelacionados as $relacionado)
                                                    <tr>
                                                        <td>
                                                            <strong>{{ $relacionado->titulo }}</strong>
                                                            @if($relacionado->observacoes)
                                                                <br><small class="text-muted">{{ Str::limit($relacionado->observacoes, 50) }}</small>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-{{ $relacionado->tipo_color }}">
                                                                <i class="{{ $relacionado->tipo_icon }} me-1"></i>
                                                                {{ $relacionado->tipo_label }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-{{ $relacionado->status_color }}">
                                                                <i class="{{ $relacionado->status_icon }} me-1"></i>
                                                                {{ $relacionado->status_label }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-{{ $relacionado->prioridade_color }}">
                                                                {{ $relacionado->prioridade_label }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $relacionado->formatted_data_inicio }}</td>
                                                        <td>
                                                            <a href="{{ route('impedimentos.show', $relacionado->id) }}" class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 