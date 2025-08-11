@extends('layouts.app')

@section('title', $projeto->titulo)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('projetos.index') }}">Projetos e Ações</a></li>
                    <li class="breadcrumb-item active">{{ $projeto->titulo }}</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0">
                <i class="{{ $projeto->getTipoIcon() }} text-{{ $projeto->getTipoColor() }}"></i>
                {{ $projeto->titulo }}
            </h1>
            <p class="text-muted mb-0">{{ $projeto->getTipoLabel() }} • {{ $projeto->bairro ?? 'Local não informado' }}</p>
        </div>
        <div>
            <a href="{{ route('projetos.edit', $projeto) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Editar
            </a>
            <a href="{{ route('projetos.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Informações Principais -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle"></i>
                        Detalhes do Projeto
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Status Badge -->
                    <div class="mb-3">
                        <span class="badge bg-{{ $projeto->getStatusColor() }} fs-6">
                            <i class="{{ $projeto->getStatusIcon() }}"></i>
                            {{ $projeto->getStatusLabel() }}
                        </span>
                        @if($projeto->isUrgente())
                            <span class="badge bg-danger ms-2">
                                <i class="fas fa-exclamation-triangle"></i> Urgente
                            </span>
                        @endif
                    </div>

                    <!-- Descrição -->
                    <div class="mb-4">
                        <h6>Descrição</h6>
                        <p class="text-muted">{{ $projeto->descricao }}</p>
                    </div>

                    <!-- Informações de Localização -->
                    @if($projeto->bairro || $projeto->endereco)
                        <div class="mb-4">
                            <h6>Localização</h6>
                            <div class="row">
                                @if($projeto->bairro)
                                    <div class="col-md-6">
                                        <strong>Bairro:</strong> {{ $projeto->bairro }}
                                    </div>
                                @endif
                                @if($projeto->endereco)
                                    <div class="col-md-6">
                                        <strong>Endereço:</strong> {{ $projeto->endereco }}
                                    </div>
                                @endif
                            </div>
                            @if($projeto->latitude && $projeto->longitude)
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt"></i>
                                        Coordenadas: {{ $projeto->latitude }}, {{ $projeto->longitude }}
                                    </small>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Datas -->
                    <div class="mb-4">
                        <h6>Datas</h6>
                        <div class="row">
                            @if($projeto->data_inicio)
                                <div class="col-md-4">
                                    <strong>Início:</strong> {{ $projeto->formatted_data_inicio }}
                                </div>
                            @endif
                            @if($projeto->data_fim)
                                <div class="col-md-4">
                                    <strong>Fim:</strong> {{ $projeto->formatted_data_fim }}
                                </div>
                            @endif
                            @if($projeto->data_agendamento)
                                <div class="col-md-4">
                                    <strong>Agendamento:</strong> {{ $projeto->formatted_data_agendamento }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Progresso -->
                    @if($projeto->percentual_conclusao > 0)
                        <div class="mb-4">
                            <h6>Progresso</h6>
                            <div class="progress">
                                <div class="progress-bar bg-{{ $projeto->getStatusColor() }}" 
                                     role="progressbar" 
                                     style="width: {{ $projeto->percentual_conclusao }}%"
                                     aria-valuenow="{{ $projeto->percentual_conclusao }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    {{ $projeto->percentual_conclusao }}%
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Orçamento -->
                    @if($projeto->orcamento)
                        <div class="mb-4">
                            <h6>Orçamento</h6>
                            <p class="h5 text-primary">{{ $projeto->formatted_orcamento }}</p>
                        </div>
                    @endif

                    <!-- Tags -->
                    @if($projeto->tags && count($projeto->tags) > 0)
                        <div class="mb-4">
                            <h6>Tags</h6>
                            <div>
                                @foreach($projeto->tags as $tag)
                                    <span class="badge bg-light text-dark me-1">{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Anexos -->
            @if($projeto->anexos && count($projeto->anexos) > 0)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-paperclip"></i>
                            Anexos ({{ $projeto->anexos_count }})
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($projeto->anexos as $anexo)
                                <div class="col-md-4 mb-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-file fa-2x text-muted mb-2"></i>
                                            <p class="mb-1">{{ basename($anexo) }}</p>
                                            <a href="{{ Storage::url($anexo) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Informações do Responsável -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-user"></i>
                        Responsável
                    </h6>
                </div>
                <div class="card-body">
                    @if($projeto->responsavel)
                        <p class="mb-1"><strong>{{ $projeto->responsavel }}</strong></p>
                    @else
                        <p class="text-muted mb-1">Não atribuído</p>
                    @endif
                    
                    @if($projeto->user)
                        <small class="text-muted">
                            Criado por: {{ $projeto->user->name }}
                        </small>
                    @endif
                </div>
            </div>

            <!-- Apoiador -->
            @if($projeto->apoiador)
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-handshake"></i>
                            Apoiador
                        </h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>{{ $projeto->apoiador->nome }}</strong></p>
                        <small class="text-muted">{{ $projeto->apoiador->telefone }}</small>
                    </div>
                </div>
            @endif

            <!-- Estatísticas -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-bar"></i>
                        Estatísticas
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h5 class="text-primary">{{ $projeto->getDuracaoDias() }}</h5>
                            <small class="text-muted">Dias</small>
                        </div>
                        <div class="col-6">
                            <h5 class="text-success">{{ $projeto->pontuacao ?? 'N/A' }}</h5>
                            <small class="text-muted">Pontuação</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ações Rápidas -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt"></i>
                        Ações Rápidas
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#statusModal">
                            <i class="fas fa-edit"></i> Alterar Status
                        </button>
                        <a href="{{ route('projetos.edit', $projeto) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-edit"></i> Editar Projeto
                        </a>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmarExclusao()">
                            <i class="fas fa-trash"></i> Excluir
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Projetos Relacionados -->
    @if($projetosRelacionados->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-link"></i>
                    Projetos Relacionados
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($projetosRelacionados as $projetoRel)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-{{ $projetoRel->getTipoColor() }}">
                                            {{ $projetoRel->getTipoLabel() }}
                                        </span>
                                        <span class="badge bg-{{ $projetoRel->getStatusColor() }}">
                                            {{ $projetoRel->getStatusLabel() }}
                                        </span>
                                    </div>
                                    <h6 class="card-title">{{ $projetoRel->titulo }}</h6>
                                    <p class="card-text text-muted small">{{ Str::limit($projetoRel->descricao, 100) }}</p>
                                    <small class="text-muted">{{ $projetoRel->bairro }}</small>
                                </div>
                                <div class="card-footer">
                                    <a href="{{ route('projetos.show', $projetoRel) }}" class="btn btn-sm btn-outline-primary">
                                        Ver Detalhes
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Modal para Alterar Status -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Alterar Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="statusForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="status" class="form-label">Novo Status</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="pendente">Pendente</option>
                            <option value="em_analise">Em Análise</option>
                            <option value="aprovado">Aprovado</option>
                            <option value="recusado">Recusado</option>
                            <option value="em_andamento">Em Andamento</option>
                            <option value="resolvido">Resolvido</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="percentual_conclusao" class="form-label">Percentual de Conclusão (%)</label>
                        <input type="number" name="percentual_conclusao" id="percentual_conclusao" 
                               class="form-control" min="0" max="100" value="{{ $projeto->percentual_conclusao }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Formulário para exclusão -->
<form id="deleteForm" action="{{ route('projetos.destroy', $projeto) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@endsection

@push('scripts')
<script>
document.getElementById('statusForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("projetos.update-status", $projeto) }}', {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            status: formData.get('status'),
            percentual_conclusao: formData.get('percentual_conclusao')
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Erro ao atualizar status');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erro ao atualizar status');
    });
});

function confirmarExclusao() {
    if (confirm('Tem certeza que deseja excluir este projeto? Esta ação não pode ser desfeita.')) {
        document.getElementById('deleteForm').submit();
    }
}
</script>
@endpush 