import { initCollapse } from './collapse';

function setupAutoDismissAlerts() {
    document.querySelectorAll('[data-auto-dismiss]').forEach((alert) => {
        setTimeout(() => alert.remove(), 5000);
    });
}

export function initLayout() {
    initCollapse();
    setupAutoDismissAlerts();
}
