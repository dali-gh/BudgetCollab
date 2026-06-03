export function buildChart(canvasId, config) {
    const canvas = document.getElementById(canvasId);

    if (!canvas || typeof Chart === 'undefined') {
        return null;
    }

    return new Chart(canvas.getContext('2d'), config);
}
