@extends('layouts.app')

@section('title', 'Calendário')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-calendar-alt"></i>
                            Calendário
                        </h3>
                        <div>
                            <button class="btn btn-success" onclick="adicionarEvento()">
                                <i class="fas fa-plus"></i> Novo Evento
                            </button>
                            <button class="btn btn-info" onclick="exportarCalendario()">
                                <i class="fas fa-download"></i> Exportar
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-filter"></i>
                                        Filtros
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="tipo_evento">Tipo de Evento</label>
                                        <select id="tipo_evento" class="form-control">
                                            <option value="">Todos</option>
                                            <option value="encontro">Encontros</option>
                                            <option value="reuniao">Reuniões</option>
                                            <option value="visita">Visitas</option>
                                            <option value="evento">Eventos</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="status_evento">Status</label>
                                        <select id="status_evento" class="form-control">
                                            <option value="">Todos</option>
                                            <option value="agendado">Agendado</option>
                                            <option value="em_andamento">Em Andamento</option>
                                            <option value="concluido">Concluído</option>
                                            <option value="cancelado">Cancelado</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="responsavel">Responsável</label>
                                        <select id="responsavel" class="form-control">
                                            <option value="">Todos</option>
                                            <option value="usuario1">Usuário 1</option>
                                            <option value="usuario2">Usuário 2</option>
                                        </select>
                                    </div>
                                    
                                    <button class="btn btn-primary btn-block" onclick="aplicarFiltros()">
                                        <i class="fas fa-search"></i> Aplicar Filtros
                                    </button>
                                </div>
                            </div>
                            
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-list"></i>
                                        Próximos Eventos
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div id="proximos-eventos">
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i>
                                            Nenhum evento próximo.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-9">
                            <div id="calendario"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Adicionar/Editar Evento -->
<div class="modal fade" id="eventoModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventoModalTitle">
                    <i class="fas fa-calendar-plus"></i>
                    Novo Evento
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="eventoForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="titulo">Título *</label>
                                <input type="text" id="titulo" name="titulo" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tipo">Tipo *</label>
                                <select id="tipo" name="tipo" class="form-control" required>
                                    <option value="">Selecione</option>
                                    <option value="encontro">Encontro</option>
                                    <option value="reuniao">Reunião</option>
                                    <option value="visita">Visita</option>
                                    <option value="evento">Evento</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="data_inicio">Data de Início *</label>
                                <input type="datetime-local" id="data_inicio" name="data_inicio" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="data_fim">Data de Fim *</label>
                                <input type="datetime-local" id="data_fim" name="data_fim" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="responsavel">Responsável</label>
                                <select id="responsavel" name="responsavel" class="form-control">
                                    <option value="">Selecione</option>
                                    <option value="usuario1">Usuário 1</option>
                                    <option value="usuario2">Usuário 2</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select id="status" name="status" class="form-control">
                                    <option value="agendado">Agendado</option>
                                    <option value="em_andamento">Em Andamento</option>
                                    <option value="concluido">Concluído</option>
                                    <option value="cancelado">Cancelado</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="descricao">Descrição</label>
                        <textarea id="descricao" name="descricao" rows="3" class="form-control"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="local">Local</label>
                        <input type="text" id="local" name="local" class="form-control">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="salvarEvento()">
                    <i class="fas fa-save"></i> Salvar
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/pt-br.js'></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendario');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'pt-br',
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        buttonText: {
            today: 'Hoje',
            month: 'Mês',
            week: 'Semana',
            day: 'Dia',
            list: 'Lista'
        },
        editable: true,
        selectable: true,
        selectMirror: true,
        dayMaxEvents: true,
        weekends: true,
        
        select: function(arg) {
            adicionarEvento(arg.startStr, arg.endStr);
        },
        
        eventClick: function(arg) {
            editarEvento(arg.event);
        },
        
        eventDrop: function(arg) {
            // Atualizar data do evento
            console.log('Evento movido:', arg.event.title);
        },
        
        events: [
            // Eventos de exemplo
            {
                title: 'Reunião com Apoiadores',
                start: '2024-01-15T10:00:00',
                end: '2024-01-15T12:00:00',
                color: '#007bff'
            },
            {
                title: 'Visita ao Bairro',
                start: '2024-01-16T14:00:00',
                end: '2024-01-16T16:00:00',
                color: '#28a745'
            }
        ]
    });
    
    calendar.render();
});

function adicionarEvento(dataInicio = '', dataFim = '') {
    $('#eventoModalTitle').html('<i class="fas fa-calendar-plus"></i> Novo Evento');
    $('#eventoForm')[0].reset();
    
    if (dataInicio) {
        $('#data_inicio').val(dataInicio);
    }
    if (dataFim) {
        $('#data_fim').val(dataFim);
    }
    
    $('#eventoModal').modal('show');
}

function editarEvento(evento) {
    $('#eventoModalTitle').html('<i class="fas fa-edit"></i> Editar Evento');
    $('#titulo').val(evento.title);
    $('#data_inicio').val(evento.start.toISOString().slice(0, 16));
    $('#data_fim').val(evento.end.toISOString().slice(0, 16));
    
    $('#eventoModal').modal('show');
}

function salvarEvento() {
    // Lógica para salvar evento
    alert('Evento salvo com sucesso!');
    $('#eventoModal').modal('hide');
}

function aplicarFiltros() {
    // Lógica para aplicar filtros
    alert('Filtros aplicados!');
}

function exportarCalendario() {
    // Lógica para exportar calendário
    alert('Calendário exportado!');
}
</script>
@endpush
@endsection 