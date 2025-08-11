@extends('layouts.app')

@section('title', 'Detalhes da Transação - Finanças')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="fas fa-eye"></i>
                        Detalhes da Transação
                    </h3>
                    <div>
                        <a href="{{ route('financas.edit', 1) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="{{ route('financas.index') }}" class="btn btn-secondary">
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
                            <h5>Informações da Transação</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Tipo:</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $tipo == 'receita' ? 'success' : 'danger' }}">
                                            {{ ucfirst($tipo ?? 'Receita') }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Categoria:</strong></td>
                                    <td>{{ ucfirst($categoria ?? 'Campanha') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Valor:</strong></td>
                                    <td>R$ {{ number_format($valor ?? 0, 2, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Data:</strong></td>
                                    <td>{{ $data ?? date('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Descrição:</strong></td>
                                    <td>{{ $descricao ?? 'Descrição da transação' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Forma de Pagamento:</strong></td>
                                    <td>{{ ucfirst($forma_pagamento ?? 'Dinheiro') }}</td>
                                </tr>
                                @if(isset($observacoes) && $observacoes)
                                <tr>
                                    <td><strong>Observações:</strong></td>
                                    <td>{{ $observacoes }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        
                        <div class="col-md-4">
                            <h5>Informações do Sistema</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>ID:</strong></td>
                                    <td>#{{ $id ?? 1 }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Criado em:</strong></td>
                                    <td>{{ $created_at ?? date('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Última atualização:</strong></td>
                                    <td>{{ $updated_at ?? date('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Responsável:</strong></td>
                                    <td>{{ $user ?? 'Sistema' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <form action="{{ route('financas.destroy', 1) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Tem certeza que deseja excluir esta transação?')">
                                    <i class="fas fa-trash"></i> Excluir Transação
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