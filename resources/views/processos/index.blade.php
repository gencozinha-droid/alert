@extends('layouts.app')

@section('title', 'Processos')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="fas fa-cogs text-primary"></i>
                Processos
            </h1>
            <p class="text-muted">Gerencie obras, impedimentos, reclamações, solicitações e entregas de forma unificada</p>
        </div>
        <div>
            <a href="{{ route('processos.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Novo Processo
            </a>
            <a href="{{ route('processos.relatorio') }}" class="btn btn-outline-secondary">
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

    <!-- Filtros Otimizados -->
    <x-interactive-card 
        title="Filtros Avançados" 
        subtitle="Filtre os processos rapidamente" 
        icon="filter" 
        color="info"
        :expandable="true"
        :default-expanded="request()->hasAny(['subtipo', 'status', 'fase', 'bairro', 'search'])"
        id="filtros">
        
        <form method="GET" action="{{ route('processos.index') }}" class="row g-3">
            <div class="col-md-2">
                <label class="form-label">Subtipo</label>
                <select name="subtipo" class="form-select">
                    <option value="">Todos os tipos</option>
                    @foreach($subtipos as $value => $label)
                        <option value="{{ $value }}" {{ request('subtipo') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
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
            <div class="col-md-2">
                <label class="form-label">Fase</label>
                <select name="fase" class="form-select">
                    <option value="">Todas as fases</option>
                    @foreach($fases as $value => $label)
                        <option value="{{ $value }}" {{ request('fase') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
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
            <div class="col-md-2">
                <label class="form-label">Buscar</label>
                <input type="text" name="search" class="form-control" placeholder="Título, descrição..." value="{{ request('search') }}">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Filtrar
                </button>
                <a href="{{ route('processos.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> Limpar
                </a>
            </div>
        </form>
    </x-interactive-card>

    <!-- Lista de Processos -->
    <div class="row">
        @forelse($processos as $processo)
            <div class="col-md-6 col-lg-4 mb-4 fade-in">
                <div class="card h-100 card-status-{{ $processo->status }}">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="{{ $processo->getSubtipoIcon() }} fa-2x text-{{ $processo->getSubtipoColor() }}"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $processo->getSubtipoLabel() }}</h6>
                                <small class="text-muted">{{ $processo->bairro ?: 'N/A' }}</small>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge badge-status-{{ $processo->status }} mb-1">
                                <i class="{{ $processo->getStatusIcon() }}"></i>
                                {{ $processo->getStatusLabel() }}
                            </span>
                            <br>
                            <span class="badge bg-{{ $processo->getFaseColor() }}">
                                <i class="{{ $processo->getFaseIcon() }}"></i>
                                {{ $processo->getFaseLabel() }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">{{ $processo->titulo }}</h5>
                        <p class="card-text text-muted mb-3">{{ Str::limit($processo->descricao, 120) }}</p>
                        
                        <!-- Informações do Responsável -->
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar-sm me-2">
                                <i class="fas fa-user-circle fa-2x text-muted"></i>
                            </div>
                            <div>
                                <small class="text-muted">Responsável</small>
                                <div class="fw-semibold">{{ $processo->responsavel ?: 'Não definido' }}</div>
                            </div>
                        </div>

                        <!-- Progresso da Fase -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted">Progresso da Fase</small>
                                <small class="fw-bold">{{ $processo->getProgressoPercentual() }}%</small>
                            </div>
                            <div class="progress" style="height: 8px; border-radius: 4px;">
                                <div class="progress-bar bg-{{ $processo->getFaseColor() }}" 
                                     style="width: {{ $processo->getProgressoPercentual() }}%"></div>
                            </div>
                        </div>

                        <!-- Tags -->
                        @if($processo->tags && count($processo->tags) > 0)
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">Tags</small>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach(array_slice($processo->tags, 0, 3) as $tag)
                                        <span class="badge bg-light text-dark">{{ $tag }}</span>
                                    @endforeach
                                    @if(count($processo->tags) > 3)
                                        <span class="badge bg-light text-dark">+{{ count($processo->tags) - 3 }}</span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if($processo->tags)
                            <div class="mb-2">
                                @foreach(array_slice($processo->tags, 0, 3) as $tag)
                                    <span class="badge bg-light text-dark me-1">{{ $tag }}</span>
                                @endforeach
                                @if(count($processo->tags) > 3)
                                    <span class="badge bg-light text-dark">+{{ count($processo->tags) - 3 }}</span>
                                @endif
                            </div>
                        @endif

                        <!-- Informações e Indicadores -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <small class="text-muted me-3">
                                    <i class="fas fa-calendar-alt"></i> {{ $processo->formatted_created_at }}
                                </small>
                                @if($processo->isUrgente())
                                    <span class="badge bg-danger">
                                        <i class="fas fa-exclamation-triangle"></i> Urgente
                                    </span>
                                @endif
                            </div>
                            <div class="d-flex gap-1">
                                @if($processo->anexos_count > 0)
                                    <span class="badge bg-info" title="{{ $processo->anexos_count }} anexos">
                                        <i class="fas fa-paperclip"></i> {{ $processo->anexos_count }}
                                    </span>
                                @endif
                                @if($processo->comentarios_count > 0)
                                    <span class="badge bg-secondary" title="{{ $processo->comentarios_count }} comentários">
                                        <i class="fas fa-comments"></i> {{ $processo->comentarios_count }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Ações Rápidas -->
                        <div class="d-flex gap-2">
                            <a href="{{ route('processos.show', $processo) }}" class="btn btn-primary btn-sm flex-fill">
                                <i class="fas fa-eye"></i> Ver Detalhes
                            </a>
                            <a href="{{ route('processos.edit', $processo) }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($processo->podeAvancarFase())
                                <button type="button" class="btn btn-success btn-sm" onclick="avancarFase({{ $processo->id }})" title="Avançar Fase">
                                    <i class="fas fa-forward"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h5>Nenhum processo encontrado</h5>
                        <p class="text-muted">Crie seu primeiro processo para começar a gerenciar suas ações.</p>
                        <a href="{{ route('processos.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Criar Primeiro Processo
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Paginação -->
    @if($processos->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $processos->links() }}
        </div>
    @endif
</div>

<!-- Modal para Avançar Fase com Preview -->
<div class="modal fade" id="avancarFaseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Preview do Processo -->
            <div class="modal-preview" id="processoPreview">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h4 class="mb-2" id="processoTitulo">Título do Processo</h4>
                        <div class="d-flex align-items-center gap-3">
                            <span class="status-badge" id="processoStatus">Status</span>
                            <small class="text-white-50">
                                <i class="fas fa-user"></i> <span id="processoResponsavel">Responsável</span>
                            </small>
                            <small class="text-white-50">
                                <i class="fas fa-calendar"></i> <span id="processoData">Data</span>
                            </small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="mb-2">
                            <small class="text-white-50">Fase Atual</small>
                            <div class="fw-bold" id="processoFaseAtual">Fase Atual</div>
                        </div>
                        <div>
                            <small class="text-white-50">Próxima Fase</small>
                            <div class="fw-bold" id="processoProximaFase">Próxima Fase</div>
                        </div>
                    </div>
                </div>
                
                <!-- Últimos Comentários -->
                <div class="mt-3" id="ultimosComentarios">
                    <small class="text-white-50 d-block mb-1">Últimos Comentários</small>
                    <div class="bg-white bg-opacity-10 p-2 rounded" id="comentariosPreview">
                        <!-- Comentários serão carregados aqui -->
                    </div>
                </div>
            </div>
            
            <!-- Formulário -->
            <form id="avancarFaseForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="comentario" class="form-label fw-bold">
                                    <i class="fas fa-comment"></i> Comentário sobre a mudança de fase
                                </label>
                                <textarea name="comentario" id="comentario" class="form-control" rows="4" 
                                          placeholder="Descreva o que foi realizado nesta fase, próximos passos, observações importantes..."></textarea>
                                <div class="form-text">
                                    <i class="fas fa-info-circle"></i> Este comentário será registrado no histórico do processo
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informações</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-2">
                                        <small class="text-muted">Duração da Fase</small>
                                        <div class="fw-bold" id="duracaoFase">--</div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">Progresso Geral</small>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar" id="progressoGeral" style="width: 0%"></div>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">Anexos</small>
                                        <div class="fw-bold" id="totalAnexos">0</div>
                                    </div>
                                    <div>
                                        <small class="text-muted">Comentários</small>
                                        <div class="fw-bold" id="totalComentarios">0</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-forward"></i> Avançar Fase
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let processoIdAtual = null;
let processoData = null;

function avancarFase(processoId) {
    processoIdAtual = processoId;
    
    // Carregar dados do processo
    fetch(`/processos/${processoId}/json`)
        .then(response => response.json())
        .then(data => {
            processoData = data;
            preencherModalPreview(data);
            $('#avancarFaseModal').modal('show');
        })
        .catch(error => {
            console.error('Erro ao carregar dados do processo:', error);
            $('#avancarFaseModal').modal('show');
        });
}

function preencherModalPreview(data) {
    // Título e informações básicas
    document.getElementById('processoTitulo').textContent = data.titulo;
    document.getElementById('processoStatus').textContent = data.status_label;
    document.getElementById('processoResponsavel').textContent = data.responsavel || 'Não definido';
    document.getElementById('processoData').textContent = data.formatted_created_at;
    
    // Fases
    document.getElementById('processoFaseAtual').textContent = data.fase_label;
    document.getElementById('processoProximaFase').textContent = data.proxima_fase_label || 'Finalizado';
    
    // Comentários
    const comentariosPreview = document.getElementById('comentariosPreview');
    if (data.comentarios && data.comentarios.length > 0) {
        const ultimosComentarios = data.comentarios.slice(-3);
        comentariosPreview.innerHTML = ultimosComentarios.map(comentario => 
            `<div class="mb-1"><small>${comentario}</small></div>`
        ).join('');
    } else {
        comentariosPreview.innerHTML = '<small class="text-white-50">Nenhum comentário registrado</small>';
    }
    
    // Informações do card lateral
    document.getElementById('duracaoFase').textContent = data.duracao_dias + ' dias';
    document.getElementById('progressoGeral').style.width = data.progresso_percentual + '%';
    document.getElementById('totalAnexos').textContent = data.anexos_count || 0;
    document.getElementById('totalComentarios').textContent = data.comentarios_count || 0;
}

document.getElementById('avancarFaseForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const comentario = formData.get('comentario');
    
    // Mostrar loading
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Avançando...';
    submitBtn.disabled = true;
    
    fetch(`/processos/${processoIdAtual}/avancar-fase`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            comentario: comentario
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Fechar modal
            $('#avancarFaseModal').modal('hide');
            
            // Mostrar feedback
            showFeedback('Fase avançada com sucesso!', 'success');
            
            // Recarregar página após um breve delay
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showFeedback(data.message || 'Erro ao avançar fase', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showFeedback('Erro ao avançar fase', 'danger');
    })
    .finally(() => {
        // Restaurar botão
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Animações suaves para os cards
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.fade-in');
    cards.forEach((card, index) => {
        card.style.animationDelay = (index * 0.1) + 's';
    });
});
</script>
@endpush 