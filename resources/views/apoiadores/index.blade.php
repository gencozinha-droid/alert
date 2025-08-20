@extends('layouts.app')

@section('title', 'Apoiadores - ALERT')
@section('page-title', 'Apoiadores')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i>
                    Lista de Apoiadores
                </h5>
                <a href="{{ route('apoiadores.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Novo Apoiador
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Nome</th>
                                <th>Email</th>
                                <th>Telefone</th>
                                <th>Cidade</th>
                                <th>Status</th>
                                <th>Documentos</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($apoiadores as $apoiador)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-3">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px;">
                                                    {{ strtoupper(substr($apoiador->nome, 0, 1)) }}
                                                </div>
                                            </div>
                                            <div>
                                                <strong>{{ $apoiador->nome }}</strong>
                                                @if($apoiador->data_nascimento)
                                                    <br><small class="text-muted">{{ $apoiador->data_nascimento->format('d/m/Y') }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $apoiador->email }}</td>
                                    <td>{{ $apoiador->telefone }}</td>
                                    <td>
                                        @if($apoiador->cidade)
                                            {{ $apoiador->cidade }}, {{ $apoiador->estado }}
                                        @else
                                            <span class="text-muted">Não informado</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($apoiador->ativo)
                                            <span class="badge bg-success">Ativo</span>
                                        @else
                                            <span class="badge bg-secondary">Inativo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $apoiador->documentos->count() }} docs</span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('apoiadores.show', $apoiador) }}" class="btn btn-sm btn-outline-primary" title="Visualizar">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('apoiadores.edit', $apoiador) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" action="{{ route('apoiadores.destroy', $apoiador) }}" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir este apoiador?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-users fa-3x mb-3"></i>
                                            <h5>Nenhum apoiador cadastrado</h5>
                                            <p>Clique no botão "Novo Apoiador" para começar a cadastrar.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($apoiadores, 'hasPages') && $apoiadores->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $apoiadores->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 