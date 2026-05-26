<div
    x-data="{ pendingForm: null, pendingCallback: null, message: '' }"
    @confirm-request.window="
        message = $event.detail.message ?? 'Tem certeza?';
        pendingForm = $event.detail.form ?? null;
        pendingCallback = $event.detail.callback ?? null;
        $dispatch('open-modal', { name: 'confirm' })
    "
>
    <x-modal name="confirm" maxWidth="md">
        <x-slot:header>
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-question-circle text-alert-primary mr-2"></i>
                Confirmação
            </h3>
        </x-slot:header>

        <p class="text-sm text-gray-600" x-text="message"></p>

        <div class="mt-4 flex justify-end gap-2">
            <x-button
                type="button"
                variant="secondary"
                @click="pendingForm = null; pendingCallback = null; $dispatch('close-modal', 'confirm')"
            >
                Cancelar
            </x-button>
            <x-button
                type="button"
                variant="primary"
                @click="
                    if (pendingForm) pendingForm.submit();
                    else if (pendingCallback) pendingCallback();
                    pendingForm = null;
                    pendingCallback = null;
                    $dispatch('close-modal', 'confirm');
                "
            >
                Confirmar
            </x-button>
        </div>
    </x-modal>
</div>
