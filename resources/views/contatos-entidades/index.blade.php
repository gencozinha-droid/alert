@extends('layouts.app')

@section('title', 'Contatos de Entidades')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-address-book"></i>
                            Contatos de Entidades
                        </h3>
                        <a href="{{ route('contatos-entidades.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Novo Contato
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
                                    <th>Nome</th>
                                    <th>Entidade</th>
                                    <th>Cargo</th>
                                    <th>Telefone</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($contatos as $contato)
                                    <tr>
                                        <td>
                                            <strong>{{ $contato->nome }}</strong>
                                            @if($contato->contato_principal)
                                                <span class="badge badge-primary">Principal</span>
                                            @endif
                                        </td>
                                        <td>{{ $contato->entidade->nome ?? 'N/A' }}</td>
                                        <td>{{ $contato->cargo ?? 'N/A' }}</td>
                                        <td>
                                            @if($contato->telefone)
                                                <i class="fas fa-phone"></i> {{ $contato->telefone }}
                                            @endif
                                            @if($contato->celular)
                                                <br><i class="fas fa-mobile-alt"></i> {{ $contato->celular }}
                                            @endif
                                        </td>
                                        <td>
                                            @if($contato->email)
                                                <i class="fas fa-envelope"></i> {{ $contato->email }}
                                            @endif
                                        </td>
                                        <td>
                                            @if($contato->ativo)
                                                <span class="badge badge-success">Ativo</span>
                                            @else
                                                <span class="badge badge-secondary">Inativo</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('contatos-entidades.show', $contato) }}" 
                                                   class="btn btn-sm btn-info" title="Ver">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('contatos-entidades.edit', $contato) }}" 
                                                   class="btn btn-sm btn-warning" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('contatos-entidades.destroy', $contato) }}" 
                                                      method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Tem certeza que deseja excluir este contato?')"
                                                            title="Excluir">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle"></i>
                                                Nenhum contato encontrado.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center">
                        {{ $contatos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 