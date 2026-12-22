<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 fw-bold mb-0">Dashboard Financiero</h1>
        <small class="text-muted">Información privada · Solo Administrador</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/reporte/index" class="btn btn-outline-success btn-sm">
            <i class="bi bi-bar-chart-line me-1"></i> Reportes
        </a>
        <a href="<?= BASE_URL ?>/dashboard/index" class="btn btn-outline-secondary btn-sm">
            Volver a Recepción
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Ingresos del mes</small>
            <div class="fs-3 fw-bold text-dark">
                $<?= number_format((float)($ingresosMes ?? 0), 0, ',', '.') ?>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Afiliados activos</small>
            <div class="fs-3 fw-bold text-primary">
                <?= (int)($afiliadosActivos ?? 0) ?>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Asistencias hoy</small>
            <div class="fs-3 fw-bold text-success">
                <?= (int)($asistenciasHoy ?? 0) ?>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Por vencer (7 días)</small>
            <div class="fs-3 fw-bold text-warning">
                <?= (int)($porVencer ?? 0) ?>
            </div>
        </div>
    </div>
</div>
