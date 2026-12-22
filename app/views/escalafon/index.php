<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-trophy-fill text-warning me-2"></i>Escalafón</h1>
        <small class="text-muted">Clasificación de afiliados activos según sus puntos por asistencia.</small>
    </div>
    <a href="<?= BASE_URL ?>/dashboard/index" class="btn btn-outline-secondary btn-sm">Volver al Panel</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Afiliado</th>
                        <th>Rango</th>
                        <th class="text-center">Asistencias</th>
                        <th class="text-end pe-3">Puntos</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ranking)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Aún no hay afiliados en el escalafón.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ranking as $idx => $row): ?>
                            <tr>
                                <td class="ps-3 fw-bold">
                                    <?= $idx + 1 ?>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars(trim($row['nombres'] . ' ' . $row['apellidos'])) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($row['codigo_afiliado']) ?></small>
                                </td>
                                <td>
                                    <span class="badge" style="background-color: <?= htmlspecialchars($row['color_hex']) ?>;">
                                        <?= htmlspecialchars($row['rango_nombre']) ?>
                                    </span>
                                </td>
                                <td class="text-center"><?= (int)$row['total_asistencias'] ?></td>
                                <td class="text-end pe-3 fw-bold text-primary"><?= (int)$row['total_puntos'] ?> pts</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
