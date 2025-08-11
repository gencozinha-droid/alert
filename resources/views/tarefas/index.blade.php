@extends('layouts.app')

@section('title', 'Tarefas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-tasks"></i>
                            Tarefas
                        </h3>
                        <a href="{{ route('tarefas.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Nova Tarefa
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Responsável</th>
                                    <th>Prioridade</th>
                                    <th>Status</th>
                                    <th>Data</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tarefas as $tarefa)
                                    <tr>
                                        <td>
                                            <strong>{{ $tarefa->titulo }}</strong>
                                        </td>
                                        <td>{{ $tarefa->responsavel ?? 'N/A' }}</td>
                                        <td>
                                            @if($tarefa->prioridade == 'baixa')
                                                <span class="badge badge-success">Baixa</span>
                                            @elseif($tarefa->prioridade == 'media')
                                                <span class="badge badge-warning">Média</span>
                                            @elseif($tarefa->prioridade == 'alta')
                                                <span class="badge badge-danger">Alta</span>
                                            @elseif($tarefa->prioridade == 'urgente')
                                                <span class="badge badge-dark">Urgente</span>
                                            @else
                                                <span class="badge badge-secondary">{{ $tarefa->prioridade }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($tarefa->status == 'pendente')
                                                <span class="badge badge-warning">Pendente</span>
                                            @elseif($tarefa->status == 'em_andamento')
                                                <span class="badge badge-info">Em Andamento</span>
                                            @elseif($tarefa->status == 'concluida')
                                                <span class="badge badge-success">Concluída</span>
                                            @else
                                                <span class="badge badge-secondary">{{ $tarefa->status }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $tarefa->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('tarefas.show', $tarefa) }}" 
                                                   class="btn btn-sm btn-info" title="Ver">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('tarefas.edit', $tarefa) }}" 
                                                   class="btn btn-sm btn-warning" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('tarefas.destroy', $tarefa) }}" 
                                                      method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Tem certeza que deseja excluir esta tarefa?')"
                                                            title="Excluir">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle"></i>
                                                Nenhuma tarefa encontrada.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center">
                        {{ $tarefas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 