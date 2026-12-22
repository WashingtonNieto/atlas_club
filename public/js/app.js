let deferredPrompt = null;

document.addEventListener('DOMContentLoaded', () => {
    const swBadge = document.getElementById('sw-status');
    const btnInstall = document.getElementById('btnInstallPwa');

    // 1. Registrar Service Worker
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

    // 2. Capturar evento de instalación (Chrome / Edge / Android)
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        if (btnInstall) {
            btnInstall.classList.remove('d-none');
        }
    });

    // 3. Disparar el cuadro de instalación al pulsar el botón
    if (btnInstall) {
        btnInstall.addEventListener('click', async () => {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            const { outcome } = await deferredPrompt.userChoice;
            console.log('Resultado instalación PWA:', outcome);
            deferredPrompt = null;
            btnInstall.classList.add('d-none');
        });
    }

    // 4. Ocultar el botón si el usuario ya instaló la app
    window.addEventListener('appinstalled', () => {
        if (btnInstall) {
            btnInstall.classList.add('d-none');
        }
        deferredPrompt = null;
    });
});
