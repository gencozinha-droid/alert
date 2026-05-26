/**
 * Dispatches a toast notification via custom DOM event.
 * Alpine.store('toast') listens to 'app:toast' in app.js.
 */
export function showNotification(message, type = 'success') {
    window.dispatchEvent(new CustomEvent('app:toast', { detail: { message, type } }));
}
