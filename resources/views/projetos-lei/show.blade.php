@extends('layouts.app')

@section('title', 'Detalhes do Projeto de Lei - ALERT')
@section('page-title', 'Detalhes do Projeto de Lei')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-file-alt me-2"></i>
                    Detalhes do Projeto de Lei
                </h5>
                <div class="btn-group">
                    <a href="{{ route('projetos-lei.edit', 1) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <a href="{{ route('projetos-lei.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Voltar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Detalhes do Projeto de Lei</h5>
                    <p class="text-muted">Esta funcionalidade está em desenvolvimento.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 