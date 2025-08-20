

<?php $__env->startSection('title', 'Gerenciar Backup'); ?>

<?php $__env->startSection('content'); ?>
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
                        <form action="<?php echo e(route('backup.create')); ?>" method="POST" style="display: inline;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-success" 
                                    onclick="return confirm('Tem certeza que deseja criar um novo backup?')">
                                <i class="fas fa-plus"></i> Criar Backup
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <?php if(session('error')): ?>
                        <div class="alert alert-danger">
                            <?php echo e(session('error')); ?>

                        </div>
                    <?php endif; ?>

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
                                    <?php if(count($backups) > 0): ?>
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
                                                    <?php $__currentLoopData = $backups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $backup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <tr>
                                                            <td>
                                                                <i class="fas fa-file-archive text-primary"></i>
                                                                <strong><?php echo e($backup['name']); ?></strong>
                                                            </td>
                                                            <td>
                                                                <?php if($backup['size'] < 1024): ?>
                                                                    <?php echo e($backup['size']); ?> B
                                                                <?php elseif($backup['size'] < 1048576): ?>
                                                                    <?php echo e(round($backup['size'] / 1024, 2)); ?> KB
                                                                <?php else: ?>
                                                                    <?php echo e(round($backup['size'] / 1048576, 2)); ?> MB
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <i class="fas fa-clock"></i>
                                                                <?php echo e(date('d/m/Y H:i:s', $backup['modified'])); ?>

                                                            </td>
                                                            <td>
                                                                <?php if($backup['type'] == 'sql'): ?>
                                                                    <span class="badge badge-info">Banco de Dados</span>
                                                                <?php elseif($backup['type'] == 'zip'): ?>
                                                                    <span class="badge badge-warning">Uploads</span>
                                                                <?php else: ?>
                                                                    <span class="badge badge-secondary"><?php echo e(strtoupper($backup['type'])); ?></span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <div class="btn-group" role="group">
                                                                    <a href="<?php echo e(route('backup.download', $backup['name'])); ?>" 
                                                                       class="btn btn-sm btn-success" title="Download">
                                                                        <i class="fas fa-download"></i>
                                                                    </a>
                                                                    <?php if($backup['type'] == 'sql'): ?>
                                                                        <button class="btn btn-sm btn-warning" title="Restaurar" 
                                                                                onclick="showRestoreModal('<?php echo e($backup['name']); ?>')">
                                                                            <i class="fas fa-undo"></i>
                                                                        </button>
                                                                    <?php endif; ?>
                                                                    <form action="<?php echo e(route('backup.delete', $backup['name'])); ?>" 
                                                                          method="POST" style="display: inline;">
                                                                        <?php echo csrf_field(); ?>
                                                                        <?php echo method_field('DELETE'); ?>
                                                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                                                onclick="return confirm('Tem certeza que deseja excluir este backup?')"
                                                                                title="Excluir">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i>
                                            Nenhum backup encontrado. Clique em "Criar Backup" para gerar o primeiro backup.
                                        </div>
                                    <?php endif; ?>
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
                                            <span class="info-box-number"><?php echo e(count($backups)); ?></span>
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
                                        <?php if(count($backups) > 0): ?>
                                            <p class="text-muted">
                                                <?php echo e(date('d/m/Y H:i:s', $backups[0]['modified'])); ?>

                                            </p>
                                        <?php else: ?>
                                            <p class="text-muted">Nenhum backup realizado</p>
                                        <?php endif; ?>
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
                                    <form action="<?php echo e(route('backup.restore')); ?>" method="POST" enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <div class="form-group">
                                            <label for="backup_file">Selecionar Arquivo de Backup</label>
                                            <input type="file" name="backup_file" id="backup_file" 
                                                   class="form-control <?php $__errorArgs = ['backup_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                   accept=".sql" required>
                                            <?php $__errorArgs = ['backup_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                <form action="<?php echo e(route('backup.restore')); ?>" method="POST" enctype="multipart/form-data" id="restoreForm">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="backup_file" id="restoreBackupFile">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-undo"></i> Confirmar Restauração
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function showRestoreModal(backupName) {
    document.getElementById('backupName').textContent = backupName;
    document.getElementById('restoreBackupFile').value = backupName;
    $('#restoreModal').modal('show');
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/backup/index.blade.php ENDPATH**/ ?>