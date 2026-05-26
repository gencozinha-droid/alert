import Alpine from 'alpinejs';

export function registerAuth() {
    document.addEventListener('alpine:init', () => {
        Alpine.data('loginForm', (config = {}) => ({
            loading: false,
            feedback: { type: '', message: '' },

            async submitLogin(event) {
                event.preventDefault();
                this.loading = true;
                this.feedback = { type: '', message: '' };

                const form = event.target;
                const formData = new FormData(form);
                const csrfToken = form.querySelector('input[name=_token]')?.value;

                try {
                    const response = await fetch(config.loginUrl, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                    });
                    const data = await response.json();
                    if (response.ok && data.success) {
                        location.href = data.redirect;
                        return;
                    }
                    this.feedback = { type: 'danger', message: data.message || 'Erro no login' };
                } catch {
                    this.feedback = { type: 'danger', message: 'Erro no login. Tente novamente.' };
                } finally {
                    this.loading = false;
                }
            },
        }));

        Alpine.data('registerForm', (config = {}) => ({
            selectedRole: config.oldRole ?? '',
            loading: false,
            feedback: { type: '', message: '' },

            selectRole(role) {
                this.selectedRole = role;
            },

            async submitRegister(event) {
                event.preventDefault();
                if (!this.selectedRole) {
                    this.feedback = { type: 'danger', message: 'Selecione um tipo de usuário.' };
                    return;
                }
                this.loading = true;
                this.feedback = { type: '', message: '' };

                const form = event.target;
                const formData = new FormData(form);

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': form.querySelector('input[name=_token]')?.value,
                            'Accept': 'application/json',
                        },
                    });
                    const data = await response.json();
                    if (data.success) {
                        this.feedback = { type: 'success', message: data.message };
                        setTimeout(() => { location.href = data.redirect; }, 2000);
                    } else {
                        this.feedback = { type: 'danger', message: data.message || 'Erro ao processar cadastro.' };
                    }
                } catch {
                    this.feedback = { type: 'danger', message: 'Erro ao processar cadastro. Tente novamente.' };
                } finally {
                    this.loading = false;
                }
            },
        }));
    });
}
