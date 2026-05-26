import Alpine from 'alpinejs';
import { showNotification } from '../modules/notify';

export function registerKanbanTarefa() {
    document.addEventListener('alpine:init', () => {
        Alpine.data('kanbanBoard', () => ({
            editarTarefa(id) {
                open(`/kanban/tarefas/${id}`, '_blank');
            },

            async criarTarefa(e) {
                const form = e.target;
                const res = await fetch('/kanban/tarefas', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content },
                    body: new FormData(form),
                });
                const data = await res.json();
                if (data.success) location.reload();
            },

            initDragDrop() {
                const tasks = document.querySelectorAll('.kanban-task');
                const columns = document.querySelectorAll('.kanban-tasks');

                tasks.forEach((task) => {
                    task.addEventListener('dragstart', (e) => {
                        e.target.classList.add('opacity-50');
                        e.dataTransfer.setData('text/plain', e.target.dataset.tarefaId);
                    });
                    task.addEventListener('dragend', (e) => e.target.classList.remove('opacity-50'));
                });

                columns.forEach((column) => {
                    column.addEventListener('dragover', (e) => e.preventDefault());
                    column.addEventListener('dragenter', (e) => {
                        e.preventDefault();
                        e.target.closest('.kanban-column')?.classList.add('bg-blue-50');
                    });
                    column.addEventListener('dragleave', (e) => {
                        e.target.closest('.kanban-column')?.classList.remove('bg-blue-50');
                    });
                    column.addEventListener('drop', async (e) => {
                        e.preventDefault();
                        const col = e.target.closest('.kanban-tasks');
                        const tarefaId = e.dataTransfer.getData('text/plain');
                        const colunaId = col.dataset.colunaId;
                        const tasksInCol = Array.from(col.querySelectorAll('.kanban-task'));
                        const dropIndex = tasksInCol.findIndex((t) => {
                            const rect = t.getBoundingClientRect();
                            return e.clientY < rect.top + rect.height / 2;
                        });
                        const ordem = dropIndex === -1 ? tasksInCol.length : dropIndex;

                        const res = await fetch(`/kanban/tarefas/${tarefaId}/move`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content,
                            },
                            body: JSON.stringify({ coluna_id: colunaId, ordem }),
                        });
                        const data = await res.json();
                        if (data.success) location.reload();
                        e.target.closest('.kanban-column')?.classList.remove('bg-blue-50');
                    });
                });
            },
        }));

        Alpine.data('kanbanTarefa', (config) => ({
            async submitEdit(event) {
                event.preventDefault();
                const form = event.target;

                const response = await fetch(config.updateUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: new FormData(form),
                });

                const data = await response.json();
                if (data.success) {
                    showNotification('Tarefa atualizada com sucesso!', 'success');
                    location.href = config.indexUrl;
                }
            },

            async excluirTarefa() {
                const response = await fetch(config.destroyUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                });

                const data = await response.json();
                if (data.success) {
                    this.$dispatch('close-modal', 'excluir-tarefa');
                    location.href = config.indexUrl;
                }
            },

            marcarConcluida() {
                this.atualizarStatus('concluida');
            },

            iniciarTarefa() {
                this.atualizarStatus('em_andamento');
            },

            enviarRevisao() {
                this.atualizarStatus('revisao');
            },

            async atualizarStatus(status) {
                const response = await fetch(config.statusUrl, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ status }),
                });

                const data = await response.json();
                if (data.success) {
                    location.reload();
                }
            },
        }));
    });
}
