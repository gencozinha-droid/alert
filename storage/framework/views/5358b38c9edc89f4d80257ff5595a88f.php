

<?php $__env->startSection('title', 'Configurações do Sistema'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cog"></i>
                        Configurações do Sistema
                    </h3>
                </div>
                <div class="card-body">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('configuracoes.update')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Informações Gerais</h5>
                                
                                <div class="form-group">
                                    <label for="sistema_nome">Nome do Sistema *</label>
                                    <input type="text" name="sistema_nome" id="sistema_nome" 
                                           class="form-control <?php $__errorArgs = ['sistema_nome'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           value="<?php echo e(old('sistema_nome', $configuracoes['sistema_nome'])); ?>" required>
                                    <?php $__errorArgs = ['sistema_nome'];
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

                                <div class="form-group">
                                    <label for="sistema_descricao">Descrição do Sistema</label>
                                    <textarea name="sistema_descricao" id="sistema_descricao" rows="3" 
                                              class="form-control <?php $__errorArgs = ['sistema_descricao'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('sistema_descricao', $configuracoes['sistema_descricao'])); ?></textarea>
                                    <?php $__errorArgs = ['sistema_descricao'];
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

                                <div class="form-group">
                                    <label for="email_contato">Email de Contato *</label>
                                    <input type="email" name="email_contato" id="email_contato" 
                                           class="form-control <?php $__errorArgs = ['email_contato'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           value="<?php echo e(old('email_contato', $configuracoes['email_contato'])); ?>" required>
                                    <?php $__errorArgs = ['email_contato'];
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

                                <div class="form-group">
                                    <label for="telefone_contato">Telefone de Contato</label>
                                    <input type="text" name="telefone_contato" id="telefone_contato" 
                                           class="form-control <?php $__errorArgs = ['telefone_contato'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           value="<?php echo e(old('telefone_contato', $configuracoes['telefone_contato'])); ?>">
                                    <?php $__errorArgs = ['telefone_contato'];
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

                                <div class="form-group">
                                    <label for="endereco_contato">Endereço de Contato</label>
                                    <input type="text" name="endereco_contato" id="endereco_contato" 
                                           class="form-control <?php $__errorArgs = ['endereco_contato'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           value="<?php echo e(old('endereco_contato', $configuracoes['endereco_contato'])); ?>">
                                    <?php $__errorArgs = ['endereco_contato'];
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
                            </div>
                            
                            <div class="col-md-6">
                                <h5>Configurações Técnicas</h5>
                                
                                <div class="form-group">
                                    <label for="timezone">Fuso Horário *</label>
                                    <select name="timezone" id="timezone" class="form-control <?php $__errorArgs = ['timezone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                        <option value="America/Sao_Paulo" <?php echo e(old('timezone', $configuracoes['timezone']) == 'America/Sao_Paulo' ? 'selected' : ''); ?>>
                                            America/Sao_Paulo (Brasília)
                                        </option>
                                        <option value="America/Manaus" <?php echo e(old('timezone', $configuracoes['timezone']) == 'America/Manaus' ? 'selected' : ''); ?>>
                                            America/Manaus (Manaus)
                                        </option>
                                        <option value="America/Belem" <?php echo e(old('timezone', $configuracoes['timezone']) == 'America/Belem' ? 'selected' : ''); ?>>
                                            America/Belem (Belém)
                                        </option>
                                        <option value="America/Fortaleza" <?php echo e(old('timezone', $configuracoes['timezone']) == 'America/Fortaleza' ? 'selected' : ''); ?>>
                                            America/Fortaleza (Fortaleza)
                                        </option>
                                        <option value="America/Recife" <?php echo e(old('timezone', $configuracoes['timezone']) == 'America/Recife' ? 'selected' : ''); ?>>
                                            America/Recife (Recife)
                                        </option>
                                        <option value="America/Noronha" <?php echo e(old('timezone', $configuracoes['timezone']) == 'America/Noronha' ? 'selected' : ''); ?>>
                                            America/Noronha (Fernando de Noronha)
                                        </option>
                                    </select>
                                    <?php $__errorArgs = ['timezone'];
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

                                <div class="form-group">
                                    <label for="locale">Idioma *</label>
                                    <select name="locale" id="locale" class="form-control <?php $__errorArgs = ['locale'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                        <option value="pt_BR" <?php echo e(old('locale', $configuracoes['locale']) == 'pt_BR' ? 'selected' : ''); ?>>
                                            Português (Brasil)
                                        </option>
                                        <option value="en" <?php echo e(old('locale', $configuracoes['locale']) == 'en' ? 'selected' : ''); ?>>
                                            English
                                        </option>
                                        <option value="es" <?php echo e(old('locale', $configuracoes['locale']) == 'es' ? 'selected' : ''); ?>>
                                            Español
                                        </option>
                                    </select>
                                    <?php $__errorArgs = ['locale'];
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

                                <div class="form-group">
                                    <label for="limite_upload">Limite de Upload (MB) *</label>
                                    <input type="number" name="limite_upload" id="limite_upload" 
                                           class="form-control <?php $__errorArgs = ['limite_upload'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           value="<?php echo e(old('limite_upload', $configuracoes['limite_upload'])); ?>" 
                                           min="1" max="10000" required>
                                    <?php $__errorArgs = ['limite_upload'];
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
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5>Configurações Avançadas</h5>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="debug_mode" id="debug_mode" 
                                                       class="custom-control-input" value="1" 
                                                       <?php echo e(old('debug_mode', $configuracoes['debug_mode']) ? 'checked' : ''); ?>>
                                                <label class="custom-control-label" for="debug_mode">
                                                    Modo Debug
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="manutencao" id="manutencao" 
                                                       class="custom-control-input" value="1" 
                                                       <?php echo e(old('manutencao', $configuracoes['manutencao']) ? 'checked' : ''); ?>>
                                                <label class="custom-control-label" for="manutencao">
                                                    Modo Manutenção
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="backup_automatico" id="backup_automatico" 
                                                       class="custom-control-input" value="1" 
                                                       <?php echo e(old('backup_automatico', $configuracoes['backup_automatico']) ? 'checked' : ''); ?>>
                                                <label class="custom-control-label" for="backup_automatico">
                                                    Backup Automático
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="notificacoes_email" id="notificacoes_email" 
                                                       class="custom-control-input" value="1" 
                                                       <?php echo e(old('notificacoes_email', $configuracoes['notificacoes_email']) ? 'checked' : ''); ?>>
                                                <label class="custom-control-label" for="notificacoes_email">
                                                    Notificações por Email
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="notificacoes_push" id="notificacoes_push" 
                                                       class="custom-control-input" value="1" 
                                                       <?php echo e(old('notificacoes_push', $configuracoes['notificacoes_push']) ? 'checked' : ''); ?>>
                                                <label class="custom-control-label" for="notificacoes_push">
                                                    Notificações Push
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Salvar Configurações
                                    </button>
                                    <a href="<?php echo e(route('configuracoes.cache')); ?>" class="btn btn-warning">
                                        <i class="fas fa-broom"></i> Gerenciar Cache
                                    </a>
                                    <a href="<?php echo e(route('configuracoes.logs')); ?>" class="btn btn-info">
                                        <i class="fas fa-file-alt"></i> Ver Logs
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
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/configuracoes/index.blade.php ENDPATH**/ ?>