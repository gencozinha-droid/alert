

<?php $__env->startSection('title', 'Nova Ação'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus"></i>
                        Nova Ação
                    </h3>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('grupo-acoes.store')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        
                        <!-- Informações Básicas -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nome">Nome *</label>
                                    <input type="text" name="nome" id="nome" class="form-control <?php $__errorArgs = ['nome'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           value="<?php echo e(old('nome')); ?>" required>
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
                                <div class="form-group">
                                    <label for="telefone">Telefone</label>
                                    <input type="tel" name="telefone" id="telefone" class="form-control <?php $__errorArgs = ['telefone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           value="<?php echo e(old('telefone')); ?>">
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
                        </div>

                        <!-- Categoria e Subcategoria -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="categoria">Categoria *</label>
                                    <select name="categoria" id="categoria" class="form-control <?php $__errorArgs = ['categoria'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                        <option value="">Selecione a categoria</option>
                                        <option value="saude" <?php echo e(old('categoria') == 'saude' ? 'selected' : ''); ?>>Saúde</option>
                                        <option value="educacao" <?php echo e(old('categoria') == 'educacao' ? 'selected' : ''); ?>>Educação</option>
                                        <option value="somar" <?php echo e(old('categoria') == 'somar' ? 'selected' : ''); ?>>SOMAR</option>
                                        <option value="sanemar" <?php echo e(old('categoria') == 'sanemar' ? 'selected' : ''); ?>>SANEMAR</option>
                                        <option value="bem_estar_animal" <?php echo e(old('categoria') == 'bem_estar_animal' ? 'selected' : ''); ?>>Bem-Estar Animal</option>
                                        <option value="assistencia_social" <?php echo e(old('categoria') == 'assistencia_social' ? 'selected' : ''); ?>>Assistência Social</option>
                                        <option value="emprego" <?php echo e(old('categoria') == 'emprego' ? 'selected' : ''); ?>>Emprego</option>
                                    </select>
                                    <?php $__errorArgs = ['categoria'];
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
                                <div class="form-group">
                                    <label for="subcategoria">Subcategoria</label>
                                    <select name="subcategoria" id="subcategoria" class="form-control <?php $__errorArgs = ['subcategoria'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                        <option value="">Selecione a subcategoria</option>
                                        <!-- Opções serão carregadas via JavaScript -->
                                    </select>
                                    <?php $__errorArgs = ['subcategoria'];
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

                        <!-- Descrição -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="descricao">Descrição *</label>
                                    <textarea name="descricao" id="descricao" rows="3" class="form-control <?php $__errorArgs = ['descricao'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required><?php echo e(old('descricao')); ?></textarea>
                                    <?php $__errorArgs = ['descricao'];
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

                        <!-- Campos Específicos por Categoria -->
                        
                        <!-- SAÚDE -->
                        <div id="campos-saude" class="campos-especificos" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tipo_solicitacao">Tipo de Solicitação</label>
                                        <select name="tipo_solicitacao" id="tipo_solicitacao" class="form-control">
                                            <option value="">Selecione o tipo</option>
                                            <option value="consulta" <?php echo e(old('tipo_solicitacao') == 'consulta' ? 'selected' : ''); ?>>Consulta</option>
                                            <option value="exame" <?php echo e(old('tipo_solicitacao') == 'exame' ? 'selected' : ''); ?>>Exame</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nome_exame">Nome do Exame</label>
                                        <input type="text" name="nome_exame" id="nome_exame" class="form-control" value="<?php echo e(old('nome_exame')); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="data_solicitacao">Data da Solicitação</label>
                                        <input type="date" name="data_solicitacao" id="data_solicitacao" class="form-control" value="<?php echo e(old('data_solicitacao')); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="data_encaminhamento">Data de Encaminhamento</label>
                                        <input type="date" name="data_encaminhamento" id="data_encaminhamento" class="form-control" value="<?php echo e(old('data_encaminhamento')); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="data_finalizacao">Data de Finalização</label>
                                        <input type="date" name="data_finalizacao" id="data_finalizacao" class="form-control" value="<?php echo e(old('data_finalizacao')); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BEM-ESTAR ANIMAL -->
                        <div id="campos-bem-estar-animal" class="campos-especificos" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tipo_bem_estar">Tipo da Solicitação</label>
                                        <select name="tipo_bem_estar" id="tipo_bem_estar" class="form-control">
                                            <option value="">Selecione o tipo</option>
                                            <option value="racao" <?php echo e(old('tipo_bem_estar') == 'racao' ? 'selected' : ''); ?>>Ração</option>
                                            <option value="adocao" <?php echo e(old('tipo_bem_estar') == 'adocao' ? 'selected' : ''); ?>>Adoção</option>
                                            <option value="castracao" <?php echo e(old('tipo_bem_estar') == 'castracao' ? 'selected' : ''); ?>>Castração</option>
                                            <option value="denuncia" <?php echo e(old('tipo_bem_estar') == 'denuncia' ? 'selected' : ''); ?>>Denúncias de Maus-Tratos</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="arquivos">Upload de Arquivos</label>
                                        <input type="file" name="arquivos[]" id="arquivos" class="form-control" multiple accept="image/*">
                                        <small class="form-text text-muted">Imagens de animais feridos ou abandonados</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ASSISTÊNCIA SOCIAL -->
                        <div id="campos-assistencia-social" class="campos-especificos" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tipo_assistencia">Tipo da Solicitação</label>
                                        <select name="tipo_assistencia" id="tipo_assistencia" class="form-control">
                                            <option value="">Selecione o tipo</option>
                                            <option value="cesta_basica" <?php echo e(old('tipo_assistencia') == 'cesta_basica' ? 'selected' : ''); ?>>Pedido de Cesta Básica</option>
                                            <option value="aluguel_social" <?php echo e(old('tipo_assistencia') == 'aluguel_social' ? 'selected' : ''); ?>>Aluguel Social</option>
                                            <option value="mumbuca" <?php echo e(old('tipo_assistencia') == 'mumbuca' ? 'selected' : ''); ?>>Inclusão no Mumbuca</option>
                                            <option value="abrigo" <?php echo e(old('tipo_assistencia') == 'abrigo' ? 'selected' : ''); ?>>Pedido de Abrigo</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="endereco">Endereço</label>
                                        <input type="text" name="endereco" id="endereco" class="form-control" value="<?php echo e(old('endereco')); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="situacao_atual">Situação Atual</label>
                                        <textarea name="situacao_atual" id="situacao_atual" rows="3" class="form-control"><?php echo e(old('situacao_atual')); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- EMPREGO -->
                        <div id="campos-emprego" class="campos-especificos" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tipo_emprego">Tipo</label>
                                        <select name="tipo_emprego" id="tipo_emprego" class="form-control">
                                            <option value="">Selecione o tipo</option>
                                            <option value="pedido_emprego" <?php echo e(old('tipo_emprego') == 'pedido_emprego' ? 'selected' : ''); ?>>Pedidos de Emprego</option>
                                            <option value="ja_empregado" <?php echo e(old('tipo_emprego') == 'ja_empregado' ? 'selected' : ''); ?>>Já Empregados</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="funcao_desejada">Função Desejada</label>
                                        <input type="text" name="funcao_desejada" id="funcao_desejada" class="form-control" value="<?php echo e(old('funcao_desejada')); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="empresa_contratante">Empresa Contratante</label>
                                        <input type="text" name="empresa_contratante" id="empresa_contratante" class="form-control" value="<?php echo e(old('empresa_contratante')); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="local_trabalho">Local de Trabalho</label>
                                        <input type="text" name="local_trabalho" id="local_trabalho" class="form-control" value="<?php echo e(old('local_trabalho')); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="funcao">Função</label>
                                        <input type="text" name="funcao" id="funcao" class="form-control" value="<?php echo e(old('funcao')); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="setor">Setor</label>
                                        <input type="text" name="setor" id="setor" class="form-control" value="<?php echo e(old('setor')); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="data_admissao">Data de Admissão</label>
                                        <input type="date" name="data_admissao" id="data_admissao" class="form-control" value="<?php echo e(old('data_admissao')); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="salario">Salário</label>
                                        <input type="number" name="salario" id="salario" class="form-control" step="0.01" value="<?php echo e(old('salario')); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="regime_contratacao">Regime de Contratação</label>
                                        <input type="text" name="regime_contratacao" id="regime_contratacao" class="form-control" value="<?php echo e(old('regime_contratacao')); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="facebook">Facebook</label>
                                        <input type="text" name="facebook" id="facebook" class="form-control" value="<?php echo e(old('facebook')); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="instagram">Instagram</label>
                                        <input type="text" name="instagram" id="instagram" class="form-control" value="<?php echo e(old('instagram')); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="indicado_por">Indicado por</label>
                                        <input type="text" name="indicado_por" id="indicado_por" class="form-control" value="<?php echo e(old('indicado_por')); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="curriculo">Upload de Currículo</label>
                                        <input type="file" name="arquivos[]" id="curriculo" class="form-control" accept=".pdf,.doc,.docx">
                                        <small class="form-text text-muted">PDF ou DOC</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status e Observações -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status *</label>
                                    <select name="status" id="status" class="form-control <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                        <option value="pendente" <?php echo e(old('status') == 'pendente' ? 'selected' : ''); ?>>Pendente</option>
                                        <option value="em_andamento" <?php echo e(old('status') == 'em_andamento' ? 'selected' : ''); ?>>Em Andamento</option>
                                        <option value="concluido" <?php echo e(old('status') == 'concluido' ? 'selected' : ''); ?>>Concluído</option>
                                        <option value="cancelado" <?php echo e(old('status') == 'cancelado' ? 'selected' : ''); ?>>Cancelado</option>
                                    </select>
                                    <?php $__errorArgs = ['status'];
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
                                <div class="form-group">
                                    <label for="observacoes">Observações</label>
                                    <textarea name="observacoes" id="observacoes" rows="3" class="form-control <?php $__errorArgs = ['observacoes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('observacoes')); ?></textarea>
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
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Criar Ação
                            </button>
                            <a href="<?php echo e(route('grupo-acoes.index')); ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Voltar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoriaSelect = document.getElementById('categoria');
    const subcategoriaSelect = document.getElementById('subcategoria');
    const camposEspecificos = document.querySelectorAll('.campos-especificos');

    // Mapeamento de subcategorias por categoria
    const subcategorias = {
        'saude': {
            'brenda': 'Brenda',
            'roberta': 'Roberta',
            'erika': 'Érika',
            'rosangela': 'Rosângela'
        },
        'emprego': {
            'pmm': 'PMM',
            'id': 'ID'
        }
    };

    // Função para mostrar/ocultar campos específicos
    function toggleCamposEspecificos(categoria) {
        camposEspecificos.forEach(campo => {
            campo.style.display = 'none';
        });

        if (categoria) {
            const campoEspecifico = document.getElementById(`campos-${categoria.replace('_', '-')}`);
            if (campoEspecifico) {
                campoEspecifico.style.display = 'block';
            }
        }
    }

    // Função para atualizar subcategorias
    function atualizarSubcategorias(categoria) {
        subcategoriaSelect.innerHTML = '<option value="">Selecione a subcategoria</option>';
        
        if (subcategorias[categoria]) {
            Object.entries(subcategorias[categoria]).forEach(([value, label]) => {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = label;
                subcategoriaSelect.appendChild(option);
            });
        }
    }

    // Event listener para mudança de categoria
    categoriaSelect.addEventListener('change', function() {
        const categoria = this.value;
        toggleCamposEspecificos(categoria);
        atualizarSubcategorias(categoria);
    });

    // Inicializar com valor atual se existir
    if (categoriaSelect.value) {
        toggleCamposEspecificos(categoriaSelect.value);
        atualizarSubcategorias(categoriaSelect.value);
    }
});
</script>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\alert\resources\views/grupo-acoes/create.blade.php ENDPATH**/ ?>