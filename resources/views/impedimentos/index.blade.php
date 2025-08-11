@extends('layouts.app')

@section('title', 'Impedimentos - ALERT')
@section('page-title', 'Impedimentos')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Gestão de Impedimentos
                </h5>
                <div>
                    <a href="{{ route('impedimentos.relatorio') }}" class="btn btn-info btn-sm me-2">
                        <i class="fas fa-chart-bar me-1"></i>Relatório
                    </a>
                    <a href="{{ route('impedimentos.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i>Novo Impedimento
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
                                <h3>{{ number_format($totalImpedimentos) }}</h3>
                                <p class="mb-0">Total de Impedimentos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-exclamation-circle fa-3x mb-3"></i>
                                <h3>{{ number_format($impedimentosAtivos) }}</h3>
                                <p class="mb-0">Ativos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-clock fa-3x mb-3"></i>
                                <h3>{{ number_format($impedimentosPendentes) }}</h3>
                                <p class="mb-0">Pendentes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-check-circle fa-3x mb-3"></i>
                                <h3>{{ number_format($impedimentosResolvidos) }}</h3>
                                <p class="mb-0">Resolvidos (Mês)</p>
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
                                            <h4 class="text-primary mb-0">{{ number_format($impedimentosInfraestrutura) }}</h4>
                                            <small class="text-muted">Infraestrutura</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-warning mb-0">{{ number_format($impedimentosLicenciamento) }}</h4>
                                            <small class="text-muted">Licenciamento</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-info mb-0">{{ number_format($impedimentosRecursos) }}</h4>
                                            <small class="text-muted">Recursos</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <h4 class="text-secondary mb-0">{{ number_format($impedimentosOutros) }}</h4>
                                            <small class="text-muted">Outros</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Impedimentos -->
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
                                                            <div class="btn-group" role="group">
                                                                <a href="{{ route('impedimentos.show', $impedimento->id) }}" class="btn btn-sm btn-outline-primary" title="Detalhes">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                                <a href="{{ route('impedimentos.edit', $impedimento->id) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                <form action="{{ route('impedimentos.destroy', $impedimento->id) }}" method="POST" style="display: inline;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir este impedimento?')">
                                                                        <i class="fas fa-trash"></i>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <!-- Paginação -->
                                    <div class="d-flex justify-content-center mt-3">
                                        {{ $impedimentos->links() }}
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-exclamation-triangle fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Nenhum impedimento encontrado</h5>
                                        <p class="text-muted">Clique no botão "Novo Impedimento" para começar a registrar impedimentos.</p>
                                        <a href="{{ route('impedimentos.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-1"></i>Novo Impedimento
                                        </a>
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

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mostrar mensagem de sucesso
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
            alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            alertDiv.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(alertDiv);
            
            // Remover automaticamente após 5 segundos
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        });
    </script>
@endif
@endsection 