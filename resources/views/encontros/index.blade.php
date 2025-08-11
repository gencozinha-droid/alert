@extends('layouts.app')

@section('title', 'Encontros')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-calendar-alt text-primary me-2"></i>
                        Encontros
                    </h1>
                    <p class="text-muted mb-0">Gestão de encontros com entidades e associações</p>
                </div>
                <div>
                    <a href="{{ route('encontros.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        Novo Encontro
                    </a>
                </div>
            </div>

            <!-- Filtros -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">Todos</option>
                                <option value="agendado" {{ request('status') == 'agendado' ? 'selected' : '' }}>Agendado</option>
                                <option value="realizado" {{ request('status') == 'realizado' ? 'selected' : '' }}>Realizado</option>
                                <option value="cancelado" {{ request('status') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                <option value="adiado" {{ request('status') == 'adiado' ? 'selected' : '' }}>Adiado</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tipo</label>
                            <select name="tipo" class="form-select">
                                <option value="">Todos</option>
                                <option value="reuniao" {{ request('tipo') == 'reuniao' ? 'selected' : '' }}>Reunião</option>
                                <option value="evento" {{ request('tipo') == 'evento' ? 'selected' : '' }}>Evento</option>
                                <option value="visita" {{ request('tipo') == 'visita' ? 'selected' : '' }}>Visita</option>
                                <option value="parceria" {{ request('tipo') == 'parceria' ? 'selected' : '' }}>Parceria</option>
                                <option value="apresentacao" {{ request('tipo') == 'apresentacao' ? 'selected' : '' }}>Apresentação</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Data Início</label>
                            <input type="date" name="data_inicio" class="form-control" value="{{ request('data_inicio') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Data Fim</label>
                            <input type="date" name="data_fim" class="form-control" value="{{ request('data_fim') }}">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>
                                Filtrar
                            </button>
                            <a href="{{ route('encontros.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>
                                Limpar
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Lista de Encontros -->
            <div class="card">
                <div class="card-body">
                    @if($encontros->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Data</th>
                                        <th>Título</th>
                                        <th>Entidade</th>
                                        <th>Tipo</th>
                                        <th>Status</th>
                                        <th>Responsável</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($encontros as $encontro)
                                        <tr>
                                            <td>
                                                <strong>{{ $encontro->data_formatada }}</strong>
                                                @if($encontro->hora_formatada)
                                                    <br><small class="text-muted">{{ $encontro->hora_formatada }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ $encontro->titulo }}</strong>
                                                @if($encontro->local)
                                                    <br><small class="text-muted">{{ $encontro->local }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('entidades.show', $encontro->entidade) }}">
                                                    {{ $encontro->entidade->nome }}
                                                </a>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $encontro->tipo_label }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $encontro->status_color }}">
                                                    {{ $encontro->status_label }}
                                                </span>
                                            </td>
                                            <td>{{ $encontro->user->name }}</td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('encontros.show', $encontro) }}" class="btn btn-info" title="Ver detalhes">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('encontros.edit', $encontro) }}" class="btn btn-warning" title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('encontros.destroy', $encontro) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger" title="Excluir" onclick="return confirm('Tem certeza?')">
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

                        <div class="d-flex justify-content-center mt-4">
                            {{ $encontros->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Nenhum encontro encontrado</h5>
                            <p class="text-muted">Comece criando seu primeiro encontro.</p>
                            <a href="{{ route('encontros.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>
                                Criar Encontro
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 