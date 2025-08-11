@extends('layouts.app')

@section('title', 'Entidades e Associações')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-building text-primary me-2"></i>
                        Entidades e Associações
                    </h1>
                    <p class="text-muted mb-0">Gestão de entidades, associações e parceiros estratégicos</p>
                </div>
                <div>
                    <a href="{{ route('entidades.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        Nova Entidade
                    </a>
                </div>
            </div>

            <!-- Estatísticas -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h4 class="mb-0">{{ $estatisticas['total'] }}</h4>
                            <small>Total de Entidades</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h4 class="mb-0">{{ $estatisticas['ativas'] }}</h4>
                            <small>Entidades Ativas</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h4 class="mb-0">{{ $estatisticas['parceiros'] }}</h4>
                            <small>Parceiros Estratégicos</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de Entidades -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>
                        Entidades Cadastradas
                    </h5>
                </div>
                <div class="card-body">
                    @if($entidades->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nome</th>
                                        <th>Tipo</th>
                                        <th>CNPJ</th>
                                        <th>Cidade/Estado</th>
                                        <th>Status</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($entidades as $entidade)
                                    <tr>
                                        <td>
                                            <strong>{{ $entidade->nome }}</strong>
                                            @if($entidade->website)
                                                <br><small><a href="{{ $entidade->website }}" target="_blank">Website</a></small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $entidade->tipo_label }}</span>
                                        </td>
                                        <td>{{ $entidade->cnpj ?? 'N/A' }}</td>
                                        <td>{{ $entidade->cidade }}/{{ $entidade->estado }}</td>
                                        <td>
                                            <span class="badge bg-{{ $entidade->status_color }}">
                                                {{ ucfirst($entidade->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('entidades.show', $entidade) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('entidades.edit', $entidade) }}" class="btn btn-sm btn-outline-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('entidades.destroy', $entidade) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tem certeza?')">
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

                        {{ $entidades->links() }}
                    @else
                        <div class="text-center py-5">
                            <h5 class="text-muted">Nenhuma entidade encontrada</h5>
                            <a href="{{ route('entidades.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>
                                Cadastrar Entidade
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 