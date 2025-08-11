@extends('layouts.app')

@section('title', 'Solicitações')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-clipboard-list"></i>
                            Solicitações
                        </h3>
                        <a href="{{ route('solicitacoes.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Nova Solicitação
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
                                    <th>Solicitante</th>
                                    <th>Status</th>
                                    <th>Data</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($solicitacoes as $solicitacao)
                                    <tr>
                                        <td>
                                            <strong>{{ $solicitacao->titulo }}</strong>
                                        </td>
                                        <td>{{ $solicitacao->apoiador->nome ?? 'N/A' }}</td>
                                        <td>
                                            @if($solicitacao->status == 'pendente')
                                                <span class="badge badge-warning">Pendente</span>
                                            @elseif($solicitacao->status == 'em_andamento')
                                                <span class="badge badge-info">Em Andamento</span>
                                            @elseif($solicitacao->status == 'concluida')
                                                <span class="badge badge-success">Concluída</span>
                                            @else
                                                <span class="badge badge-secondary">{{ $solicitacao->status }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $solicitacao->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('solicitacoes.show', $solicitacao) }}" 
                                                   class="btn btn-sm btn-info" title="Ver">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('solicitacoes.edit', $solicitacao) }}" 
                                                   class="btn btn-sm btn-warning" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('solicitacoes.destroy', $solicitacao) }}" 
                                                      method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Tem certeza que deseja excluir esta solicitação?')"
                                                            title="Excluir">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle"></i>
                                                Nenhuma solicitação encontrada.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center">
                        {{ $solicitacoes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 