import '../css/app.css';

import Alpine from 'alpinejs';
import Swal from 'sweetalert2/dist/sweetalert2.esm.all.js';

import './bootstrap';
import { initLayout } from './layout';
import { initChart } from './modules/charts';
import { api } from './modules/api';
import { registerCalendar } from './modules/calendar';
import { registerFormatters } from './modules/formatters';
import { registerFilePreview } from './modules/file-preview';
import { registerLeafletMap } from './modules/leaflet-map';
import { registerKanbanTarefa } from './pages/kanban-tarefa';
import { registerRelatoriosPersonalizados } from './pages/relatorios-personalizados';
import { registerComunicacao } from './pages/comunicacao';
import { registerAuth } from './pages/auth';
import { registerProcessos } from './pages/processos';

// ---------- Alpine stores ----------

document.addEventListener('alpine:init', () => {
    Alpine.store('toast', {
        show(message, type = 'success') {
            Swal.fire({
                icon: type,
                title: message,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
            });
        },
    });

    Alpine.store('api', api);
});

// Bridge: custom DOM event → Alpine toast store
window.addEventListener('app:toast', ({ detail }) => {
    Alpine.store('toast').show(detail.message, detail.type ?? 'success');
});

// ---------- Alpine components ----------

Alpine.data('chartWidget', (id, type, data, options = {}) => ({
    init() {
        this.$nextTick(() => initChart(id, type, data, options));
    },
}));

Alpine.data('toggleStatus', (endpoint) => ({
    toggleId: null,
    async executarToggle() {
        if (!this.toggleId) return;
        try {
            const data = await api.patch(`${endpoint}/${this.toggleId}/toggle-status`);
            if (data.success) {
                location.reload();
            } else {
                Alpine.store('toast').show('Erro: ' + data.message, 'error');
            }
        } catch {
            Alpine.store('toast').show('Erro ao alterar status', 'error');
        }
    },
}));

// ---------- Módulos Alpine registrados ----------

registerCalendar(Alpine);
registerFormatters(Alpine);
registerFilePreview(Alpine);
registerLeafletMap(Alpine);
registerKanbanTarefa();
registerRelatoriosPersonalizados();
registerComunicacao();
registerAuth();
registerProcessos();

// ---------- Bootstrap ----------

window.Alpine = Alpine; // required for Alpine DevTools
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    initLayout();
});
