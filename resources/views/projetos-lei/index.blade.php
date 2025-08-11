@extends('layouts.app')

@section('title', 'Projetos de Lei - ALERT')
@section('page-title', 'Projetos de Lei')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-file-alt me-2"></i>
                    Projetos de Lei
                </h5>
                <a href="{{ route('projetos-lei.create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Novo Projeto
                </a>
            </div>
            <div class="card-body">
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Módulo de Projetos de Lei</h5>
                    <p class="text-muted">Este módulo está em desenvolvimento.</p>
                    <a href="{{ route('projetos-lei.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Criar Primeiro Projeto
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 