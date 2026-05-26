import Chart from 'chart.js/auto';

/**
 * Initialises a Chart.js instance on the given canvas element.
 * Destroys any previous chart bound to the same canvas.
 */
export function initChart(elementId, type, data, options = {}) {
    const canvas = document.getElementById(elementId);
    if (!canvas) {
        return null;
    }

    const existing = Chart.getChart(canvas);
    if (existing) {
        existing.destroy();
    }

    return new Chart(canvas, {
        type,
        data,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            ...options,
        },
    });
}
