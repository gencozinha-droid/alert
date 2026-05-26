import Alpine from 'alpinejs';
import { showNotification } from '../modules/notify';

export function registerComunicacao() {
    document.addEventListener('alpine:init', () => {
        Alpine.data('comunicacaoWidget', (config = {}) => ({
            mensagemTexto: '',
            mensagemModal: '',
            hasMensagem: false,
            showContexto: false,
            gerando: false,
            enviando: false,

            get csrfToken() {
                return document.querySelector('meta[name=csrf-token]')?.content ?? '';
            },

            async gerarMensagem() {
                const apoiadorId = document.getElementById('apoiador_id')?.value;
                const tipo = document.getElementById('tipo_mensagem')?.value;
                const contexto = document.getElementById('contexto')?.value;
                const tomVoz = document.getElementById('tom_voz')?.value;
                const objetivo = document.getElementById('objetivo')?.value;

                if (!apoiadorId || !tipo) {
                    showNotification('Selecione um apoiador e tipo de mensagem.', 'warning');
                    return;
                }

                this.gerando = true;
                try {
                    const res = await fetch(config.gerarUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                        },
                        body: JSON.stringify({ apoiador_id: apoiadorId, tipo_mensagem: tipo, contexto, tom_voz: tomVoz, objetivo }),
                    });
                    const data = await res.json();
                    if (data.success) {
                        this.mensagemTexto = data.mensagem;
                        this.hasMensagem = true;
                    } else {
                        showNotification(data.message || 'Erro ao gerar mensagem', 'error');
                    }
                } catch {
                    showNotification('Erro ao gerar mensagem. Tente novamente.', 'error');
                } finally {
                    this.gerando = false;
                }
            },

            async enviarMensagem() {
                const apoiadorId = document.getElementById('apoiador_id')?.value;
                const canal = document.querySelector('input[name=canal]:checked')?.value;

                if (!this.mensagemTexto.trim()) {
                    showNotification('Nenhuma mensagem para enviar.', 'warning');
                    return;
                }

                this.enviando = true;
                try {
                    const res = await fetch(config.enviarUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                        },
                        body: JSON.stringify({ apoiador_id: apoiadorId, mensagem: this.mensagemTexto, canal }),
                    });
                    const data = await res.json();
                    if (data.success) {
                        showNotification('Mensagem enviada com sucesso!', 'success');
                    } else {
                        showNotification(data.message || 'Erro ao enviar mensagem', 'error');
                    }
                } catch {
                    showNotification('Erro ao enviar mensagem. Tente novamente.', 'error');
                } finally {
                    this.enviando = false;
                }
            },

            copiarMensagem() {
                navigator.clipboard.writeText(this.mensagemTexto).then(() => {
                    showNotification('Mensagem copiada para a área de transferência!', 'success');
                });
            },

            abrirEdicao() {
                this.mensagemModal = this.mensagemTexto;
                this.$dispatch('open-modal', 'editar-mensagem');
            },

            salvarEdicao() {
                this.mensagemTexto = this.mensagemModal;
                this.$dispatch('close-modal', 'editar-mensagem');
            },
        }));
    });
}
