@extends('layouts.app')

@section('title', 'Relatório de Agenda - ALERT')
@section('page-title', 'Relatório de Agenda')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>
                    Relatório de Agenda
                </h5>
            </div>
            <div class="card-body">
                <!-- Filtros -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="data_inicio" class="form-label">Data Início</label>
                        <input type="date" class="form-control" id="data_inicio" name="data_inicio" 
                               value="{{ $dataInicio }}">
                    </div>
                    <div class="col-md-4">
                        <label for="data_fim" class="form-label">Data Fim</label>
                        <input type="date" class="form-control" id="data_fim" name="data_fim" 
                               value="{{ $dataFim }}">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Filtrar
                        </button>
                    </div>
                </form>

                <!-- Estatísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <h3>{{ $estatisticas['total'] }}</h3>
                                <p class="mb-0">Total de Compromissos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <h3>{{ $estatisticas['agendados'] }}</h3>
                                <p class="mb-0">Agendados</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h3>{{ $estatisticas['confirmados'] }}</h3>
                                <p class="mb-0">Confirmados</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h3>{{ $estatisticas['realizados'] }}</h3>
                                <p class="mb-0">Realizados</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabela de Compromissos -->
                @if($agendas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Horário</th>
                                    <th>Nome</th>
                                    <th>Telefone</th>
                                    <th>Descrição</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($agendas as $agenda)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($agenda->data)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($agenda->horario)->format('H:i') }}</td>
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
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Nenhum compromisso encontrado no período selecionado</h5>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 