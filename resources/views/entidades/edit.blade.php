@extends('layouts.app')

@section('title', 'Editar Entidade')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-edit text-primary me-2"></i>
                        Editar Entidade
                    </h1>
                    <p class="text-muted mb-0">{{ $entidade->nome }}</p>
                </div>
                <div>
                    <a href="{{ route('entidades.show', $entidade) }}" class="btn btn-secondary">
                        <i class="fas fa-eye me-2"></i>
                        Ver Detalhes
                    </a>
                    <a href="{{ route('entidades.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Voltar
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-building me-2"></i>
                        Dados da Entidade
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('entidades.update', $entidade) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nome da Entidade *</label>
                                    <input type="text" class="form-control" name="nome" value="{{ old('nome', $entidade->nome) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Tipo *</label>
                                    <select class="form-select" name="tipo" required>
                                        <option value="">Selecione o tipo</option>
                                        @foreach($tipos as $key => $tipo)
                                            <option value="{{ $key }}" {{ old('tipo', $entidade->tipo) == $key ? 'selected' : '' }}>
                                                {{ $tipo }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">CNPJ</label>
                                    <input type="text" class="form-control" name="cnpj" value="{{ old('cnpj', $entidade->cnpj) }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Área de Atuação</label>
                                    <select class="form-select" name="area_atuacao">
                                        <option value="">Selecione a área</option>
                                        @foreach($areas as $key => $area)
                                            <option value="{{ $key }}" {{ old('area_atuacao', $entidade->area_atuacao) == $key ? 'selected' : '' }}>
                                                {{ $area }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Endereço *</label>
                                    <input type="text" class="form-control" name="endereco" value="{{ old('endereco', $entidade->endereco) }}" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Bairro *</label>
                                            <input type="text" class="form-control" name="bairro" value="{{ old('bairro', $entidade->bairro) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">CEP *</label>
                                            <input type="text" class="form-control" name="cep" value="{{ old('cep', $entidade->cep) }}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label">Cidade *</label>
                                            <input type="text" class="form-control" name="cidade" value="{{ old('cidade', $entidade->cidade) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Estado *</label>
                                            <input type="text" class="form-control" name="estado" value="{{ old('estado', $entidade->estado) }}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Telefone</label>
                                    <input type="text" class="form-control" name="telefone" value="{{ old('telefone', $entidade->telefone) }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">E-mail</label>
                                    <input type="email" class="form-control" name="email" value="{{ old('email', $entidade->email) }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Website</label>
                                    <input type="url" class="form-control" name="website" value="{{ old('website', $entidade->website) }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nome do Responsável</label>
                                    <input type="text" class="form-control" name="responsavel_nome" value="{{ old('responsavel_nome', $entidade->responsavel_nome) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Cargo</label>
                                    <input type="text" class="form-control" name="responsavel_cargo" value="{{ old('responsavel_cargo', $entidade->responsavel_cargo) }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status *</label>
                                    <select class="form-select" name="status" required>
                                        <option value="ativo" {{ old('status', $entidade->status) == 'ativo' ? 'selected' : '' }}>Ativo</option>
                                        <option value="inativo" {{ old('status', $entidade->status) == 'inativo' ? 'selected' : '' }}>Inativo</option>
                                        <option value="pendente" {{ old('status', $entidade->status) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" name="parceiro_strategico" value="1" {{ old('parceiro_strategico', $entidade->parceiro_strategico) ? 'checked' : '' }}>
                                        <label class="form-check-label">
                                            Parceiro Estratégico
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('entidades.show', $entidade) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Atualizar Entidade
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 