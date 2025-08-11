@extends('layouts.app')

@section('title', 'Relatório de Impedimentos - ALERT')
@section('page-title', 'Relatório de Impedimentos')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    Relatório de Impedimentos
                </h5>
                <div>
                    <a href="{{ route('impedimentos.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Voltar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Estatísticas Gerais -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                                <h3>{{ number_format($estatisticas['total']) }}</h3>
                                <p class="mb-0">Total de Impedimentos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-exclamation-circle fa-3x mb-3"></i>
                                <h3>{{ number_format($estatisticas['ativos']) }}</h3>
                                <p class="mb-0">Ativos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-clock fa-3x mb-3"></i>
                                <h3>{{ number_format($estatisticas['pendentes']) }}</h3>
                                <p class="mb-0">Pendentes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-check-circle fa-3x mb-3"></i>
                                <h3>{{ number_format($estatisticas['resolvidos']) }}</h3>
                                <p class="mb-0">Resolvidos</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estatísticas por Tipo -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-chart-pie me-2"></i>
                                    Impedimentos por Tipo
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-primary mb-0">{{ number_format($estatisticas['por_tipo']['infraestrutura'] ?? 0) }}</h4>
                                            <small class="text-muted">Infraestrutura</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-warning mb-0">{{ number_format($estatisticas['por_tipo']['licenciamento'] ?? 0) }}</h4>
                                            <small class="text-muted">Licenciamento</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-info mb-0">{{ number_format($estatisticas['por_tipo']['recursos'] ?? 0) }}</h4>
                                            <small class="text-muted">Recursos</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-secondary mb-0">{{ number_format($estatisticas['por_tipo']['outros'] ?? 0) }}</h4>
                                            <small class="text-muted">Outros</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estatísticas por Prioridade -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-flag me-2"></i>
                                    Impedimentos por Prioridade
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-success mb-0">{{ number_format($estatisticas['por_prioridade']['baixa'] ?? 0) }}</h4>
                                            <small class="text-muted">Baixa</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-warning mb-0">{{ number_format($estatisticas['por_prioridade']['media'] ?? 0) }}</h4>
                                            <small class="text-muted">Média</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-danger mb-0">{{ number_format($estatisticas['por_prioridade']['alta'] ?? 0) }}</h4>
                                            <small class="text-muted">Alta</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-dark mb-0">{{ number_format($estatisticas['por_prioridade']['urgente'] ?? 0) }}</h4>
                                            <small class="text-muted">Urgente</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estatísticas por Impacto -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-chart-line me-2"></i>
                                    Impedimentos por Impacto
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-success mb-0">{{ number_format($estatisticas['por_impacto']['baixo'] ?? 0) }}</h4>
                                            <small class="text-muted">Baixo</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-warning mb-0">{{ number_format($estatisticas['por_impacto']['medio'] ?? 0) }}</h4>
                                            <small class="text-muted">Médio</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-danger mb-0">{{ number_format($estatisticas['por_impacto']['alto'] ?? 0) }}</h4>
                                            <small class="text-muted">Alto</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-dark mb-0">{{ number_format($estatisticas['por_impacto']['muito_alto'] ?? 0) }}</h4>
                                            <small class="text-muted">Muito Alto</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista Completa de Impedimentos -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-list me-2"></i>
                                    Todos os Impedimentos
                                </h6>
                            </div>
                            <div class="card-body">
                                @if($impedimentos->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Título</th>
                                                    <th>Apoiador</th>
                                                    <th>Tipo</th>
                                                    <th>Prioridade</th>
                                                    <th>Status</th>
                                                    <th>Impacto</th>
                                                    <th>Data Início</th>
                                                    <th>Dias</th>
                                                    <th>Ações</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($impedimentos as $impedimento)
                                                    <tr>
                                                        <td>
                                                            <strong>{{ $impedimento->titulo }}</strong>
                                                            @if($impedimento->observacoes)
                                                                <br><small class="text-muted">{{ Str::limit($impedimento->observacoes, 50) }}</small>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('apoiadores.show', $impedimento->apoiador->id) }}" class="text-decoration-none">
                                                                {{ $impedimento->apoiador->nome }}
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-{{ $impedimento->tipo_color }}">
                                                                <i class="{{ $impedimento->tipo_icon }} me-1"></i>
                                                                {{ $impedimento->tipo_label }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-{{ $impedimento->prioridade_color }}">
                                                                {{ $impedimento->prioridade_label }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-{{ $impedimento->status_color }}">
                                                                <i class="{{ $impedimento->status_icon }} me-1"></i>
                                                                {{ $impedimento->status_label }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-{{ $impedimento->impacto_color }}">
                                                                {{ $impedimento->impacto_label }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $impedimento->formatted_data_inicio }}</td>
                                                        <td>
                                                            @if($impedimento->status === 'resolvido')
                                                                <span class="text-success">{{ $impedimento->dias_aberto }} dias</span>
                                                            @else
                                                                <span class="text-info">{{ $impedimento->dias_aberto }} dias</span>
                                                                @if($impedimento->dias_restantes !== null)
                                                                    <br><small class="text-muted">{{ $impedimento->dias_restantes }} restantes</small>
                                                                @endif
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('impedimentos.show', $impedimento->id) }}" class="btn btn-sm btn-outline-primary" title="Detalhes">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-exclamation-triangle fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Nenhum impedimento encontrado</h5>
                                        <p class="text-muted">Não há impedimentos registrados no sistema.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 