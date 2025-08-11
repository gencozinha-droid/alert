@extends('layouts.app')

@section('title', 'Logs do Sistema')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-alt"></i>
                        Logs do Sistema
                    </h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-list"></i>
                                        Arquivos de Log
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if(count($logs) > 0)
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Nome do Arquivo</th>
                                                        <th>Tamanho</th>
                                                        <th>Última Modificação</th>
                                                        <th>Ações</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($logs as $log)
                                                        <tr>
                                                            <td>
                                                                <i class="fas fa-file-alt text-primary"></i>
                                                                <strong>{{ $log['name'] }}</strong>
                                                            </td>
                                                            <td>
                                                                @if($log['size'] < 1024)
                                                                    {{ $log['size'] }} B
                                                                @elseif($log['size'] < 1048576)
                                                                    {{ round($log['size'] / 1024, 2) }} KB
                                                                @else
                                                                    {{ round($log['size'] / 1048576, 2) }} MB
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <i class="fas fa-clock"></i>
                                                                {{ date('d/m/Y H:i:s', $log['modified']) }}
                                                            </td>
                                                            <td>
                                                                <div class="btn-group" role="group">
                                                                    <a href="{{ route('configuracoes.download-log', $log['name']) }}" 
                                                                       class="btn btn-sm btn-success" title="Download">
                                                                        <i class="fas fa-download"></i>
                                                                    </a>
                                                                    <button class="btn btn-sm btn-info" title="Visualizar" disabled>
                                                                        <i class="fas fa-eye"></i>
                                                                    </button>
                                                                    <button class="btn btn-sm btn-danger" title="Excluir" disabled>
                                                                        <i class="fas fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i>
                                            Nenhum arquivo de log encontrado.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-info-circle"></i>
                                        Informações sobre Logs
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-info">
                                            <i class="fas fa-file-alt"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total de Logs</span>
                                            <span class="info-box-number">{{ count($logs) }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <h6>Tipos de Log:</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-circle text-danger"></i> <strong>Laravel.log:</strong> Logs gerais da aplicação</li>
                                            <li><i class="fas fa-circle text-warning"></i> <strong>Error.log:</strong> Logs de erros</li>
                                            <li><i class="fas fa-circle text-info"></i> <strong>Access.log:</strong> Logs de acesso</li>
                                            <li><i class="fas fa-circle text-success"></i> <strong>Security.log:</strong> Logs de segurança</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-tools"></i>
                                        Ferramentas
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="log_level">Nível de Log</label>
                                                <select id="log_level" class="form-control" disabled>
                                                    <option value="debug">Debug</option>
                                                    <option value="info" selected>Info</option>
                                                    <option value="warning">Warning</option>
                                                    <option value="error">Error</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="log_retention">Retenção (dias)</label>
                                                <input type="number" id="log_retention" class="form-control" value="30" min="1" max="365" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <button class="btn btn-warning btn-block" disabled>
                                                <i class="fas fa-broom"></i> Limpar Logs Antigos
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <h5><i class="fas fa-exclamation-triangle"></i> Importante</h5>
                                <ul>
                                    <li>Os logs podem conter informações sensíveis. Mantenha-os seguros.</li>
                                    <li>É recomendado fazer backup dos logs antes de limpar.</li>
                                    <li>Em produção, configure a rotação automática de logs.</li>
                                    <li>Monitore regularmente o tamanho dos arquivos de log.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <a href="{{ route('configuracoes.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Voltar às Configurações
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 