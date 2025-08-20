@extends('layouts.app')

@section('title', 'Grupos de Ações')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-users-cog"></i>
                            Grupos de Ações
                        </h3>
                        <a href="{{ route('grupo-acoes.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Nova Ação
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Filtros -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-filter"></i>
                                        Filtros
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form method="GET" action="{{ route('grupo-acoes.index') }}" class="row g-3">
                                        <div class="col-md-3">
                                            <label for="categoria" class="form-label">Categoria</label>
                                            <select name="categoria" id="categoria" class="form-control">
                                                <option value="">Todas as categorias</option>
                                                <option value="saude" {{ request('categoria') == 'saude' ? 'selected' : '' }}>Saúde</option>
                                                <option value="educacao" {{ request('categoria') == 'educacao' ? 'selected' : '' }}>Educação</option>
                                                <option value="somar" {{ request('categoria') == 'somar' ? 'selected' : '' }}>SOMAR</option>
                                                <option value="sanemar" {{ request('categoria') == 'sanemar' ? 'selected' : '' }}>SANEMAR</option>
                                                <option value="bem_estar_animal" {{ request('categoria') == 'bem_estar_animal' ? 'selected' : '' }}>Bem-Estar Animal</option>
                                                <option value="assistencia_social" {{ request('categoria') == 'assistencia_social' ? 'selected' : '' }}>Assistência Social</option>
                                                <option value="emprego" {{ request('categoria') == 'emprego' ? 'selected' : '' }}>Emprego</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="status" class="form-label">Status</label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="">Todos os status</option>
                                                <option value="pendente" {{ request('status') == 'pendente' ? 'selected' : '' }}>Pendente</option>
                                                <option value="em_andamento" {{ request('status') == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                                                <option value="concluido" {{ request('status') == 'concluido' ? 'selected' : '' }}>Concluído</option>
                                                <option value="cancelado" {{ request('status') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="data_inicio" class="form-label">Data Início</label>
                                            <input type="date" name="data_inicio" id="data_inicio" class="form-control" value="{{ request('data_inicio') }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="data_fim" class="form-label">Data Fim</label>
                                            <input type="date" name="data_fim" id="data_fim" class="form-control" value="{{ request('data_fim') }}">
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search"></i> Filtrar
                                            </button>
                                            <a href="{{ route('grupo-acoes.index') }}" class="btn btn-secondary">
                                                <i class="fas fa-times"></i> Limpar
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Estatísticas Rápidas -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary">
                                    <i class="fas fa-heartbeat"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Saúde</span>
                                    <span class="info-box-number">{{ $estatisticas['saude'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success">
                                    <i class="fas fa-graduation-cap"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Educação</span>
                                    <span class="info-box-number">{{ $estatisticas['educacao'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning">
                                    <i class="fas fa-hands-helping"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Assistência Social</span>
                                    <span class="info-box-number">{{ $estatisticas['assistencia_social'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-info">
                                    <i class="fas fa-briefcase"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Emprego</span>
                                    <span class="info-box-number">{{ $estatisticas['emprego'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lista de Ações -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Categoria</th>
                                    <th>Subcategoria</th>
                                    <th>Status</th>
                                    <th>Data Solicitação</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($grupoAcoes as $acao)
                                    <tr>
                                        <td>
                                            <strong>{{ $acao->nome }}</strong>
                                            @if($acao->descricao)
                                                <br><small class="text-muted">{{ Str::limit($acao->descricao, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $acao->categoria == 'saude' ? 'danger' : ($acao->categoria == 'educacao' ? 'success' : ($acao->categoria == 'assistencia_social' ? 'warning' : 'info')) }}">
                                                {{ $acao->categoria_label }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($acao->subcategoria)
                                                <span class="badge badge-secondary">{{ $acao->subcategoria_label }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($acao->status == 'pendente')
                                                <span class="badge badge-warning">Pendente</span>
                                            @elseif($acao->status == 'em_andamento')
                                                <span class="badge badge-info">Em Andamento</span>
                                            @elseif($acao->status == 'concluido')
                                                <span class="badge badge-success">Concluído</span>
                                            @else
                                                <span class="badge badge-secondary">{{ ucfirst($acao->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $acao->data_solicitacao ? $acao->data_solicitacao->format('d/m/Y') : '-' }}
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                @if($acao && $acao->id)
                                                    <a href="{{ route('grupo-acoes.show', $acao) }}" 
                                                       class="btn btn-sm btn-info" title="Ver">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('grupo-acoes.edit', $acao) }}" 
                                                       class="btn btn-sm btn-warning" title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('grupo-acoes.destroy', $acao) }}" 
                                                          method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                                onclick="return confirm('Tem certeza que deseja excluir esta ação?')"
                                                                title="Excluir">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-muted">Ação inválida</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle"></i>
                                                Nenhuma ação encontrada.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($grupoAcoes, 'hasPages') && $grupoAcoes->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $grupoAcoes->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.info-box {
    display: flex;
    min-height: 80px;
    background: #fff;
    width: 100%;
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    border-radius: 0.25rem;
    margin-bottom: 1rem;
}

.info-box-icon {
    border-radius: 0.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.875rem;
    width: 70px;
    text-align: center;
    flex-shrink: 0;
}

.info-box-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    height: 100%;
    color: #6c757d;
    flex: 1;
    padding: 0 10px;
}

.info-box-text {
    display: block;
    font-size: 0.875rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.info-box-number {
    display: block;
    font-weight: 700;
    font-size: 1.25rem;
}
</style>
@endsection 