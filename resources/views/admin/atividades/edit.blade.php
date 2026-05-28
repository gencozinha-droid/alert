@extends('layouts.admin')

@section('title', 'Editar Atividade — Admin')
@section('page-title', 'Editar Atividade')
@section('page-subtitle', $atividade->titulo)

@section('content')
<div style="max-width:640px;">
    <form method="POST" action="{{ route('admin.atividades.update', $atividade) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.atividades._form', ['atividade' => $atividade])

        <div style="display:flex; gap:.75rem; justify-content:flex-end; margin-top:1.5rem;">
            <a href="{{ route('admin.atividades.index') }}" style="
                font-size:.8rem; font-weight:600; color:#7A7269; text-decoration:none;
                padding:.55rem 1.1rem; border-radius:9px;
                background:rgba(0,0,0,0.05); border:1px solid rgba(0,0,0,0.1);
                display:inline-flex; align-items:center; gap:.4rem;
            ">
                <i class="fas fa-arrow-left"></i> Cancelar
            </a>
            <button type="submit" style="
                font-size:.8rem; font-weight:700; color:#fff;
                padding:.55rem 1.4rem; border-radius:9px; cursor:pointer;
                background:linear-gradient(135deg,#5E7C8D,#4D6977);
                border:1px solid rgba(94,124,141,0.3);
                display:inline-flex; align-items:center; gap:.4rem;
                box-shadow:0 3px 10px rgba(94,124,141,0.3);
            ">
                <i class="fas fa-save"></i> Atualizar Atividade
            </button>
        </div>
    </form>
</div>
@endsection
