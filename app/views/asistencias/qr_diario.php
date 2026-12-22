<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 mb-0 fw-bold">QR Diario de Asistencia</h2>
            <small class="text-muted">Muestra este código en recepción para que los afiliados registren su ingreso.</small>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
                Imprimir
            </button>
            <a href="<?= defined('BASE_URL') ? BASE_URL : '' ?>/dashboard/index" class="btn btn-outline-secondary btn-sm">
                Volver al Panel
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0 mx-auto text-center" style="max-width: 460px;">
        <div class="card-body p-4">
            <span class="badge bg-warning text-dark mb-2 fs-6">
                Fecha: <?= htmlspecialchars($qr['fecha']) ?>
            </span>
            <h3 class="h5 fw-bold mb-3">Atlas Performance Club</h3>

            <!-- Contenedor del QR con margen blanco amplio (zona silenciosa) -->
            <div class="d-inline-block p-3 bg-white border rounded shadow-sm mb-3">
                <div id="qrcode-diario"></div>
            </div>

            <div class="bg-light rounded p-2 mb-3">
                <small class="text-muted d-block">Código del día</small>
                <span class="fw-bold fs-5 text-primary letter-spacing-1">
                    <?= htmlspecialchars($qr['token']) ?>
                </span>
            </div>

            <p class="small text-muted mb-0">
                Este código es único para hoy y vence automáticamente a medianoche.
            </p>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    new QRCode(document.getElementById("qrcode-diario"), {
        text: <?= json_encode($qr['token']) ?>,
        width: 260,
        height: 260,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.M
    });
});
</script>
