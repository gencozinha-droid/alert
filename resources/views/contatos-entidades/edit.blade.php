@extends('layouts.app')

@section('title', 'Editar Contato de Entidade')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit"></i>
                        Editar Contato de Entidade
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('contatos-entidades.update', $contatoEntidade) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="entidade_id">Entidade *</label>
                                    <select name="entidade_id" id="entidade_id" class="form-control @error('entidade_id') is-invalid @enderror" required>
                                        <option value="">Selecione uma entidade</option>
                                        @foreach($entidades as $entidade)
                                            <option value="{{ $entidade->id }}" {{ old('entidade_id', $contatoEntidade->entidade_id) == $entidade->id ? 'selected' : '' }}>
                                                {{ $entidade->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('entidade_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nome">Nome *</label>
                                    <input type="text" name="nome" id="nome" class="form-control @error('nome') is-invalid @enderror" 
                                           value="{{ old('nome', $contatoEntidade->nome) }}" required>
                                    @error('nome')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cargo">Cargo</label>
                                    <input type="text" name="cargo" id="cargo" class="form-control @error('cargo') is-invalid @enderror" 
                                           value="{{ old('cargo', $contatoEntidade->cargo) }}">
                                    @error('cargo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="departamento">Departamento</label>
                                    <input type="text" name="departamento" id="departamento" class="form-control @error('departamento') is-invalid @enderror" 
                                           value="{{ old('departamento', $contatoEntidade->departamento) }}">
                                    @error('departamento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="telefone">Telefone</label>
                                    <input type="text" name="telefone" id="telefone" class="form-control @error('telefone') is-invalid @enderror" 
                                           value="{{ old('telefone', $contatoEntidade->telefone) }}">
                                    @error('telefone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="celular">Celular</label>
                                    <input type="text" name="celular" id="celular" class="form-control @error('celular') is-invalid @enderror" 
                                           value="{{ old('celular', $contatoEntidade->celular) }}">
                                    @error('celular')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                                           value="{{ old('email', $contatoEntidade->email) }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="whatsapp">WhatsApp</label>
                                    <input type="text" name="whatsapp" id="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror" 
                                           value="{{ old('whatsapp', $contatoEntidade->whatsapp) }}">
                                    @error('whatsapp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="linkedin">LinkedIn</label>
                                    <input type="url" name="linkedin" id="linkedin" class="form-control @error('linkedin') is-invalid @enderror" 
                                           value="{{ old('linkedin', $contatoEntidade->linkedin) }}">
                                    @error('linkedin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="observacoes">Observações</label>
                                    <textarea name="observacoes" id="observacoes" rows="3" class="form-control @error('observacoes') is-invalid @enderror">{{ old('observacoes', $contatoEntidade->observacoes) }}</textarea>
                                    @error('observacoes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="contato_principal" id="contato_principal" class="custom-control-input" 
                                               value="1" {{ old('contato_principal', $contatoEntidade->contato_principal) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="contato_principal">
                                            Contato Principal
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="ativo" id="ativo" class="custom-control-input" 
                                               value="1" {{ old('ativo', $contatoEntidade->ativo) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="ativo">
                                            Ativo
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Atualizar
                                    </button>
                                    <a href="{{ route('contatos-entidades.show', $contatoEntidade) }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Voltar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 