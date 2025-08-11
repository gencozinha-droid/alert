@extends('layouts.app')

@section('title', 'Gerenciar Backup')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-database"></i>
                            Gerenciar Backup
                        </h3>
                        <form action="{{ route('backup.create') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-success" 
                                    onclick="return confirm('Tem certeza que deseja criar um novo backup?')">
                                <i class="fas fa-plus"></i> Criar Backup
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-list"></i>
                                        Backups Disponíveis
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if(count($backups) > 0)
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Nome do Arquivo</th>
                                                        <th>Tamanho</th>
                                                        <th>Data de Criação</th>
                                                        <th>Tipo</th>
                                                        <th>Ações</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($backups as $backup)
                                                        <tr>
                                                            <td>
                                                                <i class="fas fa-file-archive text-primary"></i>
                                                                <strong>{{ $backup['name'] }}</strong>
                                                            </td>
                                                            <td>
                                                                @if($backup['size'] < 1024)
                                                                    {{ $backup['size'] }} B
                                                                @elseif($backup['size'] < 1048576)
                                                                    {{ round($backup['size'] / 1024, 2) }} KB
                                                                @else
                                                                    {{ round($backup['size'] / 1048576, 2) }} MB
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <i class="fas fa-clock"></i>
                                                                {{ date('d/m/Y H:i:s', $backup['modified']) }}
                                                            </td>
                                                            <td>
                                                                @if($backup['type'] == 'sql')
                                                                    <span class="badge badge-info">Banco de Dados</span>
                                                                @elseif($backup['type'] == 'zip')
                                                                    <span class="badge badge-warning">Uploads</span>
                                                                @else
                                                                    <span class="badge badge-secondary">{{ strtoupper($backup['type']) }}</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <div class="btn-group" role="group">
                                                                    <a href="{{ route('backup.download', $backup['name']) }}" 
                                                                       class="btn btn-sm btn-success" title="Download">
                                                                        <i class="fas fa-download"></i>
                                                                    </a>
                                                                    @if($backup['type'] == 'sql')
                                                                        <button class="btn btn-sm btn-warning" title="Restaurar" 
                                                                                onclick="showRestoreModal('{{ $backup['name'] }}')">
                                                                            <i class="fas fa-undo"></i>
                                                                        </button>
                                                                    @endif
                                                                    <form action="{{ route('backup.delete', $backup['name']) }}" 
                                                                          method="POST" style="display: inline;">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                                                onclick="return confirm('Tem certeza que deseja excluir este backup?')"
                                                                                title="Excluir">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                    </form>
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
                                            Nenhum backup encontrado. Clique em "Criar Backup" para gerar o primeiro backup.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-info-circle"></i>
                                        Informações
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-info">
                                            <i class="fas fa-database"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total de Backups</span>
                                            <span class="info-box-number">{{ count($backups) }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <h6>Tipos de Backup:</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-circle text-info"></i> <strong>Banco de Dados:</strong> Arquivos .sql</li>
                                            <li><i class="fas fa-circle text-warning"></i> <strong>Uploads:</strong> Arquivos .zip</li>
                                        </ul>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <h6>Último Backup:</h6>
                                        @if(count($backups) > 0)
                                            <p class="text-muted">
                                                {{ date('d/m/Y H:i:s', $backups[0]['modified']) }}
                                            </p>
                                        @else
                                            <p class="text-muted">Nenhum backup realizado</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-upload"></i>
                                        Restaurar Backup
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('backup.restore') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label for="backup_file">Selecionar Arquivo de Backup</label>
                                            <input type="file" name="backup_file" id="backup_file" 
                                                   class="form-control @error('backup_file') is-invalid @enderror" 
                                                   accept=".sql" required>
                                            @error('backup_file')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="alert alert-warning">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            <strong>Atenção:</strong> Restaurar um backup irá substituir todos os dados atuais.
                                        </div>
                                        
                                        <button type="submit" class="btn btn-warning btn-block" 
                                                onclick="return confirm('Tem certeza que deseja restaurar este backup? Todos os dados atuais serão perdidos!')">
                                            <i class="fas fa-undo"></i> Restaurar Backup
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle"></i> Dicas sobre Backup</h5>
                                <ul>
                                    <li><strong>Frequência:</strong> Recomenda-se fazer backup diário em produção</li>
                                    <li><strong>Armazenamento:</strong> Mantenha backups em local seguro e separado</li>
                                    <li><strong>Teste:</strong> Teste regularmente a restauração dos backups</li>
                                    <li><strong>Retenção:</strong> Mantenha backups por pelo menos 30 dias</li>
                                </ul>
                                <p class="mb-0">
                                    <strong>Nota:</strong> O backup inclui o banco de dados SQLite e os arquivos de upload.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmação de Restauração -->
<div class="modal fade" id="restoreModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-warning"></i>
                    Confirmar Restauração
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja restaurar o backup <strong id="backupName"></strong>?</p>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Atenção:</strong> Esta ação irá substituir todos os dados atuais do sistema!
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <form action="{{ route('backup.restore') }}" method="POST" enctype="multipart/form-data" id="restoreForm">
                    @csrf
                    <input type="hidden" name="backup_file" id="restoreBackupFile">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-undo"></i> Confirmar Restauração
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showRestoreModal(backupName) {
    document.getElementById('backupName').textContent = backupName;
    document.getElementById('restoreBackupFile').value = backupName;
    $('#restoreModal').modal('show');
}
</script>
@endpush
@endsection 