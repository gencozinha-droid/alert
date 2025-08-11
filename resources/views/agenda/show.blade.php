@extends('layouts.app')

@section('title', 'Detalhes do Compromisso - ALERT')
@section('page-title', 'Detalhes do Compromisso')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-check me-2"></i>
                    Detalhes do Compromisso
                </h5>
                <div class="btn-group">
                    <a href="{{ route('agenda.edit', $agenda) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <a href="{{ route('agenda.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Voltar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Informações Básicas</h6>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nome:</label>
                            <p class="form-control-plaintext">{{ $agenda->nome }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Data:</label>
                            <p class="form-control-plaintext">{{ \Carbon\Carbon::parse($agenda->data)->format('d/m/Y') }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Horário:</label>
                            <p class="form-control-plaintext">{{ \Carbon\Carbon::parse($agenda->horario)->format('H:i') }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Telefone:</label>
                            <p class="form-control-plaintext">{{ $agenda->telefone ?? 'Não informado' }}</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Status e Observações</h6>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status:</label>
                            <div>
                                @switch($agenda->status)
                                    @case('agendado')
                                        <span class="badge bg-warning">Agendado</span>
                                        @break
                                    @case('confirmado')
                                        <span class="badge bg-info">Confirmado</span>
                                        @break
                                    @case('realizado')
                                        <span class="badge bg-success">Realizado</span>
                                        @break
                                    @case('cancelado')
                                        <span class="badge bg-danger">Cancelado</span>
                                        @break
                                @endswitch
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Descrição:</label>
                            <div class="border rounded p-3 bg-light">
                                {{ $agenda->descricao }}
                            </div>
                        </div>
                        
                        @if($agenda->observacoes)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Observações:</label>
                            <div class="border rounded p-3 bg-light">
                                {{ $agenda->observacoes }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-12">
                        <h6 class="text-muted mb-3">Informações do Sistema</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Criado em:</label>
                                <p class="form-control-plaintext">{{ $agenda->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Última atualização:</label>
                                <p class="form-control-plaintext">{{ $agenda->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">ID:</label>
                                <p class="form-control-plaintext">{{ $agenda->id }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 