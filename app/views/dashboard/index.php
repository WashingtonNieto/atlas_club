<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h3 fw-bold mb-0">Panel Principal</h1>
        <p class="text-muted small mb-0">
            Sesión: <strong><?= htmlspecialchars($user['email']) ?></strong>
            &middot; Rol: <span class="badge bg-dark"><?= htmlspecialchars($user['rol_nombre']) ?></span>
        </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?php if (in_array($user['rol_nombre'], ['Administrador', 'Recepcionista', 'Entrenador'], true)): ?>
            <a href="<?= BASE_URL ?>/asistencia/escaner" class="btn btn-primary btn-sm">
                <i class="bi bi-qr-code-scan me-1"></i> Escáner QR
            </a>
        <?php endif; ?>
        <?php if (in_array($user['rol_nombre'], ['Administrador', 'Recepcionista'], true)): ?>
            <a href="<?= BASE_URL ?>/afiliado/index" class="btn btn-dark btn-sm">
                <i class="bi bi-people-fill me-1"></i> Afiliados
            </a>

            <a href="<?= BASE_URL ?>/rutina/index" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-clipboard2-pulse me-1"></i> Rutinas
            </a>
            <a href="<?= BASE_URL ?>/gamificacion/index" class="btn btn-warning btn-sm">
                <i class="bi bi-trophy-fill me-1"></i> Gamificación
            </a>

            <a href="<?= BASE_URL ?>/reporte/index" class="btn btn-success btn-sm">
                <i class="bi bi-graph-up-arrow me-1"></i> Reportes
            </a>
            <a href="<?= BASE_URL ?>/inventario/index" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-tools me-1"></i> Inventario
            </a>
            <a href="<?= BASE_URL ?>/nutricion/index" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-heart-pulse me-1"></i> Nutrición
            </a>

        <?php endif; ?>





    </div>
</div>

<!-- KPIs -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Afiliados activos</div>
                <div class="h3 fw-bold mb-0 text-primary"><?= $kpis['afiliados_activos'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Asistencias hoy</div>
                <div class="h3 fw-bold mb-0 text-success"><?= $kpis['asistencias_hoy'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Ingresos del mes</div>
                <div class="h4 fw-bold mb-0 text-dark">$<?= number_format($kpis['ingresos_mes'], 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Por vencer (7 días)</div>
                <div class="h3 fw-bold mb-0 text-warning"><?= $kpis['por_vencer'] ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Gráfico Chart.js -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Asistencias últimos 7 días</div>
    <div class="card-body">
        <canvas id="chartAsistencias" height="90"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const serieData = <?= json_encode($serie) ?>;
const labels = serieData.map(item => item.fecha);
const values = serieData.map(item => Number(item.total));

new Chart(document.getElementById('chartAsistencias'), {
    type: 'bar',
    data: {
        labels: labels.length ? labels : ['Sin datos'],
        datasets: [{
            label: 'Ingresos',
            data: values.length ? values : [0],
            backgroundColor: '#111827',
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>
