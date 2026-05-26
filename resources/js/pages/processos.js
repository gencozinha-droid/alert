import Alpine from 'alpinejs';
import { showNotification } from '../modules/notify';

export function registerProcessos() {
    document.addEventListener('alpine:init', () => {
        Alpine.data('processosBoard', () => ({
            processoIdAtual: null,

            get csrfToken() {
                return document.querySelector('meta[name=csrf-token]')?.content ?? '';
            },

            async avancarFase(event) {
                event.preventDefault();
                if (!this.processoIdAtual) return;

                const form = event.target;
                const submitBtn = form.querySelector('button[type=submit]');
                if (submitBtn) submitBtn.disabled = true;

                try {
                    const res = await fetch(`/processos/${this.processoIdAtual}/avancar-fase`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': this.csrfToken,
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            comentario: new FormData(form).get('comentario'),
                        }),
                    });
                    const data = await res.json();
                    if (data.success) {
                        location.reload();
                    } else {
                        showNotification(data.message || 'Erro ao avançar fase', 'error');
                    }
                } catch {
                    showNotification('Erro ao avançar fase', 'error');
                } finally {
                    if (submitBtn) submitBtn.disabled = false;
                }
            },
        }));
    });
}
