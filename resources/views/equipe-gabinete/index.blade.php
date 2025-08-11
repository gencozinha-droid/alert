@extends('layouts.app')

@section('title', 'Equipe do Gabinete')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-users me-2"></i>
                    Equipe do Gabinete
                </h1>
                <div>
                    <a href="{{ route('equipe-gabinete.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>
                        Novo Membro
                    </a>
                    <a href="{{ route('equipe-gabinete.relatorio') }}" class="btn btn-info">
                        <i class="fas fa-chart-bar me-1"></i>
                        Relatório
                    </a>
                </div>
            </div>

            <!-- Estatísticas Rápidas -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Total de Membros</h6>
                                    <h3 class="mb-0">{{ $estatisticas['total'] ?? 0 }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-users fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Ativos</h6>
                                    <h3 class="mb-0">{{ $estatisticas['ativos'] ?? 0 }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-user-check fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Salário Médio</h6>
                                    <h3 class="mb-0">R$ {{ number_format($estatisticas['salario_medio'] ?? 0, 2, ',', '.') }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-dollar-sign fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Tempo Médio</h6>
                                    <h3 class="mb-0">{{ $estatisticas['tempo_medio'] ?? 0 }} meses</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtros -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-filter me-2"></i>
                        Filtros
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('equipe-gabinete.index') }}">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="funcao" class="form-label">Função</label>
                                <select class="form-select" id="funcao" name="funcao">
                                    <option value="">Todas as funções</option>
                                    <option value="assessor" {{ request('funcao') == 'assessor' ? 'selected' : '' }}>Assessor</option>
                                    <option value="coordenador" {{ request('funcao') == 'coordenador' ? 'selected' : '' }}>Coordenador</option>
                                    <option value="assistente" {{ request('funcao') == 'assistente' ? 'selected' : '' }}>Assistente</option>
                                    <option value="estagiario" {{ request('funcao') == 'estagiario' ? 'selected' : '' }}>Estagiário</option>
                                    <option value="secretario" {{ request('funcao') == 'secretario' ? 'selected' : '' }}>Secretário</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">Todos os status</option>
                                    <option value="ativo" {{ request('status') == 'ativo' ? 'selected' : '' }}>Ativo</option>
                                    <option value="inativo" {{ request('status') == 'inativo' ? 'selected' : '' }}>Inativo</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="data_inicio" class="form-label">Data Admissão Início</label>
                                <input type="date" class="form-control" id="data_inicio" name="data_inicio" 
                                       value="{{ request('data_inicio') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="data_fim" class="form-label">Data Admissão Fim</label>
                                <input type="date" class="form-control" id="data_fim" name="data_fim" 
                                       value="{{ request('data_fim') }}">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-1"></i>
                                    Filtrar
                                </button>
                                <a href="{{ route('equipe-gabinete.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i>
                                    Limpar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Lista de Membros -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>
                        Membros da Equipe
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Telefone</th>
                                    <th>Função</th>
                                    <th>Data Admissão</th>
                                    <th>Salário</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($membros as $membro)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-3">
                                                <i class="fas fa-user-circle fa-2x text-primary"></i>
                                            </div>
                                            <div>
                                                <strong>{{ $membro->nome }}</strong>
                                                @if($membro->email)
                                                    <br><small class="text-muted">{{ $membro->email }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $membro->telefone }}</td>
                                    <td>
                                        @php
                                            $funcoes = [
                                                'assessor' => 'Assessor',
                                                'coordenador' => 'Coordenador',
                                                'assistente' => 'Assistente',
                                                'estagiario' => 'Estagiário',
                                                'secretario' => 'Secretário'
                                            ];
                                        @endphp
                                        <span class="badge bg-info">{{ $funcoes[$membro->funcao] ?? $membro->funcao }}</span>
                                    </td>
                                    <td>{{ $membro->data_admissao ? $membro->data_admissao->format('d/m/Y') : '-' }}</td>
                                    <td>R$ {{ number_format($membro->salario, 2, ',', '.') }}</td>
                                    <td>
                                        @if($membro->ativo)
                                            <span class="badge bg-success">Ativo</span>
                                        @else
                                            <span class="badge bg-secondary">Inativo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('equipe-gabinete.show', $membro) }}" 
                                               class="btn btn-sm btn-outline-primary" title="Visualizar">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('equipe-gabinete.edit', $membro) }}" 
                                               class="btn btn-sm btn-outline-warning" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('equipe-gabinete.destroy', $membro) }}" 
                                                  method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Tem certeza que deseja excluir este membro?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="py-4">
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Nenhum membro encontrado</p>
                                            <a href="{{ route('equipe-gabinete.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus me-1"></i>
                                                Adicionar Primeiro Membro
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($membros->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $membros->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endsection 