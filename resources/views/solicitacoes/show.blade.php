@extends('layouts.app')

@section('title', 'Detalhes da Solicitação')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-clipboard-list"></i>
                            Detalhes da Solicitação
                        </h3>
                        <div>
                            <a href="{{ route('solicitacoes.edit', $solicitacao) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="{{ route('solicitacoes.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Voltar
                            </a>
                        </div>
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
                            <h5>Informações da Solicitação</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Título:</strong></td>
                                    <td>{{ $solicitacao->titulo }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Descrição:</strong></td>
                                    <td>{{ $solicitacao->descricao }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Tipo:</strong></td>
                                    <td>{{ $solicitacao->tipo_text }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $solicitacao->status_color }}">
                                            {{ $solicitacao->status_text }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Prioridade:</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $solicitacao->prioridade_color }}">
                                            {{ $solicitacao->prioridade_text }}
                                        </span>
                                    </td>
                                </tr>
                                @if($solicitacao->data_limite)
                                <tr>
                                    <td><strong>Data Limite:</strong></td>
                                    <td>{{ $solicitacao->data_limite->format('d/m/Y') }}</td>
                                </tr>
                                @endif
                                @if($solicitacao->observacoes)
                                <tr>
                                    <td><strong>Observações:</strong></td>
                                    <td>{{ $solicitacao->observacoes }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        
                        <div class="col-md-4">
                            <h5>Informações do Solicitante</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nome:</strong></td>
                                    <td>{{ $solicitacao->apoiador->nome }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Telefone:</strong></td>
                                    <td>{{ $solicitacao->apoiador->telefone ?? 'Não informado' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Responsável:</strong></td>
                                    <td>{{ $solicitacao->user->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Criado em:</strong></td>
                                    <td>{{ $solicitacao->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Última atualização:</strong></td>
                                    <td>{{ $solicitacao->updated_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <form action="{{ route('solicitacoes.destroy', $solicitacao) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Tem certeza que deseja excluir esta solicitação?')">
                                    <i class="fas fa-trash"></i> Excluir Solicitação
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