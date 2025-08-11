@extends('layouts.app')

@section('title', 'Engajamentos - ALERT')
@section('page-title', 'Engajamentos')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-handshake me-2"></i>
                    Gestão de Engajamentos
                </h5>
                <div>
                    <a href="{{ route('engajamentos.relatorio') }}" class="btn btn-info btn-sm me-2">
                        <i class="fas fa-chart-bar me-1"></i>Relatório
                    </a>
                    <a href="{{ route('engajamentos.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Novo Engajamento
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Filtros -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <label for="filtro_status" class="form-label">Status</label>
                        <select class="form-select" id="filtro_status">
                            <option value="">Todos</option>
                            <option value="ativo">Ativo</option>
                            <option value="inativo">Inativo</option>
                            <option value="pendente">Pendente</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filtro_tipo" class="form-label">Tipo</label>
                        <select class="form-select" id="filtro_tipo">
                            <option value="">Todos</option>
                            <option value="voluntario">Voluntário</option>
                            <option value="apoio">Apoio</option>
                            <option value="participacao">Participação</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filtro_data" class="form-label">Período</label>
                        <select class="form-select" id="filtro_data">
                            <option value="">Todos</option>
                            <option value="hoje">Hoje</option>
                            <option value="semana">Esta Semana</option>
                            <option value="mes">Este Mês</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="busca" class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="busca" placeholder="Nome, descrição...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Apoiador</th>
                                <th>Tipo</th>
                                <th>Descrição</th>
                                <th>Data</th>
                                <th>Status</th>
                                <th>Pontuação</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($engajamentos as $engajamento)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-3">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px;">
                                                    {{ strtoupper(substr($engajamento->apoiador->nome, 0, 1)) }}
                                                </div>
                                            </div>
                                            <div>
                                                <strong>{{ $engajamento->apoiador->nome }}</strong>
                                                <br><small class="text-muted">{{ $engajamento->apoiador->cidade ?: 'Cidade não informada' }}</small>
                                            </div>
                                        </div>
                                    </td>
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
                                            @default
                                                <span class="badge bg-secondary">{{ ucfirst($engajamento->tipo) }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" title="{{ $engajamento->descricao }}">
                                            {{ $engajamento->descricao }}
                                        </div>
                                    </td>
                                    <td>
                                        <small>{{ $engajamento->data_engajamento->format('d/m/Y') }}</small>
                                        <br><small class="text-muted">{{ $engajamento->data_engajamento->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        @if($engajamento->ativo)
                                            <span class="badge bg-success">Ativo</span>
                                        @else
                                            <span class="badge bg-secondary">Inativo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress me-2" style="width: 60px; height: 6px;">
                                                <div class="progress-bar bg-success" style="width: {{ $engajamento->pontuacao }}%"></div>
                                            </div>
                                            <small>{{ $engajamento->pontuacao }}/100</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('engajamentos.show', $engajamento) }}" class="btn btn-sm btn-outline-primary" title="Visualizar">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('engajamentos.edit', $engajamento) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" action="{{ route('engajamentos.destroy', $engajamento) }}" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir este engajamento?')">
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
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-handshake fa-3x mb-3"></i>
                                            <h5>Nenhum engajamento registrado</h5>
                                            <p>Clique no botão "Novo Engajamento" para começar a registrar.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($engajamentos->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $engajamentos->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Estatísticas Rápidas -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $totalEngajamentos }}</h4>
                        <small>Total de Engajamentos</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-handshake fa-2x"></i>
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
                        <h4 class="mb-0">{{ $engajamentosAtivos }}</h4>
                        <small>Engajamentos Ativos</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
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
                        <h4 class="mb-0">{{ $mediaPontuacao }}</h4>
                        <small>Pontuação Média</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-star fa-2x"></i>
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
                        <h4 class="mb-0">{{ $engajamentosMes }}</h4>
                        <small>Este Mês</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filtros
    const filtros = ['filtro_status', 'filtro_tipo', 'filtro_data', 'busca'];
    
    filtros.forEach(filtro => {
        document.getElementById(filtro).addEventListener('change', aplicarFiltros);
        if (filtro === 'busca') {
            document.getElementById(filtro).addEventListener('input', aplicarFiltros);
        }
    });

    function aplicarFiltros() {
        const status = document.getElementById('filtro_status').value;
        const tipo = document.getElementById('filtro_tipo').value;
        const data = document.getElementById('filtro_data').value;
        const busca = document.getElementById('busca').value;

        // Aqui você implementaria a lógica de filtro
        // Por enquanto, apenas simula
        console.log('Aplicando filtros:', { status, tipo, data, busca });
    }
});
</script>
@endpush 