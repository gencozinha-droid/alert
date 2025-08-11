@extends('layouts.app')

@section('title', 'Detalhes da Entrega')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="fas fa-eye"></i>
                        Detalhes da Entrega
                    </h3>
                    <div>
                        <a href="{{ route('entregas.edit', $entrega) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="{{ route('entregas.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            <h5>Informações da Entrega</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Título:</strong></td>
                                    <td>{{ $entrega->titulo }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Descrição:</strong></td>
                                    <td>{{ $entrega->descricao }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Tipo:</strong></td>
                                    <td>{{ $entrega->tipo_text }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $entrega->status_color }}">
                                            {{ $entrega->status_text }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Data de Entrega:</strong></td>
                                    <td>{{ $entrega->data_entrega->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Local:</strong></td>
                                    <td>{{ $entrega->local }}</td>
                                </tr>
                                @if($entrega->impacto)
                                <tr>
                                    <td><strong>Impacto:</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $entrega->impacto_color }}">
                                            {{ $entrega->impacto_text }}
                                        </span>
                                    </td>
                                </tr>
                                @endif
                                @if($entrega->observacoes)
                                <tr>
                                    <td><strong>Observações:</strong></td>
                                    <td>{{ $entrega->observacoes }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        
                        <div class="col-md-4">
                            <h5>Informações do Sistema</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>ID:</strong></td>
                                    <td>#{{ $entrega->id }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Apoiador:</strong></td>
                                    <td>{{ $entrega->apoiador->nome }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Responsável:</strong></td>
                                    <td>{{ $entrega->user->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Criado em:</strong></td>
                                    <td>{{ $entrega->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Última atualização:</strong></td>
                                    <td>{{ $entrega->updated_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <form action="{{ route('entregas.destroy', $entrega) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Tem certeza que deseja excluir esta entrega?')">
                                    <i class="fas fa-trash"></i> Excluir Entrega
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 