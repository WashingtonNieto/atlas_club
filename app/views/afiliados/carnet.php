<div class="row justify-content-center py-3">
    <div class="col-md-5 col-lg-4">
        <div class="card border-0 shadow rounded-4 text-center overflow-hidden">
            <div class="bg-dark text-white py-3 px-3">
                <i class="bi bi-trophy-fill text-warning me-1"></i>
                <span class="fw-bold"><?= APP_NAME ?></span>
            </div>
            <div class="card-body p-4">
                <h2 class="h5 fw-bold mb-1"><?= htmlspecialchars($afiliado['nombres'] . ' ' . $afiliado['apellidos']) ?></h2>
                <p class="text-muted small mb-3"><?= htmlspecialchars($afiliado['codigo_afiliado']) ?></p>

                <div id="qrcode" class="d-flex justify-content-center my-3"></div>

                <div class="small text-muted mb-3">
                    Estado: <span class="badge <?= $afiliado['estado'] === 'activo' ? 'bg-success' : 'bg-danger' ?>"><?= ucfirst($afiliado['estado']) ?></span>
                    &middot; Entrenamientos: <strong><?= (int)$afiliado['entrenamientos_totales'] ?></strong>
                </div>

                <div class="d-grid gap-2 d-print-none">
                    <button onclick="window.print()" class="btn btn-dark btn-sm">
                        <i class="bi bi-printer me-1"></i> Imprimir Carné
                    </button>
                    <a href="<?= BASE_URL ?>/afiliado/index" class="btn btn-outline-secondary btn-sm">Volver al listado</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById("qrcode"), {
        text: <?= json_encode($afiliado['qr_token']) ?>,
        width: 180,
        height: 180,
        colorDark: "#111827",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });
</script>
