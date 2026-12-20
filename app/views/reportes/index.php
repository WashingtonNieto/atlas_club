<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h3 fw-bold mb-0"><i class="bi bi-graph-up-arrow me-2 text-success"></i>Reportes Gerenciales</h1>
        <p class="text-muted small mb-0">Ingresos mensuales y alertas tempranas de abandono.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/reporte/exportar_csv?mes=<?= urlencode($mes) ?>" class="btn btn-success btn-sm">
            <i class="bi bi-download me-1"></i> Exportar CSV
        </a>
        <a href="<?= BASE_URL ?>/dashboard/index" class="btn btn-outline-secondary btn-sm">Volver al Panel</a>
    </div>
</div>

<form class="row g-2 align-items-end mb-4" method="GET" action="<?= BASE_URL ?>/reporte/index">
    <div class="col-auto">
        <label class="form-label small mb-1">Mes a consultar</label>
        <input type="month" name="mes" class="form-control form-control-sm" value="<?= htmlspecialchars($mes) ?>">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-dark btn-sm">Filtrar</button>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total ingresos (<?= htmlspecialchars($mes) ?>)</div>
                <div class="h3 fw-bold text-success mb-0">$<?= number_format($totalMes, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <?php foreach ($resumenMetodos as $rm): ?>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small"><?= ucfirst($rm['metodo_pago']) ?> (<?= (int)$rm['cantidad'] ?> pagos)</div>
                    <div class="h4 fw-bold text-dark mb-0">$<?= number_format((float)$rm['total'], 0, ',', '.') ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Detalle de pagos del mes</div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th>
                            <th>Afiliado</th>
                            <th>Plan</th>
                            <th>Método</th>
                            <th class="text-end">Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pagos)): ?>
                            <tr><td colspan="5" class="text-muted text-center py-3">Sin pagos en este mes.</td></tr>
                        <?php else: ?>
                            <?php foreach ($pagos as $p): ?>
                                <tr>
                                    <td><?= htmlspecialchars(substr($p['fecha_pago'], 0, 10)) ?></td>
                                    <td><?= htmlspecialchars($p['nombres'] . ' ' . $p['apellidos']) ?></td>
                                    <td><?= htmlspecialchars($p['plan_nombre']) ?></td>
                                    <td><?= ucfirst($p['metodo_pago']) ?></td>
                                    <td class="text-end fw-semibold">$<?= number_format((float)$p['monto'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-warning text-dark fw-semibold">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> Alertas de Abandono (+7 días sin asistir)
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush small">
                    <?php if (empty($alertasAbandono)): ?>
                        <li class="list-group-item text-muted">Todos los afiliados activos han asistido recientemente.</li>
                    <?php else: ?>
                        <?php foreach ($alertasAbandono as $al): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= htmlspecialchars($al['nombres'] . ' ' . $al['apellidos']) ?></strong><br>
                                    <span class="text-muted">Tel: <?= htmlspecialchars($al['telefono'] ?? '-') ?></span>
                                </div>
                                <span class="badge bg-danger"><?= (int)$al['dias_sin_ir'] ?> días</span>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
