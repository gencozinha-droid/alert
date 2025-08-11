@extends('layouts.app')

@section('title', 'Detalhes do Contato')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-user"></i>
                            Detalhes do Contato
                        </h3>
                        <div>
                            <a href="{{ route('contatos-entidades.edit', $contatoEntidade) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="{{ route('contatos-entidades.index') }}" class="btn btn-secondary">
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
                        <div class="col-md-6">
                            <h5>Informações Pessoais</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nome:</strong></td>
                                    <td>{{ $contatoEntidade->nome }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Cargo:</strong></td>
                                    <td>{{ $contatoEntidade->cargo ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Departamento:</strong></td>
                                    <td>{{ $contatoEntidade->departamento ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($contatoEntidade->ativo)
                                            <span class="badge badge-success">Ativo</span>
                                        @else
                                            <span class="badge badge-secondary">Inativo</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Contato Principal:</strong></td>
                                    <td>
                                        @if($contatoEntidade->contato_principal)
                                            <span class="badge badge-primary">Sim</span>
                                        @else
                                            <span class="badge badge-secondary">Não</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h5>Informações de Contato</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Telefone:</strong></td>
                                    <td>
                                        @if($contatoEntidade->telefone)
                                            <i class="fas fa-phone"></i> {{ $contatoEntidade->telefone }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Celular:</strong></td>
                                    <td>
                                        @if($contatoEntidade->celular)
                                            <i class="fas fa-mobile-alt"></i> {{ $contatoEntidade->celular }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>
                                        @if($contatoEntidade->email)
                                            <i class="fas fa-envelope"></i> 
                                            <a href="mailto:{{ $contatoEntidade->email }}">{{ $contatoEntidade->email }}</a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>WhatsApp:</strong></td>
                                    <td>
                                        @if($contatoEntidade->whatsapp)
                                            <i class="fab fa-whatsapp"></i> {{ $contatoEntidade->whatsapp }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>LinkedIn:</strong></td>
                                    <td>
                                        @if($contatoEntidade->linkedin)
                                            <i class="fab fa-linkedin"></i> 
                                            <a href="{{ $contatoEntidade->linkedin }}" target="_blank">Ver perfil</a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5>Entidade</h5>
                            <div class="card">
                                <div class="card-body">
                                    <h6>{{ $contatoEntidade->entidade->nome ?? 'N/A' }}</h6>
                                    @if($contatoEntidade->entidade)
                                        <p class="text-muted">{{ $contatoEntidade->entidade->descricao ?? 'Sem descrição' }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($contatoEntidade->observacoes)
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5>Observações</h5>
                                <div class="card">
                                    <div class="card-body">
                                        <p>{{ $contatoEntidade->observacoes }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Ações Rápidas</h5>
                                </div>
                                <div class="card-body">
                                    <div class="btn-group" role="group">
                                        @if($contatoEntidade->telefone)
                                            <a href="tel:{{ $contatoEntidade->telefone }}" class="btn btn-success">
                                                <i class="fas fa-phone"></i> Ligar
                                            </a>
                                        @endif
                                        
                                        @if($contatoEntidade->celular)
                                            <a href="tel:{{ $contatoEntidade->celular }}" class="btn btn-info">
                                                <i class="fas fa-mobile-alt"></i> Celular
                                            </a>
                                        @endif
                                        
                                        @if($contatoEntidade->whatsapp)
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contatoEntidade->whatsapp) }}" 
                                               target="_blank" class="btn btn-success">
                                                <i class="fab fa-whatsapp"></i> WhatsApp
                                            </a>
                                        @endif
                                        
                                        @if($contatoEntidade->email)
                                            <a href="mailto:{{ $contatoEntidade->email }}" class="btn btn-primary">
                                                <i class="fas fa-envelope"></i> Email
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 