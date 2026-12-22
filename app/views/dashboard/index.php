<?php
// app/views/dashboard/index.php
$userEmail = $_SESSION['user_email'] ?? $_SESSION['email'] ?? $_SESSION['user']['email'] ?? '';
$userRolLabel = !empty($esAdmin) ? 'Administrador' : 'Afiliado';
?>

<!-- Encabezado común -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Panel Principal</h1>
        <p class="text-muted small mb-0">
            <?php if ($userEmail !== ''): ?>
                Sesión: <strong><?= htmlspecialchars($userEmail, ENT_QUOTES, 'UTF-8') ?></strong> &middot;
            <?php endif; ?>
            Rol:
            <span class="badge <?= !empty($esAdmin) ? 'bg-warning text-dark' : 'bg-dark' ?>">
                <?= $userRolLabel ?>
            </span>
        </p>
    </div>
</div>

<?php if (!empty($esAdmin)): ?>
    <!-- ==================== VISTA ADMINISTRADOR / STAFF ==================== -->
<div class="container-fluid px-0">
    <!-- Barra superior de acciones rápidas -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="h4 fw-bold mb-0">Recepción · Atlas Performance Club</h1>
            <small class="text-muted">Fecha: <?= date('d/m/Y') ?> · Pantalla operativa del club</small>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="<?= BASE_URL ?>/afiliado/index" class="btn btn-outline-primary">
                <i class="bi bi-people me-1"></i> Afiliados
            </a>
            <a href="<?= BASE_URL ?>/entrenador/index" class="btn btn-outline-primary">
                <i class="bi bi-person-badge me-1"></i> Entrenadores
            </a>
            <a href="<?= BASE_URL ?>/escalafon/index" class="btn btn-outline-warning text-dark">
                <i class="bi bi-trophy me-1"></i> Escalafón
            </a>
            <a href="<?= BASE_URL ?>/dashboard/financiero" class="btn btn-dark">
                <i class="bi bi-graph-up-arrow me-1"></i> Finanzas / Reportes
            </a>
        </div>

    </div>

    <div class="row g-3">
        <!-- Columna Izquierda: QR Diario listo para escanear -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-center align-items-center">
                    <span class="badge bg-warning text-dark mb-2">Escanea para registrar asistencia</span>
                    <h2 class="h5 fw-bold mb-3">QR del Día</h2>

                    <div class="p-3 bg-white border rounded shadow-sm mb-3">
                        <div id="qrcode-recepcion"></div>
                    </div>

                    <div class="bg-light rounded px-3 py-2 w-100">
                        <small class="text-muted d-block">Código manual</small>
                        <strong class="text-primary fs-6"><?= htmlspecialchars($qrDiario['token'] ?? '') ?></strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Columna Central: Afiliados que asistieron hoy -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-check-circle-fill text-success me-1"></i> Asistencias de hoy</h2>
                    <span class="badge bg-success rounded-pill"><?= count($asistenciasHoyDetalle ?? []) ?></span>
                </div>
                <div class="card-body p-0" style="max-height: 360px; overflow-y: auto;">
                    <?php if (empty($asistenciasHoyDetalle)): ?>
                        <div class="p-4 text-center text-muted">
                            Aún no hay asistencias registradas hoy.
                        </div>
                    <?php else: ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($asistenciasHoyDetalle as $item): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                                    <div>
                                        <div class="fw-semibold">
                                            <?= htmlspecialchars($item['nombres'] . ' ' . $item['apellidos']) ?>
                                        </div>
                                        <small class="text-muted">
                                            <?= htmlspecialchars($item['codigo_afiliado']) ?> · <?= htmlspecialchars($item['actividad_nombre']) ?>
                                        </small>
                                    </div>
                                    <span class="badge bg-light text-dark border">
                                        <?= htmlspecialchars(substr($item['hora_ingreso'], 0, 5)) ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Entrenadores disponibles hoy -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-person-badge text-primary me-1"></i> Entrenadores hoy</h2>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($entrenadoresHoy)): ?>
                        <div class="p-4 text-center text-muted small">
                            No hay entrenadores programados para hoy.
                        </div>
                    <?php else: ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($entrenadoresHoy as $ent): ?>
                                <li class="list-group-item py-2 px-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-circle bg-success d-inline-block" style="width: 10px; height: 10px;"></span>
                                        <span class="fw-semibold small">
                                            <?= htmlspecialchars(trim(($ent['nombres'] ?? '') . ' ' . ($ent['apellidos'] ?? ''))) ?>
                                        </span>
                                    </div>
                                    <small class="text-muted d-block ms-3">
                                        <?= htmlspecialchars($ent['especialidades'] ?? 'General') ?>
                                        <?= !empty($ent['horario_base']) ? ' · ' . htmlspecialchars($ent['horario_base']) : '' ?>
                                    </small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const token = <?= json_encode($qrDiario['token'] ?? '') ?>;
    if (token) {
        new QRCode(document.getElementById("qrcode-recepcion"), {
            text: token,
            width: 220,
            height: 220,
            correctLevel: QRCode.CorrectLevel.M
        });
    }
});
</script>

<?php else: ?>
    <!-- ==================== VISTA AFILIADO ==================== -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Mi rango actual</div>
                    <div class="fs-4 fw-bold text-warning"><?= htmlspecialchars($miRango ?? 'Madera', ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Mis puntos</div>
                    <div class="fs-3 fw-bold text-primary"><?= (int)($misPuntos ?? 0) ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Asistencias este mes</div>
                    <div class="fs-3 fw-bold text-success"><?= (int)($misAsistenciasMes ?? 0) ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Días de membresía</div>
                    <div class="fs-3 fw-bold text-dark"><?= (int)($diasRestantes ?? 0) ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Accesos rápidos Afiliado -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h2 class="h6 fw-bold mb-3">Accesos rápidos</h2>
            <div class="row g-2">
                <div class="col-12 col-sm-4">
                    <a href="<?= BASE_URL ?>/asistencia/escaner" class="btn btn-warning fw-semibold w-100 py-2">
                        <i class="bi bi-qr-code me-1"></i> Mi código QR
                    </a>
                </div>
                <div class="col-12 col-sm-4">
                    <a href="<?= BASE_URL ?>/asistencia/escanearDiario" class="btn btn-warning fw-semibold w-100 py-2">
                        <i class="bi bi-qr-code-scan me-1"></i> Registrar Asistencia
                    </a>                
                </div>
                <div class="col-12 col-sm-4">
                    <a href="<?= BASE_URL ?>/rutina/index" class="btn btn-outline-dark w-100 py-2">
                        <i class="bi bi-clipboard2-pulse me-1"></i> Mis rutinas
                    </a>
                </div>
                <div class="col-12 col-sm-4">
                    <a href="<?= BASE_URL ?>/gamificacion/index" class="btn btn-outline-primary w-100 py-2">
                        <i class="bi bi-trophy me-1"></i> Escalafón
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>