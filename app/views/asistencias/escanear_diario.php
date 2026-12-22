<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
?>
<div class="container py-3" style="max-width: 540px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h5 mb-0 fw-bold">Registrar Asistencia</h2>
            <small class="text-muted">Escanea el QR del día en recepción</small>
        </div>
        <a href="<?= $baseUrl ?>/dashboard/index" class="btn btn-outline-secondary btn-sm">
            Volver
        </a>
    </div>

    <!-- Alerta de resultado -->
    <div id="resultado-qr" class="d-none alert mb-3" role="alert"></div>

    <!-- Escáner de cámara -->
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body p-2">
            <div id="reader" style="width: 100%;"></div>
        </div>
    </div>

    <!-- Respaldo manual por si la cámara falla -->
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <label for="token-manual" class="form-label small fw-bold text-muted mb-1">
                ¿Problemas con la cámara? Ingresa el código del día manualmente:
            </label>
            <div class="input-group">
                <input type="text" id="token-manual" class="form-control" placeholder="Ej: ATLAS-20261221-XXXXXX">
                <button class="btn btn-warning fw-bold" type="button" id="btn-enviar-manual">
                    Registrar
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const endpoint = <?= json_encode($baseUrl . '/asistencia/registrarPorQrDiario') ?>;
    const resultadoBox = document.getElementById('resultado-qr');
    const inputManual = document.getElementById('token-manual');
    const btnManual = document.getElementById('btn-enviar-manual');

    let procesando = false;

    function mostrarMensaje(ok, texto) {
        resultadoBox.className = 'alert ' + (ok ? 'alert-success' : 'alert-danger');
        resultadoBox.innerHTML = ok
            ? `<strong>¡Listo!</strong> ${texto}`
            : `<strong>Atención:</strong> ${texto}`;
        resultadoBox.classList.remove('d-none');
    }

    async function enviarToken(token) {
        token = (token || '').trim();
        if (!token || procesando) return;

        procesando = true;
        mostrarMensaje(true, 'Validando asistencia...');

        try {
            const resp = await fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ token: token })
            });
            const data = await resp.json();

            if (data.ok) {
                let detalle = data.msg;
                if (data.afiliado) {
                    detalle += `<br><small>Rango actual: <strong>${data.afiliado.rango}</strong> · Entrenamientos: <strong>${data.afiliado.entrenamientos}</strong></small>`;
                }
                mostrarMensaje(true, detalle);
                inputManual.value = '';
                // Detiene el escáner tras registrar con éxito
                html5QrcodeScanner.clear().catch(() => {});
            } else {
                mostrarMensaje(false, data.msg || 'No se pudo registrar la asistencia.');
            }
        } catch (err) {
            mostrarMensaje(false, 'Error de conexión con el servidor.');
        } finally {
            setTimeout(() => { procesando = false; }, 2500);
        }
    }

    function onScanSuccess(decodedText) {
        enviarToken(decodedText);
    }

    const html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        {
            fps: 15,
            qrbox: { width: 260, height: 260 },
            aspectRatio: 1.0,
            useBarCodeDetectorIfSupported: true,
            formatsToSupport: [ Html5QrcodeSupportedFormats.QR_CODE ],
            videoConstraints: {
                facingMode: "environment",
                focusMode: "continuous"
            }
        },
        false
    );

    html5QrcodeScanner.render(onScanSuccess);

    btnManual.addEventListener('click', () => enviarToken(inputManual.value));
    inputManual.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') enviarToken(inputManual.value);
    });
});
</script>
