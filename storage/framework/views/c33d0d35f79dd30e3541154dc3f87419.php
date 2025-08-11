

<?php $__env->startSection('title', 'Editar Apoiador - ALERT'); ?>
<?php $__env->startSection('page-title', 'Editar Apoiador'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user-edit me-2"></i>
                    Editar Apoiador: <?php echo e($apoiador->nome); ?>

                </h5>
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('apoiadores.update', $apoiador)); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome Completo *</label>
                                <input type="text" class="form-control <?php $__errorArgs = ['nome'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="nome" name="nome" value="<?php echo e(old('nome', $apoiador->nome)); ?>" required>
                                <?php $__errorArgs = ['nome'];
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
                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="email" name="email" value="<?php echo e(old('email', $apoiador->email)); ?>" required>
                                <?php $__errorArgs = ['email'];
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

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="telefone" class="form-label">Telefone *</label>
                                <input type="text" class="form-control <?php $__errorArgs = ['telefone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="telefone" name="telefone" value="<?php echo e(old('telefone', $apoiador->telefone)); ?>" required>
                                <?php $__errorArgs = ['telefone'];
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
                            <div class="mb-3">
                                <label for="data_nascimento" class="form-label">Data de Nascimento</label>
                                <input type="date" class="form-control <?php $__errorArgs = ['data_nascimento'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="data_nascimento" name="data_nascimento" 
                                       value="<?php echo e(old('data_nascimento', $apoiador->data_nascimento ? $apoiador->data_nascimento->format('Y-m-d') : '')); ?>">
                                <?php $__errorArgs = ['data_nascimento'];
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

                    <div class="mb-3">
                        <label for="endereco" class="form-label">Endereço</label>
                        <textarea class="form-control <?php $__errorArgs = ['endereco'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                  id="endereco" name="endereco" rows="2"><?php echo e(old('endereco', $apoiador->endereco)); ?></textarea>
                        <?php $__errorArgs = ['endereco'];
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

                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="bairro" class="form-label">Bairro</label>
                                <input type="text" class="form-control <?php $__errorArgs = ['bairro'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="bairro" name="bairro" value="<?php echo e(old('bairro', $apoiador->bairro)); ?>">
                                <?php $__errorArgs = ['bairro'];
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
                        
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="cidade" class="form-label">Cidade</label>
                                <input type="text" class="form-control <?php $__errorArgs = ['cidade'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="cidade" name="cidade" value="<?php echo e(old('cidade', $apoiador->cidade)); ?>">
                                <?php $__errorArgs = ['cidade'];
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
                        
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="estado" class="form-label">Estado</label>
                                <select class="form-select <?php $__errorArgs = ['estado'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="estado" name="estado">
                                    <option value="">Selecione...</option>
                                    <option value="AC" <?php echo e(old('estado', $apoiador->estado) == 'AC' ? 'selected' : ''); ?>>Acre</option>
                                    <option value="AL" <?php echo e(old('estado', $apoiador->estado) == 'AL' ? 'selected' : ''); ?>>Alagoas</option>
                                    <option value="AP" <?php echo e(old('estado', $apoiador->estado) == 'AP' ? 'selected' : ''); ?>>Amapá</option>
                                    <option value="AM" <?php echo e(old('estado', $apoiador->estado) == 'AM' ? 'selected' : ''); ?>>Amazonas</option>
                                    <option value="BA" <?php echo e(old('estado', $apoiador->estado) == 'BA' ? 'selected' : ''); ?>>Bahia</option>
                                    <option value="CE" <?php echo e(old('estado', $apoiador->estado) == 'CE' ? 'selected' : ''); ?>>Ceará</option>
                                    <option value="DF" <?php echo e(old('estado', $apoiador->estado) == 'DF' ? 'selected' : ''); ?>>Distrito Federal</option>
                                    <option value="ES" <?php echo e(old('estado', $apoiador->estado) == 'ES' ? 'selected' : ''); ?>>Espírito Santo</option>
                                    <option value="GO" <?php echo e(old('estado', $apoiador->estado) == 'GO' ? 'selected' : ''); ?>>Goiás</option>
                                    <option value="MA" <?php echo e(old('estado', $apoiador->estado) == 'MA' ? 'selected' : ''); ?>>Maranhão</option>
                                    <option value="MT" <?php echo e(old('estado', $apoiador->estado) == 'MT' ? 'selected' : ''); ?>>Mato Grosso</option>
                                    <option value="MS" <?php echo e(old('estado', $apoiador->estado) == 'MS' ? 'selected' : ''); ?>>Mato Grosso do Sul</option>
                                    <option value="MG" <?php echo e(old('estado', $apoiador->estado) == 'MG' ? 'selected' : ''); ?>>Minas Gerais</option>
                                    <option value="PA" <?php echo e(old('estado', $apoiador->estado) == 'PA' ? 'selected' : ''); ?>>Pará</option>
                                    <option value="PB" <?php echo e(old('estado', $apoiador->estado) == 'PB' ? 'selected' : ''); ?>>Paraíba</option>
                                    <option value="PR" <?php echo e(old('estado', $apoiador->estado) == 'PR' ? 'selected' : ''); ?>>Paraná</option>
                                    <option value="PE" <?php echo e(old('estado', $apoiador->estado) == 'PE' ? 'selected' : ''); ?>>Pernambuco</option>
                                    <option value="PI" <?php echo e(old('estado', $apoiador->estado) == 'PI' ? 'selected' : ''); ?>>Piauí</option>
                                    <option value="RJ" <?php echo e(old('estado', $apoiador->estado) == 'RJ' ? 'selected' : ''); ?>>Rio de Janeiro</option>
                                    <option value="RN" <?php echo e(old('estado', $apoiador->estado) == 'RN' ? 'selected' : ''); ?>>Rio Grande do Norte</option>
                                    <option value="RS" <?php echo e(old('estado', $apoiador->estado) == 'RS' ? 'selected' : ''); ?>>Rio Grande do Sul</option>
                                    <option value="RO" <?php echo e(old('estado', $apoiador->estado) == 'RO' ? 'selected' : ''); ?>>Rondônia</option>
                                    <option value="RR" <?php echo e(old('estado', $apoiador->estado) == 'RR' ? 'selected' : ''); ?>>Roraima</option>
                                    <option value="SC" <?php echo e(old('estado', $apoiador->estado) == 'SC' ? 'selected' : ''); ?>>Santa Catarina</option>
                                    <option value="SP" <?php echo e(old('estado', $apoiador->estado) == 'SP' ? 'selected' : ''); ?>>São Paulo</option>
                                    <option value="SE" <?php echo e(old('estado', $apoiador->estado) == 'SE' ? 'selected' : ''); ?>>Sergipe</option>
                                    <option value="TO" <?php echo e(old('estado', $apoiador->estado) == 'TO' ? 'selected' : ''); ?>>Tocantins</option>
                                </select>
                                <?php $__errorArgs = ['estado'];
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
                        
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="cep" class="form-label">CEP</label>
                                <input type="text" class="form-control <?php $__errorArgs = ['cep'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="cep" name="cep" value="<?php echo e(old('cep', $apoiador->cep)); ?>">
                                <?php $__errorArgs = ['cep'];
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

                    <div class="mb-3">
                        <label for="observacoes" class="form-label">Observações</label>
                        <textarea class="form-control <?php $__errorArgs = ['observacoes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                  id="observacoes" name="observacoes" rows="3"><?php echo e(old('observacoes', $apoiador->observacoes)); ?></textarea>
                        <?php $__errorArgs = ['observacoes'];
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

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="ativo" name="ativo" value="1" 
                                   <?php echo e(old('ativo', $apoiador->ativo) ? 'checked' : ''); ?>>
                            <label class="form-check-label" for="ativo">
                                Apoiador Ativo
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="documentos" class="form-label">Adicionar Documentos</label>
                        <input type="file" class="form-control <?php $__errorArgs = ['documentos.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               id="documentos" name="documentos[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <div class="form-text">Formatos aceitos: PDF, DOC, DOCX, JPG, JPEG, PNG (máx. 2MB cada)</div>
                        <?php $__errorArgs = ['documentos.*'];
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

                    <?php if($apoiador->documentos->count() > 0): ?>
                    <div class="mb-3">
                        <label class="form-label">Documentos Existentes</label>
                        <div class="row">
                            <?php $__currentLoopData = $apoiador->documentos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $documento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-4 mb-2">
                                <div class="card">
                                    <div class="card-body p-2">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-file-pdf text-danger me-2"></i>
                                            <div class="flex-grow-1">
                                                <small class="d-block"><?php echo e($documento->nome_original); ?></small>
                                                <small class="text-muted"><?php echo e($documento->tamanho_formatado); ?></small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo e(route('apoiadores.show', $apoiador)); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Voltar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Atualizar Apoiador
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\alert\resources\views/apoiadores/edit.blade.php ENDPATH**/ ?>