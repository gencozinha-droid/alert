@extends('layouts.app')

@section('title', 'Detalhes do Bairro')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-map-marker-alt"></i>
                            {{ $bairro->nome }}
                        </h3>
                        <div>
                            <a href="{{ route('bairros.edit', $bairro) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="{{ route('bairros.index') }}" class="btn btn-secondary">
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
                            <h5>Informações do Bairro</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nome:</strong></td>
                                    <td>{{ $bairro->nome }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Distrito:</strong></td>
                                    <td>{{ $bairro->distrito->nome ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Descrição:</strong></td>
                                    <td>{{ $bairro->descricao ?? 'Sem descrição' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($bairro->ativo)
                                            <span class="badge badge-success">Ativo</span>
                                        @else
                                            <span class="badge badge-secondary">Inativo</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Criado em:</strong></td>
                                    <td>{{ $bairro->created_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Última atualização:</strong></td>
                                    <td>{{ $bairro->updated_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h5>Estatísticas</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-primary">
                                            <i class="fas fa-users"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total de Apoiadores</span>
                                            <span class="info-box-number">{{ $estatisticas['total_apoiadores'] }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-success">
                                            <i class="fas fa-user-check"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Apoiadores Ativos</span>
                                            <span class="info-box-number">{{ $estatisticas['apoiadores_ativos'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-warning">
                                            <i class="fas fa-exclamation-circle"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total de Reclamações</span>
                                            <span class="info-box-number">{{ $estatisticas['total_reclamacoes'] }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-info">
                                            <i class="fas fa-check-circle"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Reclamações Resolvidas</span>
                                            <span class="info-box-number">{{ $estatisticas['reclamacoes_resolvidas'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-users"></i>
                                        Apoiadores ({{ $bairro->apoiadores->count() }})
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if($bairro->apoiadores->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Nome</th>
                                                        <th>Status</th>
                                                        <th>Ações</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($bairro->apoiadores->take(5) as $apoiador)
                                                        <tr>
                                                            <td>{{ $apoiador->nome }}</td>
                                                            <td>
                                                                @if($apoiador->ativo)
                                                                    <span class="badge badge-success">Ativo</span>
                                                                @else
                                                                    <span class="badge badge-secondary">Inativo</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('apoiadores.show', $apoiador) }}" 
                                                                   class="btn btn-sm btn-info">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        @if($bairro->apoiadores->count() > 5)
                                            <div class="text-center mt-2">
                                                <a href="{{ route('apoiadores.index', ['bairro_id' => $bairro->id]) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    Ver todos os apoiadores
                                                </a>
                                            </div>
                                        @endif
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i>
                                            Nenhum apoiador registrado neste bairro.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-exclamation-circle"></i>
                                        Reclamações ({{ $bairro->reclamacoes->count() }})
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if($bairro->reclamacoes->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Título</th>
                                                        <th>Status</th>
                                                        <th>Ações</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($bairro->reclamacoes->take(5) as $reclamacao)
                                                        <tr>
                                                            <td>{{ Str::limit($reclamacao->titulo, 30) }}</td>
                                                            <td>
                                                                @if($reclamacao->status == 'pendente')
                                                                    <span class="badge badge-warning">Pendente</span>
                                                                @elseif($reclamacao->status == 'em_andamento')
                                                                    <span class="badge badge-info">Em Andamento</span>
                                                                @elseif($reclamacao->status == 'resolvida')
                                                                    <span class="badge badge-success">Resolvida</span>
                                                                @else
                                                                    <span class="badge badge-secondary">{{ $reclamacao->status }}</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('reclamacoes.show', $reclamacao) }}" 
                                                                   class="btn btn-sm btn-info">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        @if($bairro->reclamacoes->count() > 5)
                                            <div class="text-center mt-2">
                                                <a href="{{ route('reclamacoes.index', ['bairro_id' => $bairro->id]) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    Ver todas as reclamações
                                                </a>
                                            </div>
                                        @endif
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i>
                                            Nenhuma reclamação registrada neste bairro.
                                        </div>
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
@endsection 