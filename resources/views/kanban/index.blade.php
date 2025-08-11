@extends('layouts.app')

@section('title', 'Kanban - Gestão de Tarefas - ALERT')

@section('page-title', 'Kanban - Gestão de Tarefas')

@section('content')
<div class="kanban-container">
    <!-- Estatísticas Gerais -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $totalTarefas }}</h4>
                            <small>Total de Tarefas</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-tasks fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $tarefasConcluidas }}</h4>
                            <small>Concluídas</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $tarefasUrgentes }}</h4>
                            <small>Urgentes</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $tarefasAtrasadas }}</h4>
                            <small>Atrasadas</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progresso Geral -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-line"></i> Progresso Geral</h5>
                </div>
                <div class="card-body">
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ $progressoGeral }}%" 
                             aria-valuenow="{{ $progressoGeral }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                            {{ $progressoGeral }}%
                        </div>
                    </div>
                    <small class="text-muted">Percentual de tarefas concluídas</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Ações -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-trello"></i> Quadro Kanban</h5>
                <div>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#novaTarefaModal">
                        <i class="fas fa-plus"></i> Nova Tarefa
                    </button>
                    <a href="{{ route('kanban.relatorio') }}" class="btn btn-info btn-sm">
                        <i class="fas fa-chart-bar"></i> Relatório
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quadro Kanban -->
    <div class="kanban-board">
        <div class="row">
            @foreach($colunas as $coluna)
                <div class="col-md-3 mb-4">
                    <div class="kanban-column">
                        <div class="kanban-column-header" style="background-color: {{ $coluna->cor }}">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 text-white">
                                    <i class="{{ $coluna->icone }}"></i>
                                    {{ $coluna->nome }}
                                </h6>
                                <span class="badge bg-light text-dark">{{ $coluna->tarefas_count }}</span>
                            </div>
                            @if($coluna->limite_tarefas)
                                <div class="mt-2">
                                    <div class="progress" style="height: 5px;">
                                        <div class="progress-bar bg-light" role="progressbar" 
                                             style="width: {{ $coluna->progresso }}%" 
                                             aria-valuenow="{{ $coluna->progresso }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small class="text-white">{{ $coluna->tarefas_count }}/{{ $coluna->limite_tarefas }}</small>
                                </div>
                            @endif
                        </div>
                        <div class="kanban-column-body">
                            <div class="kanban-tasks" data-coluna-id="{{ $coluna->id }}">
                                @foreach($coluna->tarefas as $tarefa)
                                    <div class="kanban-task" data-tarefa-id="{{ $tarefa->id }}" draggable="true">
                                        <div class="task-header">
                                            <div class="task-priority">
                                                <span class="badge bg-{{ $tarefa->prioridade_color }}">
                                                    <i class="{{ $tarefa->prioridade_icon }}"></i>
                                                    {{ $tarefa->prioridade_label }}
                                                </span>
                                            </div>
                                            <div class="task-actions">
                                                <button class="btn btn-sm btn-outline-secondary" 
                                                        onclick="editarTarefa({{ $tarefa->id }})"
                                                        title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="task-content">
                                            <div class="task-type mb-2">
                                                <span class="badge bg-{{ $tarefa->tipo_color }}">
                                                    <i class="{{ $tarefa->tipo_icon }}"></i>
                                                    {{ $tarefa->tipo_label }}
                                                </span>
                                            </div>
                                            <h6 class="task-title">{{ $tarefa->titulo }}</h6>
                                            @if($tarefa->descricao)
                                                <p class="task-description">{{ Str::limit($tarefa->descricao, 100) }}</p>
                                            @endif
                                        </div>
                                        <div class="task-footer">
                                            @if($tarefa->responsavel)
                                                <div class="task-assignee">
                                                    <small class="text-muted">
                                                        <i class="fas fa-user"></i>
                                                        {{ $tarefa->responsavel->nome }}
                                                    </small>
                                                </div>
                                            @endif
                                            @if($tarefa->data_limite)
                                                <div class="task-deadline">
                                                    <small class="text-{{ $tarefa->is_atrasada ? 'danger' : 'muted' }}">
                                                        <i class="fas fa-calendar"></i>
                                                        {{ $tarefa->formatted_data_limite }}
                                                        @if($tarefa->is_atrasada)
                                                            <i class="fas fa-exclamation-triangle text-danger"></i>
                                                        @endif
                                                    </small>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Modal Nova Tarefa -->
<div class="modal fade" id="novaTarefaModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nova Tarefa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="novaTarefaForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="titulo" class="form-label">Título *</label>
                                <input type="text" class="form-control" id="titulo" name="titulo" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="coluna_id" class="form-label">Coluna *</label>
                                <select class="form-select" id="coluna_id" name="coluna_id" required>
                                    @foreach($colunas as $coluna)
                                        <option value="{{ $coluna->id }}">{{ $coluna->nome }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="responsavel_id" class="form-label">Responsável</label>
                                <select class="form-select" id="responsavel_id" name="responsavel_id">
                                    <option value="">Selecione...</option>
                                    @foreach($apoiadores as $apoiador)
                                        <option value="{{ $apoiador->id }}">{{ $apoiador->nome }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="prioridade" class="form-label">Prioridade *</label>
                                <select class="form-select" id="prioridade" name="prioridade" required>
                                    <option value="baixa">Baixa</option>
                                    <option value="media" selected>Média</option>
                                    <option value="alta">Alta</option>
                                    <option value="urgente">Urgente</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tipo" class="form-label">Tipo *</label>
                                <select class="form-select" id="tipo" name="tipo" required>
                                    <option value="tarefa_interna" selected>Tarefa Interna</option>
                                    <option value="demanda_apoiador">Demanda de Apoiador</option>
                                    <option value="obra">Obra</option>
                                    <option value="outro">Outro</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="data_limite" class="form-label">Data Limite</label>
                                <input type="date" class="form-control" id="data_limite" name="data_limite">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="observacoes" class="form-label">Observações</label>
                                <textarea class="form-control" id="observacoes" name="observacoes" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Criar Tarefa</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.kanban-container {
    padding: 20px;
}

.kanban-column {
    background: #f8f9fa;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    height: 600px;
    display: flex;
    flex-direction: column;
}

.kanban-column-header {
    padding: 15px;
    border-radius: 8px 8px 0 0;
    color: white;
}

.kanban-column-body {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
}

.kanban-tasks {
    min-height: 100px;
}

.kanban-task {
    background: white;
    border-radius: 6px;
    padding: 12px;
    margin-bottom: 10px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    cursor: move;
    transition: all 0.2s ease;
}

.kanban-task:hover {
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    transform: translateY(-1px);
}

.task-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.task-content {
    margin-bottom: 8px;
}

.task-title {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 4px;
}

.task-description {
    font-size: 12px;
    color: #6c757d;
    margin-bottom: 0;
}

.task-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 11px;
}

.task-assignee, .task-deadline {
    flex: 1;
}

.kanban-task.dragging {
    opacity: 0.5;
}

.kanban-column.drag-over {
    background-color: #e3f2fd;
}
</style>

<script>
// Drag and Drop functionality
document.addEventListener('DOMContentLoaded', function() {
    const tasks = document.querySelectorAll('.kanban-task');
    const columns = document.querySelectorAll('.kanban-tasks');

    tasks.forEach(task => {
        task.addEventListener('dragstart', handleDragStart);
        task.addEventListener('dragend', handleDragEnd);
    });

    columns.forEach(column => {
        column.addEventListener('dragover', handleDragOver);
        column.addEventListener('drop', handleDrop);
        column.addEventListener('dragenter', handleDragEnter);
        column.addEventListener('dragleave', handleDragLeave);
    });
});

function handleDragStart(e) {
    e.target.classList.add('dragging');
    e.dataTransfer.setData('text/plain', e.target.dataset.tarefaId);
}

function handleDragEnd(e) {
    e.target.classList.remove('dragging');
}

function handleDragOver(e) {
    e.preventDefault();
}

function handleDragEnter(e) {
    e.preventDefault();
    e.target.closest('.kanban-column').classList.add('drag-over');
}

function handleDragLeave(e) {
    e.target.closest('.kanban-column').classList.remove('drag-over');
}

function handleDrop(e) {
    e.preventDefault();
    const column = e.target.closest('.kanban-tasks');
    const tarefaId = e.dataTransfer.getData('text/plain');
    const colunaId = column.dataset.colunaId;
    
    // Encontrar a posição onde a tarefa foi solta
    const tasks = Array.from(column.querySelectorAll('.kanban-task'));
    const dropIndex = tasks.findIndex(task => {
        const rect = task.getBoundingClientRect();
        return e.clientY < rect.top + rect.height / 2;
    });
    
    const ordem = dropIndex === -1 ? tasks.length : dropIndex;
    
    // Mover a tarefa via AJAX
    fetch(`/kanban/tarefas/${tarefaId}/move`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            coluna_id: colunaId,
            ordem: ordem
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
    
    e.target.closest('.kanban-column').classList.remove('drag-over');
}

// Form submission
document.getElementById('novaTarefaForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/kanban/tarefas', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
});

function editarTarefa(tarefaId) {
    window.open(`/kanban/tarefas/${tarefaId}`, '_blank');
}
</script>
@endsection 