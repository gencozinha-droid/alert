@extends('layouts.app')

@section('title', 'Detalhes da Tarefa - ALERT')

@section('page-title', 'Detalhes da Tarefa')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-tasks"></i> 
                            {{ $tarefa->titulo }}
                        </h5>
                        <div>
                            <a href="{{ route('kanban.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Voltar
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form id="editarTarefaForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="titulo" class="form-label">Título *</label>
                                    <input type="text" class="form-control" id="titulo" name="titulo" 
                                           value="{{ $tarefa->titulo }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="coluna_id" class="form-label">Coluna *</label>
                                    <select class="form-select" id="coluna_id" name="coluna_id" required>
                                        @foreach($colunas as $coluna)
                                            <option value="{{ $coluna->id }}" 
                                                    {{ $tarefa->coluna_id == $coluna->id ? 'selected' : '' }}>
                                                {{ $coluna->nome }}
                                            </option>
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
                                            <option value="{{ $apoiador->id }}" 
                                                    {{ $tarefa->responsavel_id == $apoiador->id ? 'selected' : '' }}>
                                                {{ $apoiador->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tipo" class="form-label">Tipo *</label>
                                    <select class="form-select" id="tipo" name="tipo" required>
                                        <option value="tarefa_interna" {{ $tarefa->tipo == 'tarefa_interna' ? 'selected' : '' }}>Tarefa Interna</option>
                                        <option value="demanda_apoiador" {{ $tarefa->tipo == 'demanda_apoiador' ? 'selected' : '' }}>Demanda de Apoiador</option>
                                        <option value="obra" {{ $tarefa->tipo == 'obra' ? 'selected' : '' }}>Obra</option>
                                        <option value="outro" {{ $tarefa->tipo == 'outro' ? 'selected' : '' }}>Outro</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status *</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="a_fazer" {{ $tarefa->status == 'a_fazer' ? 'selected' : '' }}>A Fazer</option>
                                        <option value="em_andamento" {{ $tarefa->status == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                                        <option value="revisao" {{ $tarefa->status == 'revisao' ? 'selected' : '' }}>Em Revisão</option>
                                        <option value="concluida" {{ $tarefa->status == 'concluida' ? 'selected' : '' }}>Concluída</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="prioridade" class="form-label">Prioridade *</label>
                                    <select class="form-select" id="prioridade" name="prioridade" required>
                                        <option value="baixa" {{ $tarefa->prioridade == 'baixa' ? 'selected' : '' }}>Baixa</option>
                                        <option value="media" {{ $tarefa->prioridade == 'media' ? 'selected' : '' }}>Média</option>
                                        <option value="alta" {{ $tarefa->prioridade == 'alta' ? 'selected' : '' }}>Alta</option>
                                        <option value="urgente" {{ $tarefa->prioridade == 'urgente' ? 'selected' : '' }}>Urgente</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="prioridade" class="form-label">Prioridade *</label>
                                    <select class="form-select" id="prioridade" name="prioridade" required>
                                        <option value="baixa" {{ $tarefa->prioridade == 'baixa' ? 'selected' : '' }}>Baixa</option>
                                        <option value="media" {{ $tarefa->prioridade == 'media' ? 'selected' : '' }}>Média</option>
                                        <option value="alta" {{ $tarefa->prioridade == 'alta' ? 'selected' : '' }}>Alta</option>
                                        <option value="urgente" {{ $tarefa->prioridade == 'urgente' ? 'selected' : '' }}>Urgente</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="data_limite" class="form-label">Data Limite</label>
                                    <input type="date" class="form-control" id="data_limite" name="data_limite" 
                                           value="{{ $tarefa->data_limite ? $tarefa->data_limite->format('Y-m-d') : '' }}">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição</label>
                            <textarea class="form-control" id="descricao" name="descricao" rows="4">{{ $tarefa->descricao }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="observacoes" class="form-label">Observações</label>
                            <textarea class="form-control" id="observacoes" name="observacoes" rows="3">{{ $tarefa->observacoes }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Salvar Alterações
                            </button>
                            <button type="button" class="btn btn-danger" onclick="excluirTarefa()">
                                <i class="fas fa-trash"></i> Excluir Tarefa
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Informações da Tarefa -->
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informações</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Status</small>
                            <div class="mb-2">
                                <span class="badge bg-{{ $tarefa->status_color }}">
                                    <i class="{{ $tarefa->status_icon }}"></i>
                                    {{ $tarefa->status_label }}
                                </span>
                            </div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Prioridade</small>
                            <div class="mb-2">
                                <span class="badge bg-{{ $tarefa->prioridade_color }}">
                                    <i class="{{ $tarefa->prioridade_icon }}"></i>
                                    {{ $tarefa->prioridade_label }}
                                </span>
                            </div>
                        </div>
                    </div>

                    @if($tarefa->responsavel)
                        <div class="mb-2">
                            <small class="text-muted">Responsável</small>
                            <div>{{ $tarefa->responsavel->nome }}</div>
                        </div>
                    @endif

                    @if($tarefa->data_limite)
                        <div class="mb-2">
                            <small class="text-muted">Data Limite</small>
                            <div class="text-{{ $tarefa->is_atrasada ? 'danger' : 'dark' }}">
                                {{ $tarefa->formatted_data_limite }}
                                @if($tarefa->is_atrasada)
                                    <i class="fas fa-exclamation-triangle text-danger"></i>
                                    <small class="text-danger">(Atrasada {{ $tarefa->dias_atraso }} dias)</small>
                                @elseif($tarefa->dias_restantes)
                                    <small class="text-info">(Restam {{ $tarefa->dias_restantes }} dias)</small>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if($tarefa->data_conclusao)
                        <div class="mb-2">
                            <small class="text-muted">Data Conclusão</small>
                            <div>{{ $tarefa->formatted_data_conclusao }}</div>
                        </div>
                    @endif

                    <div class="mb-2">
                        <small class="text-muted">Criado por</small>
                        <div>{{ $tarefa->criadoPor->nome }}</div>
                    </div>

                    <div class="mb-2">
                        <small class="text-muted">Criado em</small>
                        <div>{{ $tarefa->created_at->format('d/m/Y H:i') }}</div>
                    </div>

                    @if($tarefa->updated_at != $tarefa->created_at)
                        <div class="mb-2">
                            <small class="text-muted">Última atualização</small>
                            <div>{{ $tarefa->updated_at->format('d/m/Y H:i') }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Ações Rápidas -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-bolt"></i> Ações Rápidas</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($tarefa->status != 'concluida')
                            <button class="btn btn-success btn-sm" onclick="marcarConcluida()">
                                <i class="fas fa-check"></i> Marcar como Concluída
                            </button>
                        @endif
                        
                        @if($tarefa->status == 'a_fazer')
                            <button class="btn btn-primary btn-sm" onclick="iniciarTarefa()">
                                <i class="fas fa-play"></i> Iniciar Tarefa
                            </button>
                        @endif
                        
                        @if($tarefa->status == 'em_andamento')
                            <button class="btn btn-warning btn-sm" onclick="enviarRevisao()">
                                <i class="fas fa-eye"></i> Enviar para Revisão
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('editarTarefaForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("kanban.update", $tarefa) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Tarefa atualizada com sucesso!');
            window.location.href = '{{ route("kanban.index") }}';
        }
    });
});

function excluirTarefa() {
    if (confirm('Tem certeza que deseja excluir esta tarefa?')) {
        fetch('{{ route("kanban.destroy", $tarefa) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Tarefa excluída com sucesso!');
                window.location.href = '{{ route("kanban.index") }}';
            }
        });
    }
}

function marcarConcluida() {
    atualizarStatus('concluida');
}

function iniciarTarefa() {
    atualizarStatus('em_andamento');
}

function enviarRevisao() {
    atualizarStatus('revisao');
}

function atualizarStatus(status) {
    fetch('{{ route("kanban.update-status", $tarefa) }}', {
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
@endsection 