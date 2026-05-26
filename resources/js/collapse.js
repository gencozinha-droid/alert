/**
 * Acordeão / collapse sem Bootstrap (data-collapse-*).
 */
export function initCollapse() {
    document.querySelectorAll('[data-collapse-toggle]').forEach((button) => {
        if (button.dataset.collapseBound === 'true') {
            return;
        }
        button.dataset.collapseBound = 'true';

        button.addEventListener('click', (event) => {
            event.preventDefault();

            const targetSelector = button.getAttribute('data-collapse-target');
            const target = targetSelector ? document.querySelector(targetSelector) : null;
            if (!target) {
                return;
            }

            const parentSelector = button.closest('[data-collapse-parent]')?.getAttribute('data-collapse-parent');
            const parent = parentSelector ? document.querySelector(parentSelector) : null;

            if (parent) {
                parent.querySelectorAll('[data-collapse-panel]:not(.hidden)').forEach((openPanel) => {
                    if (openPanel === target) {
                        return;
                    }
                    openPanel.classList.add('hidden');
                    const siblingButton = parent.querySelector(`[data-collapse-target="#${openPanel.id}"]`);
                    siblingButton?.setAttribute('aria-expanded', 'false');
                });
            }

            const willShow = target.classList.contains('hidden');
            target.classList.toggle('hidden', !willShow);
            button.setAttribute('aria-expanded', willShow ? 'true' : 'false');
        });
    });
}
