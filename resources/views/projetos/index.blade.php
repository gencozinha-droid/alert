@extends('layouts.app')

@section('title', 'Projetos e Ações')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="fas fa-project-diagram text-primary"></i>
                Projetos e Ações
            </h1>
            <p class="text-muted">Gerencie obras, impedimentos, reclamações, solicitações e entregas</p>
        </div>
        <div>
            <a href="{{ route('projetos.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Novo Projeto
            </a>
            <a href="{{ route('projetos.relatorio') }}" class="btn btn-outline-secondary">
                <i class="fas fa-chart-bar"></i> Relatório
            </a>
        </div>
    </div>

    <!-- Estatísticas -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h4>{{ $estatisticas['total'] }}</h4>
                    <small>Total</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h4>{{ $estatisticas['obras'] }}</h4>
                    <small>Obras</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h4>{{ $estatisticas['impedimentos'] }}</h4>
                    <small>Impedimentos</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h4>{{ $estatisticas['reclamacoes'] }}</h4>
                    <small>Reclamações</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h4>{{ $estatisticas['entregas'] }}</h4>
                    <small>Entregas</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-secondary text-white">
                <div class="card-body text-center">
                    <h4>{{ $estatisticas['urgentes'] }}</h4>
                    <small>Urgentes</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('projetos.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tipo</label>
                    <select name="tipo" class="form-select">
                        <option value="">Todos os tipos</option>
                        @foreach($tipos as $value => $label)
                            <option value="{{ $value }}" {{ request('tipo') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Todos os status</option>
                        @foreach($status as $value => $label)
                            <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Bairro</label>
                    <select name="bairro" class="form-select">
                        <option value="">Todos os bairros</option>
                        @foreach($bairros as $value => $label)
                            <option value="{{ $value }}" {{ request('bairro') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Buscar</label>
                    <input type="text" name="search" class="form-control" placeholder="Título, descrição..." value="{{ request('search') }}">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filtrar
                    </button>
                    <a href="{{ route('projetos.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> Limpar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de Projetos -->
    <div class="row">
        @forelse($projetos as $projeto)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 border-{{ $projeto->getTipoColor() }}">
                    <div class="card-header bg-{{ $projeto->getTipoColor() }} text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="{{ $projeto->getTipoIcon() }}"></i>
                                <strong>{{ $projeto->getTipoLabel() }}</strong>
                            </div>
                            <span class="badge bg-{{ $projeto->getStatusColor() }}">
                                {{ $projeto->getStatusLabel() }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $projeto->titulo }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($projeto->descricao, 100) }}</p>
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt"></i> {{ $projeto->bairro ?: 'N/A' }}
                                </small>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">
                                    <i class="fas fa-user"></i> {{ $projeto->responsavel ?: 'N/A' }}
                                </small>
                            </div>
                        </div>

                        @if($projeto->orcamento)
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-dollar-sign"></i> {{ $projeto->formatted_orcamento }}
                                </small>
                            </div>
                        @endif

                        @if($projeto->isEmAndamento() && $projeto->percentual_conclusao)
                            <div class="mb-2">
                                <small class="text-muted">Progresso: {{ $projeto->percentual_conclusao }}%</small>
                                <div class="progress" style="height: 5px;">
                                    <div class="progress-bar bg-{{ $projeto->getStatusColor() }}" 
                                         style="width: {{ $projeto->percentual_conclusao }}%"></div>
                                </div>
                            </div>
                        @endif

                        @if($projeto->tags)
                            <div class="mb-2">
                                @foreach(array_slice($projeto->tags, 0, 3) as $tag)
                                    <span class="badge bg-light text-dark me-1">{{ $tag }}</span>
                                @endforeach
                                @if(count($projeto->tags) > 3)
                                    <span class="badge bg-light text-dark">+{{ count($projeto->tags) - 3 }}</span>
                                @endif
                            </div>
                        @endif

                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-calendar"></i> {{ $projeto->created_at->format('d/m/Y') }}
                            </small>
                            <div>
                                @if($projeto->anexos_count > 0)
                                    <span class="badge bg-info me-1">
                                        <i class="fas fa-paperclip"></i> {{ $projeto->anexos_count }}
                                    </span>
                                @endif
                                <a href="{{ route('projetos.show', $projeto) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Ver
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-project-diagram fa-3x text-muted mb-3"></i>
                        <h5>Nenhum projeto encontrado</h5>
                        <p class="text-muted">Crie seu primeiro projeto para começar</p>
                        <a href="{{ route('projetos.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Criar Projeto
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Paginação -->
    @if($projetos->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $projetos->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Atualização de status via AJAX
    function updateStatus(projetoId, status) {
        fetch(`/projetos/${projetoId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
</script>
@endpush 