@extends('layouts.app')

@section('title', 'Obras - ALERT')

@section('page-title', 'Gestão de Obras')

@section('content')
<div class="row">
    <!-- Estatísticas Gerais -->
    <div class="col-12 mb-4">
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">{{ $obrasEmAndamento }}</h4>
                                <small>Em Andamento</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-play-circle fa-2x"></i>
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
                                <h4 class="mb-0">{{ $obrasPausadas }}</h4>
                                <small>Pausadas</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-pause-circle fa-2x"></i>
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
                                <h4 class="mb-0">{{ $obrasConcluidas }}</h4>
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
                <div class="card bg-secondary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">{{ $obrasPrevistas }}</h4>
                                <small>Previstas</small>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-calendar fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estatísticas por Categoria -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Obras por Categoria</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2 mb-3">
                        <div class="text-center">
                            <div class="h4 text-primary">{{ $obrasInfraestrutura }}</div>
                            <small class="text-muted">Infraestrutura</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="text-center">
                            <div class="h4 text-success">{{ $obrasSaude }}</div>
                            <small class="text-muted">Saúde</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="text-center">
                            <div class="h4 text-info">{{ $obrasEducacao }}</div>
                            <small class="text-muted">Educação</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="text-center">
                            <div class="h4 text-warning">{{ $obrasTransporte }}</div>
                            <small class="text-muted">Transporte</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="text-center">
                            <div class="h4 text-danger">{{ $obrasSeguranca }}</div>
                            <small class="text-muted">Segurança</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="text-center">
                            <div class="h4 text-secondary">{{ $obrasOutros }}</div>
                            <small class="text-muted">Outros</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progresso Geral -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-tasks"></i> Progresso Geral das Obras</h5>
            </div>
            <div class="card-body">
                <div class="progress" style="height: 25px;">
                    <div class="progress-bar bg-success" role="progressbar" 
                         style="width: {{ $progressoObras }}%" 
                         aria-valuenow="{{ $progressoObras }}" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                        {{ $progressoObras }}%
                    </div>
                </div>
                <small class="text-muted">Percentual de obras concluídas</small>
            </div>
        </div>
    </div>

    <!-- Ações -->
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h5><i class="fas fa-list"></i> Lista de Obras</h5>
            <div>
                <a href="{{ route('obras.relatorio') }}" class="btn btn-info btn-sm">
                    <i class="fas fa-chart-bar"></i> Relatório
                </a>
                <a href="{{ route('obras.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Nova Obra
                </a>
            </div>
        </div>
    </div>

    <!-- Tabela de Obras -->
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                @if($obras->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Título</th>
                                    <th>Apoiador</th>
                                    <th>Categoria</th>
                                    <th>Status</th>
                                    <th>Progresso</th>
                                    <th>Data Início</th>
                                    <th>Previsão</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($obras as $obra)
                                    <tr>
                                        <td>
                                            <strong>{{ $obra->titulo }}</strong>
                                            @if($obra->local)
                                                <br><small class="text-muted">{{ $obra->local }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($obra->apoiador)
                                                <span class="badge bg-info">{{ $obra->apoiador->nome }}</span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $obra->categoria_color }}">
                                                <i class="{{ $obra->categoria_icon }}"></i>
                                                {{ $obra->categoria_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $obra->status_color }}">
                                                <i class="{{ $obra->status_icon }}"></i>
                                                {{ $obra->status_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-{{ $obra->progresso_color }}" 
                                                     role="progressbar" 
                                                     style="width: {{ $obra->percentual_conclusao }}%" 
                                                     aria-valuenow="{{ $obra->percentual_conclusao }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                    {{ $obra->formatted_percentual }}
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $obra->formatted_data_inicio }}</td>
                                        <td>
                                            @if($obra->data_prevista_conclusao)
                                                {{ $obra->formatted_data_prevista }}
                                                @if($obra->dias_atraso > 0)
                                                    <br><small class="text-danger">Atraso: {{ $obra->dias_atraso }} dias</small>
                                                @elseif($obra->dias_restantes)
                                                    <br><small class="text-info">Restam: {{ $obra->dias_restantes }} dias</small>
                                                @endif
                                            @else
                                                <span class="text-muted">Não definida</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('obras.show', $obra) }}" 
                                                   class="btn btn-outline-info" 
                                                   title="Ver detalhes">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('obras.edit', $obra) }}" 
                                                   class="btn btn-outline-warning" 
                                                   title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('obras.destroy', $obra) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Tem certeza que deseja excluir esta obra?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-outline-danger" 
                                                            title="Excluir">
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

                    <!-- Paginação -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $obras->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-tools fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Nenhuma obra registrada</h5>
                        <p class="text-muted">Comece registrando a primeira obra do município.</p>
                        <a href="{{ route('obras.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Registrar Primeira Obra
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 