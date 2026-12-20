document.addEventListener('DOMContentLoaded', () => {
    const swBadge = document.getElementById('sw-status');

    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register(`${BASE_URL}/sw.js`)
            .then(() => {
                if (swBadge) {
                    swBadge.textContent = 'Activo (PWA Lista)';
                    swBadge.className = 'badge bg-success rounded-pill';
                }
            })
            .catch((err) => {
                console.warn('No se pudo registrar el Service Worker:', err);
                if (swBadge) {
                    swBadge.textContent = 'No disponible';
                    swBadge.className = 'badge bg-warning text-dark rounded-pill';
                }
            });
    } else if (swBadge) {
        swBadge.textContent = 'Navegador no compatible';
        swBadge.className = 'badge bg-danger rounded-pill';
    }
});
