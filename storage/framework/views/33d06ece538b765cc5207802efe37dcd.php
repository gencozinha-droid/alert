

<?php $__env->startSection('title', 'Comunicação - ALERT'); ?>
<?php $__env->startSection('page-title', 'Comunicação'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-envelope me-2"></i>
                    Sistema de Comunicação Personalizada
                </h5>
            </div>
            <div class="card-body">
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-user me-2"></i>
                                    Selecionar Apoiador
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="apoiador_id" class="form-label">Apoiador *</label>
                                    <select class="form-select" id="apoiador_id" name="apoiador_id">
                                        <option value="">Selecione um apoiador...</option>
                                        <?php $__currentLoopData = $apoiadores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apoiador): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($apoiador->id); ?>" 
                                                    data-nome="<?php echo e($apoiador->nome); ?>"
                                                    data-cidade="<?php echo e($apoiador->cidade); ?>">
                                                <?php echo e($apoiador->nome); ?> - <?php echo e($apoiador->cidade ?: 'Cidade não informada'); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="tipo_mensagem" class="form-label">Tipo de Mensagem *</label>
                                    <select class="form-select" id="tipo_mensagem" name="tipo_mensagem">
                                        <option value="">Selecione o tipo...</option>
                                        <option value="feriado">🎉 Mensagem de Feriado</option>
                                        <option value="clima">🌤️ Mensagem do Clima</option>
                                        <option value="curiosidade">💡 Curiosidade Local</option>
                                        <option value="personalizada">✍️ Mensagem Personalizada</option>
                                    </select>
                                </div>

                                <div class="mb-3" id="contexto_container" style="display: none;">
                                    <label for="contexto" class="form-label">Contexto da Mensagem</label>
                                    <textarea class="form-control" id="contexto" name="contexto" rows="3" 
                                              placeholder="Descreva o contexto para personalizar a mensagem..."></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="tom_voz" class="form-label">Tom de Voz</label>
                                    <select class="form-select" id="tom_voz" name="tom_voz">
                                        <option value="">Selecione o tom...</option>
                                        <option value="formal">🎩 Formal - Linguagem respeitosa e profissional</option>
                                        <option value="informal">😊 Informal - Linguagem descontraída e próxima</option>
                                        <option value="amigavel">🤗 Amigável - Tom caloroso e acolhedor</option>
                                        <option value="profissional">💼 Profissional - Tom corporativo e objetivo</option>
                                        <option value="empatico">❤️ Empático - Tom compreensivo e solidário</option>
                                        <option value="entusiasmado">🚀 Entusiasmado - Tom animado e motivador</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="objetivo" class="form-label">Objetivo da Mensagem</label>
                                    <select class="form-select" id="objetivo" name="objetivo">
                                        <option value="">Selecione o objetivo...</option>
                                        <option value="informar">📢 Informar - Compartilhar informações relevantes</option>
                                        <option value="engajar">🤝 Engajar - Estimular participação e interação</option>
                                        <option value="agradecer">🙏 Agradecer - Expressar gratidão e reconhecimento</option>
                                        <option value="convocar">📅 Convocar - Chamar para ação ou evento</option>
                                        <option value="parabenizar">🎉 Parabenizar - Celebrar conquistas e datas especiais</option>
                                        <option value="consolar">🤗 Consolar - Oferecer apoio em momentos difíceis</option>
                                    </select>
                                </div>

                                <button type="button" class="btn btn-primary w-100" id="gerar_mensagem">
                                    <i class="fas fa-magic me-2"></i>Gerar Mensagem
                                </button>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    Enviar Mensagem
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Canal de Envio</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="canal" id="whatsapp" value="whatsapp" checked>
                                        <label class="form-check-label" for="whatsapp">
                                            <i class="fab fa-whatsapp text-success me-2"></i>WhatsApp
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="canal" id="email" value="email">
                                        <label class="form-check-label" for="email">
                                            <i class="fas fa-envelope text-primary me-2"></i>Email
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="canal" id="sms" value="sms">
                                        <label class="form-check-label" for="sms">
                                            <i class="fas fa-sms text-info me-2"></i>SMS
                                        </label>
                                    </div>
                                </div>

                                <button type="button" class="btn btn-success w-100" id="enviar_mensagem" disabled>
                                    <i class="fas fa-paper-plane me-2"></i>Enviar Mensagem
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">
                                    <i class="fas fa-comment me-2"></i>
                                    Mensagem Gerada
                                </h6>
                                <div>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="copiar_mensagem" disabled>
                                        <i class="fas fa-copy me-1"></i>Copiar
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="editar_mensagem" disabled>
                                        <i class="fas fa-edit me-1"></i>Editar
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="mensagem_container" class="text-center py-5">
                                    <i class="fas fa-comment-dots fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Nenhuma mensagem gerada</h5>
                                    <p class="text-muted">Selecione um apoiador e tipo de mensagem para começar</p>
                                </div>

                                <div id="mensagem_editavel" style="display: none;">
                                    <textarea class="form-control" id="mensagem_texto" rows="8" 
                                              placeholder="A mensagem aparecerá aqui..."></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-history me-2"></i>
                                    Histórico de Mensagens
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Data</th>
                                                <th>Apoiador</th>
                                                <th>Tipo</th>
                                                <th>Canal</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">
                                                    Nenhuma mensagem enviada ainda
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Edição -->
<div class="modal fade" id="editarModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Mensagem</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <textarea class="form-control" id="mensagem_modal" rows="10"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="salvar_edicao">Salvar</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const apoiadorSelect = document.getElementById('apoiador_id');
    const tipoSelect = document.getElementById('tipo_mensagem');
    const contextoContainer = document.getElementById('contexto_container');
    const contextoInput = document.getElementById('contexto');
    const tomVozSelect = document.getElementById('tom_voz');
    const objetivoSelect = document.getElementById('objetivo');
    const gerarBtn = document.getElementById('gerar_mensagem');
    const enviarBtn = document.getElementById('enviar_mensagem');
    const copiarBtn = document.getElementById('copiar_mensagem');
    const editarBtn = document.getElementById('editar_mensagem');
    const mensagemContainer = document.getElementById('mensagem_container');
    const mensagemEditavel = document.getElementById('mensagem_editavel');
    const mensagemTexto = document.getElementById('mensagem_texto');

    // Mostrar/ocultar campo de contexto
    tipoSelect.addEventListener('change', function() {
        if (this.value === 'personalizada') {
            contextoContainer.style.display = 'block';
        } else {
            contextoContainer.style.display = 'none';
            contextoInput.value = '';
        }
    });

    // Gerar mensagem
    gerarBtn.addEventListener('click', function() {
        const apoiadorId = apoiadorSelect.value;
        const tipo = tipoSelect.value;
        const contexto = contextoInput.value;
        const tomVoz = tomVozSelect.value;
        const objetivo = objetivoSelect.value;

        if (!apoiadorId || !tipo) {
            alert('Por favor, selecione um apoiador e tipo de mensagem.');
            return;
        }

        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Gerando...';

        fetch('<?php echo e(route("comunicacao.gerar-mensagem")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                apoiador_id: apoiadorId,
                tipo_mensagem: tipo,
                contexto: contexto,
                tom_voz: tomVoz,
                objetivo: objetivo
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarMensagem(data.mensagem);
                enviarBtn.disabled = false;
                copiarBtn.disabled = false;
                editarBtn.disabled = false;
            } else {
                alert('Erro ao gerar mensagem: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao gerar mensagem. Tente novamente.');
        })
        .finally(() => {
            this.disabled = false;
            this.innerHTML = '<i class="fas fa-magic me-2"></i>Gerar Mensagem';
        });
    });

    // Enviar mensagem
    enviarBtn.addEventListener('click', function() {
        const apoiadorId = apoiadorSelect.value;
        const mensagem = mensagemTexto.value;
        const canal = document.querySelector('input[name="canal"]:checked').value;

        if (!mensagem.trim()) {
            alert('Nenhuma mensagem para enviar.');
            return;
        }

        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enviando...';

        fetch('<?php echo e(route("comunicacao.enviar-mensagem")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                apoiador_id: apoiadorId,
                mensagem: mensagem,
                canal: canal
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Mensagem enviada com sucesso!');
                // Aqui você pode adicionar a mensagem ao histórico
            } else {
                alert('Erro ao enviar mensagem: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao enviar mensagem. Tente novamente.');
        })
        .finally(() => {
            this.disabled = false;
            this.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Enviar Mensagem';
        });
    });

    // Copiar mensagem
    copiarBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(mensagemTexto.value).then(() => {
            alert('Mensagem copiada para a área de transferência!');
        });
    });

    // Editar mensagem
    editarBtn.addEventListener('click', function() {
        const modal = new bootstrap.Modal(document.getElementById('editarModal'));
        document.getElementById('mensagem_modal').value = mensagemTexto.value;
        modal.show();
    });

    // Salvar edição
    document.getElementById('salvar_edicao').addEventListener('click', function() {
        const novaMensagem = document.getElementById('mensagem_modal').value;
        mensagemTexto.value = novaMensagem;
        bootstrap.Modal.getInstance(document.getElementById('editarModal')).hide();
    });

    function mostrarMensagem(mensagem) {
        mensagemContainer.style.display = 'none';
        mensagemEditavel.style.display = 'block';
        mensagemTexto.value = mensagem;
    }
});
</script>
<?php $__env->stopPush(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/comunicacao/index.blade.php ENDPATH**/ ?>