@extends('layouts.app')

@section('title', 'Agenda Diária - ALERT')
@section('page-title', 'Agenda Diária')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-day me-2"></i>
                    Compromissos do Dia
                </h5>
                <div class="d-flex gap-2">
                    <form method="GET" class="d-flex gap-2">
                        <input type="date" name="data" value="{{ $data }}" class="form-control" style="width: auto;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    <a href="{{ route('agenda.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Novo Compromisso
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($agendas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Horário</th>
                                    <th>Nome</th>
                                    <th>Telefone</th>
                                    <th>Descrição</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($agendas as $agenda)
                                <tr>
                                    <td>
                                        <strong>{{ \Carbon\Carbon::parse($agenda->horario)->format('H:i') }}</strong>
                                    </td>
                                    <td>{{ $agenda->nome }}</td>
                                    <td>{{ $agenda->telefone ?? '-' }}</td>
                                    <td>
                                        <span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{ $agenda->descricao }}">
                                            {{ $agenda->descricao }}
                                        </span>
                                    </td>
                                    <td>
                                        @switch($agenda->status)
                                            @case('agendado')
                                                <span class="badge bg-warning">Agendado</span>
                                                @break
                                            @case('confirmado')
                                                <span class="badge bg-info">Confirmado</span>
                                                @break
                                            @case('realizado')
                                                <span class="badge bg-success">Realizado</span>
                                                @break
                                            @case('cancelado')
                                                <span class="badge bg-danger">Cancelado</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('agenda.show', $agenda) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('agenda.edit', $agenda) }}" class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" action="{{ route('agenda.destroy', $agenda) }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tem certeza que deseja excluir este compromisso?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-center mt-3">
                        {{ $agendas->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Nenhum compromisso encontrado para esta data</h5>
                        <p class="text-muted">Clique em "Novo Compromisso" para adicionar um compromisso.</p>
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
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-calendar-check fa-2x"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="card-title mb-1">Total Hoje</h6>
                        <h3 class="mb-0">{{ $agendas->total() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="card-title mb-1">Agendados</h6>
                        <h3 class="mb-0">{{ $agendas->where('status', 'agendado')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="card-title mb-1">Confirmados</h6>
                        <h3 class="mb-0">{{ $agendas->where('status', 'confirmado')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-double fa-2x"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="card-title mb-1">Realizados</h6>
                        <h3 class="mb-0">{{ $agendas->where('status', 'realizado')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 