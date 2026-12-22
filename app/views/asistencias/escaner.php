<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 fw-bold mb-0"><i class="bi bi-qr-code-scan me-2 text-primary"></i>Control de Acceso QR</h1>
        <p class="text-muted small mb-0">Escanea el carné desde la cámara o ingresa/lee el token con pistola USB.</p>
    </div>
    <a href="<?= BASE_URL ?>/dashboard/index" class="btn btn-outline-secondary btn-sm">Volver al Panel</a>
</div>

<div class="row g-4">
    <!-- Escáner -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="mb-3">
                    <label for="actividad_id" class="form-label fw-semibold">Tipo de entrenamiento</label>
                    <select id="actividad_id" class="form-select">
                        <?php foreach ($actividades as $act): ?>
                            <option value="<?= (int)$act['id'] ?>">
                                <?= htmlspecialchars($act['nombre']) ?> (+<?= (int)$act['puntos_asistencia'] ?> pts)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="qr-reader" class="border rounded overflow-hidden bg-light" style="min-height: 260px;"></div>

                <hr class="my-3">
                <form id="formManualQr" class="d-flex gap-2">
                    <input type="text" id="manual_token" class="form-control" placeholder="O pega / escanea con lector USB aquí...">
                    <button type="submit" class="btn btn-dark">Validar</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Resultado + Últimos ingresos -->
    <div class="col-lg-6">
        <div id="resultadoCard" class="card border-0 shadow-sm mb-3 d-none">
            <div class="card-body text-center p-4" id="resultadoBody"></div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Últimos ingresos registrados</div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php if (empty($ultimas)): ?>
                        <li class="list-group-item text-muted small">Aún no hay asistencias registradas hoy.</li>
                    <?php else: ?>
                        <?php foreach ($ultimas as $u): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center small">
                                <div>
                                    <strong><?= htmlspecialchars($u['nombres'] . ' ' . $u['apellidos']) ?></strong>
                                    <span class="text-muted">(<?= htmlspecialchars($u['codigo_afiliado']) ?>)</span><br>
                                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($u['actividad_nombre']) ?></span>
                                </div>
                                <span class="text-muted"><?= htmlspecialchars($u['fecha_hora_ingreso']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
let procesando = false;

async function procesarToken(token) {
    if (procesando || !token) return;
    procesando = true;

    const actividadId = document.getElementById('actividad_id').value;
    try {
        const resp = await fetch(`${BASE_URL}/asistencia/registrar`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ qr_token: token, actividad_id: actividadId })
        });
        const data = await resp.json();

        const card = document.getElementById('resultadoCard');
        const body = document.getElementById('resultadoBody');
        card.classList.remove('d-none');

        if (data.ok) {
            body.innerHTML = `
                <i class="bi bi-check-circle-fill text-success display-4"></i>
                <h3 class="h5 fw-bold mt-2 mb-0">${data.afiliado.nombre}</h3>
                <p class="text-muted small mb-2">${data.afiliado.codigo} &middot; ${data.afiliado.plan}</p>
                <div class="d-flex justify-content-center gap-3 my-2">
                    <span class="badge bg-success fs-6">${data.afiliado.entrenamientos} entrenamientos</span>
                    <span class="badge bg-warning text-dark fs-6">+${data.afiliado.puntos_sumados} pts</span>
                    <span class="badge bg-dark fs-6">Rango: ${data.afiliado.rango}</span>
                </div>
                <p class="text-success small fw-semibold mb-0">${data.msg}</p>
            `;
        } else {
            body.innerHTML = `
                <i class="bi bi-x-circle-fill text-danger display-4"></i>
                <h3 class="h5 fw-bold mt-2">Acceso denegado</h3>
                <p class="text-danger mb-0">${data.msg}</p>
            `;
        }
    } catch (e) {
        console.error(e);
    } finally {
        setTimeout(() => { procesando = false; }, 2500);
    }
}

document.getElementById('formManualQr').addEventListener('submit', (e) => {
    e.preventDefault();
    const input = document.getElementById('manual_token');
    procesarToken(input.value.trim());
    input.value = '';
});

const html5QrcodeScanner = new Html5QrcodeScanner(
    "reader",
    {
        fps: 15,
        qrbox: { width: 280, height: 280 },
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
html5QrcodeScanner.render((decodedText) => procesarToken(decodedText));
</script>
