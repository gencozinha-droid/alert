@extends('layouts.app')

@section('title', 'Detalhes da Ação')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-eye me-2"></i>
                    Detalhes da Ação
                </h1>
                <div>
                    <a href="{{ route('grupo-acoes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Voltar
                    </a>
                    @if($grupoAcao && $grupoAcao->id)
                        <a href="{{ route('grupo-acoes.edit', $grupoAcao) }}" class="btn btn-primary">
                            <i class="fas fa-edit me-1"></i>
                            Editar
                        </a>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Informações da Ação
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Informações Básicas</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nome:</strong></td>
                                    <td>{{ $grupoAcao->nome }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Categoria:</strong></td>
                                    <td>
                                        <span class="badge bg-primary">{{ $grupoAcao->categoria_label }}</span>
                                    </td>
                                </tr>
                                @if($grupoAcao->subcategoria)
                                <tr>
                                    <td><strong>Subcategoria:</strong></td>
                                    <td>
                                        <span class="badge bg-info">{{ $grupoAcao->subcategoria_label }}</span>
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pendente' => 'warning',
                                                'em_andamento' => 'info',
                                                'concluida' => 'success',
                                                'cancelada' => 'danger'
                                            ];
                                            $statusLabels = [
                                                'pendente' => 'Pendente',
                                                'em_andamento' => 'Em Andamento',
                                                'concluida' => 'Concluída',
                                                'cancelada' => 'Cancelada'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusColors[$grupoAcao->status] ?? 'secondary' }}">
                                            {{ $statusLabels[$grupoAcao->status] ?? $grupoAcao->status }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Datas</h6>
                            <table class="table table-borderless">
                                @if($grupoAcao->data_solicitacao)
                                <tr>
                                    <td><strong>Data da Solicitação:</strong></td>
                                    <td>{{ $grupoAcao->data_solicitacao->format('d/m/Y') }}</td>
                                </tr>
                                @endif
                                @if($grupoAcao->data_encaminhamento)
                                <tr>
                                    <td><strong>Data de Encaminhamento:</strong></td>
                                    <td>{{ $grupoAcao->data_encaminhamento->format('d/m/Y') }}</td>
                                </tr>
                                @endif
                                @if($grupoAcao->data_finalizacao)
                                <tr>
                                    <td><strong>Data de Finalização:</strong></td>
                                    <td>{{ $grupoAcao->data_finalizacao->format('d/m/Y') }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td><strong>Criado em:</strong></td>
                                    <td>{{ $grupoAcao->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Última atualização:</strong></td>
                                    <td>{{ $grupoAcao->updated_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($grupoAcao->descricao)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-muted">Descrição</h6>
                            <div class="p-3 bg-light rounded">
                                {{ $grupoAcao->descricao }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($grupoAcao->observacoes)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-muted">Observações</h6>
                            <div class="p-3 bg-light rounded">
                                {{ $grupoAcao->observacoes }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($grupoAcao->arquivos && count($grupoAcao->arquivos) > 0)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-muted">Arquivos Anexados</h6>
                            <div class="row">
                                @foreach($grupoAcao->arquivos as $arquivo)
                                <div class="col-md-4 mb-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-file fa-3x text-primary mb-2"></i>
                                            <p class="mb-1">{{ basename($arquivo) }}</p>
                                            <a href="{{ $arquivo }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-download me-1"></i>
                                                Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 