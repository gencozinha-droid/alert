@extends('layouts.app')

@section('title', 'Editar Solicitação')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit"></i>
                        Editar Solicitação
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('solicitacoes.update', $solicitacao) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="apoiador_id">Apoiador *</label>
                                    <select name="apoiador_id" id="apoiador_id" class="form-control @error('apoiador_id') is-invalid @enderror" required>
                                        <option value="">Selecione um apoiador</option>
                                        @foreach($apoiadores as $apoiador)
                                            <option value="{{ $apoiador->id }}" {{ old('apoiador_id', $solicitacao->apoiador_id) == $apoiador->id ? 'selected' : '' }}>
                                                {{ $apoiador->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('apoiador_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tipo">Tipo *</label>
                                    <select name="tipo" id="tipo" class="form-control @error('tipo') is-invalid @enderror" required>
                                        <option value="">Selecione o tipo</option>
                                        @foreach($tipos as $key => $tipo)
                                            <option value="{{ $key }}" {{ old('tipo', $solicitacao->tipo) == $key ? 'selected' : '' }}>
                                                {{ $tipo }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('tipo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="titulo">Título *</label>
                                    <input type="text" name="titulo" id="titulo" class="form-control @error('titulo') is-invalid @enderror" 
                                           value="{{ old('titulo', $solicitacao->titulo) }}" required>
                                    @error('titulo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="prioridade">Prioridade *</label>
                                    <select name="prioridade" id="prioridade" class="form-control @error('prioridade') is-invalid @enderror" required>
                                        <option value="">Selecione a prioridade</option>
                                        @foreach($prioridades as $key => $prioridade)
                                            <option value="{{ $key }}" {{ old('prioridade', $solicitacao->prioridade) == $key ? 'selected' : '' }}>
                                                {{ $prioridade }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('prioridade')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="data_limite">Data Limite</label>
                                    <input type="date" name="data_limite" id="data_limite" class="form-control @error('data_limite') is-invalid @enderror" 
                                           value="{{ old('data_limite', $solicitacao->data_limite ? $solicitacao->data_limite->format('Y-m-d') : '') }}">
                                    @error('data_limite')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status *</label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="pendente" {{ old('status', $solicitacao->status) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                                        <option value="em_andamento" {{ old('status', $solicitacao->status) == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                                        <option value="concluida" {{ old('status', $solicitacao->status) == 'concluida' ? 'selected' : '' }}>Concluída</option>
                                        <option value="cancelada" {{ old('status', $solicitacao->status) == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="descricao">Descrição *</label>
                            <textarea name="descricao" id="descricao" rows="4" class="form-control @error('descricao') is-invalid @enderror" required>{{ old('descricao', $solicitacao->descricao) }}</textarea>
                            @error('descricao')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="observacoes">Observações</label>
                            <textarea name="observacoes" id="observacoes" rows="3" class="form-control @error('observacoes') is-invalid @enderror">{{ old('observacoes', $solicitacao->observacoes) }}</textarea>
                            @error('observacoes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Atualizar Solicitação
                            </button>
                            <a href="{{ route('solicitacoes.show', $solicitacao) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Voltar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 