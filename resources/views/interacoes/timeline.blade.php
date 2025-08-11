@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-clock text-primary me-2"></i>
                    Timeline Global - Todas as Interações
                </h1>
                <div>
                    <a href="{{ route('interacoes.index') }}" class="btn btn-outline-primary me-2">
                        <i class="fas fa-users me-1"></i>CRM Político
                    </a>
                    <a href="{{ route('interacoes.relatorio') }}" class="btn btn-outline-info">
                        <i class="fas fa-chart-bar me-1"></i>Relatório
                    </a>
                </div>
            </div>

            <!-- Filtros -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label">Tipo de Interação</label>
                            <select class="form-select" id="filtro-tipo">
                                <option value="">Todos os tipos</option>
                                <option value="engajamento">Engajamentos</option>
                                <option value="registro">Atividades</option>
                                <option value="reclamacao">Reclamações</option>
                                <option value="tarefa">Tarefas</option>
                                <option value="obra">Obras</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Apoiador</label>
                            <select class="form-select" id="filtro-apoiador">
                                <option value="">Todos os apoiadores</option>
                                @foreach(\App\Models\Apoiador::orderBy('nome')->get() as $apoiador)
                                    <option value="{{ $apoiador->id }}">{{ $apoiador->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Período</label>
                            <select class="form-select" id="filtro-periodo">
                                <option value="">Todos os períodos</option>
                                <option value="hoje">Hoje</option>
                                <option value="semana">Última semana</option>
                                <option value="mes">Último mês</option>
                                <option value="trimestre">Último trimestre</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div>
                                <button class="btn btn-primary" id="aplicar-filtros">
                                    <i class="fas fa-filter me-1"></i>Aplicar Filtros
                                </button>
                                <button class="btn btn-outline-secondary" id="limpar-filtros">
                                    <i class="fas fa-times me-1"></i>Limpar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline Global -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-stream me-2"></i>
                        Timeline de Interações ({{ $timelineGlobal->total() }} registros)
                    </h5>
                </div>
                <div class="card-body">
                    @if($timelineGlobal->count() > 0)
                        <div class="timeline-global">
                            @foreach($timelineGlobal as $item)
                                <div class="timeline-item" 
                                     data-tipo="{{ $item['tipo'] }}" 
                                     data-apoiador="{{ $item['apoiador']->id }}">
                                    <div class="timeline-marker bg-primary">
                                        <i class="fas fa-circle"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="card">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm me-3">
                                                        <i class="fas fa-user-circle fa-2x text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="card-title mb-0">{{ $item['titulo'] }}</h6>
                                                        <small class="text-muted">{{ $item['apoiador']->nome }}</small>
                                                    </div>
                                                </div>
                                                <div class="d-flex gap-2">
                                                    <span class="badge badge-primary">
                                                        {{ ucfirst($item['tipo']) }}
                                                    </span>
                                                    <small class="text-muted">
                                                        {{ \Carbon\Carbon::parse($item['data'])->format('d/m/Y H:i') }}
                                                    </small>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <p class="card-text">{{ $item['descricao'] }}</p>
                                                
                                                <!-- Informações específicas por tipo -->
                                                @if($item['tipo'] == 'engajamento')
                                                    @if(isset($item['item']->pontuacao))
                                                        <div class="mb-2">
                                                            <small class="text-muted">Pontuação:</small>
                                                            <div class="progress" style="height: 8px;">
                                                                <div class="progress-bar bg-warning" 
                                                                     style="width: {{ ($item['item']->pontuacao / 10) * 100 }}%">
                                                                </div>
                                                            </div>
                                                            <small class="text-muted">{{ $item['item']->pontuacao }}/10</small>
                                                        </div>
                                                    @endif
                                                @endif

                                                @if($item['tipo'] == 'registro')
                                                    @if(isset($item['item']->duracao))
                                                        <div class="mb-2">
                                                            <small class="text-muted">
                                                                <i class="fas fa-clock me-1"></i>
                                                                Duração: {{ $item['item']->duracao }} minutos
                                                            </small>
                                                        </div>
                                                    @endif
                                                @endif

                                                @if($item['tipo'] == 'tarefa')
                                                    @if(isset($item['item']->prioridade))
                                                        <div class="mb-2">
                                                            <span class="badge badge-warning">
                                                                {{ ucfirst($item['item']->prioridade) }}
                                                            </span>
                                                        </div>
                                                    @endif
                                                @endif

                                                @if($item['tipo'] == 'obra')
                                                    @if(isset($item['item']->percentual_conclusao))
                                                        <div class="mb-2">
                                                            <small class="text-muted">Progresso:</small>
                                                            <div class="progress" style="height: 8px;">
                                                                <div class="progress-bar bg-success" 
                                                                     style="width: {{ $item['item']->percentual_conclusao }}%">
                                                                </div>
                                                            </div>
                                                            <small class="text-muted">{{ $item['item']->percentual_conclusao }}%</small>
                                                        </div>
                                                    @endif
                                                @endif

                                                <!-- Ações -->
                                                <div class="mt-3">
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <a href="{{ route('interacoes.show', $item['apoiador']->id) }}" 
                                                           class="btn btn-outline-primary btn-sm" 
                                                           title="Ver Timeline do Apoiador">
                                                            <i class="fas fa-user me-1"></i>Apoiador
                                                        </a>
                                                        @if($item['tipo'] == 'engajamento')
                                                            <a href="{{ route('engajamentos.show', $item['item']->id) }}" 
                                                               class="btn btn-outline-info btn-sm" 
                                                               title="Ver Detalhes">
                                                                <i class="fas fa-eye me-1"></i>Detalhes
                                                            </a>
                                                        @endif
                                                        @if($item['tipo'] == 'registro')
                                                            <a href="{{ route('registros.show', $item['item']->id) }}" 
                                                               class="btn btn-outline-success btn-sm" 
                                                               title="Ver Detalhes">
                                                                <i class="fas fa-eye me-1"></i>Detalhes
                                                            </a>
                                                        @endif
                                                        @if($item['tipo'] == 'reclamacao')
                                                            <a href="{{ route('reclamacoes.show', $item['item']->id) }}" 
                                                               class="btn btn-outline-danger btn-sm" 
                                                               title="Ver Detalhes">
                                                                <i class="fas fa-eye me-1"></i>Detalhes
                                                            </a>
                                                        @endif
                                                        @if($item['tipo'] == 'tarefa')
                                                            <a href="{{ route('kanban.show', $item['item']->id) }}" 
                                                               class="btn btn-outline-warning btn-sm" 
                                                               title="Ver Detalhes">
                                                                <i class="fas fa-eye me-1"></i>Detalhes
                                                            </a>
                                                        @endif
                                                        @if($item['tipo'] == 'obra')
                                                            <a href="{{ route('obras.show', $item['item']->id) }}" 
                                                               class="btn btn-outline-info btn-sm" 
                                                               title="Ver Detalhes">
                                                                <i class="fas fa-eye me-1"></i>Detalhes
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Paginação -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $timelineGlobal->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Nenhuma interação encontrada</h5>
                            <p class="text-muted">Não há interações registradas no período selecionado.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline-global {
    position: relative;
    padding: 20px 0;
}

.timeline-global::before {
    content: '';
    position: absolute;
    left: 30px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
    padding-left: 60px;
    opacity: 0;
    left: -20px;
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 0;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
}

.timeline-marker.engajamento { background: #007bff; }
.timeline-marker.registro { background: #28a745; }
.timeline-marker.reclamacao { background: #dc3545; }
.timeline-marker.tarefa { background: #ffc107; }
.timeline-marker.obra { background: #17a2b8; }

.timeline-content {
    position: relative;
}

.timeline-content .card {
    border-left: 4px solid #007bff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.timeline-content .card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    transform: translateY(-2px);
    transition: all 0.3s ease;
}

.avatar-sm {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Animações suaves
    $('.timeline-item').each(function(index) {
        $(this).delay(index * 100).animate({
            opacity: 1,
            left: 0
        }, 500);
    });

    // Filtros
    $('#aplicar-filtros').click(function() {
        const tipo = $('#filtro-tipo').val();
        const apoiador = $('#filtro-apoiador').val();
        const periodo = $('#filtro-periodo').val();

        $('.timeline-item').each(function() {
            let mostrar = true;

            if (tipo && $(this).data('tipo') !== tipo) {
                mostrar = false;
            }

            if (apoiador && $(this).data('apoiador') != apoiador) {
                mostrar = false;
            }

            if (mostrar) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    $('#limpar-filtros').click(function() {
        $('#filtro-tipo, #filtro-apoiador, #filtro-periodo').val('');
        $('.timeline-item').show();
    });
});
</script>
@endpush 