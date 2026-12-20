<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-0"><i class="bi bi-trophy-fill text-warning me-2"></i>Gamificación, Retos y Rankings</h1>
        <p class="text-muted small mb-0">Escalafón deportivo, tablas de posiciones, medallas y retos activos.</p>
    </div>
    <a href="<?= BASE_URL ?>/dashboard/index" class="btn btn-outline-secondary btn-sm">Volver al Panel</a>
</div>

<!-- Escalafón de Rangos -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-dark text-white fw-semibold">Escalafón de Rangos Deportivos (Camiseta por logro)</div>
    <div class="card-body">
        <div class="row g-2 text-center">
            <?php foreach ($rangos as $r): ?>
                <div class="col-6 col-md-2">
                    <div class="border rounded-3 p-2 h-100" style="border-top: 4px solid <?= htmlspecialchars($r['color_hex']) ?> !important;">
                        <div class="fw-bold"><?= htmlspecialchars($r['nombre']) ?></div>
                        <div class="small text-muted"><?= (int)$r['entrenamientos_requeridos'] ?> entrenos</div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Tablas de Posiciones Separadas -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-fire text-danger me-1"></i> Ranking: Constancia (Entrenamientos)
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Afiliado</th>
                            <th>Rango</th>
                            <th class="text-end">Entrenos</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rankingConstancia as $i => $row): ?>
                            <tr>
                                <td class="fw-bold"><?= $i + 1 ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>/perfil/ver/<?= (int)$row['id'] ?>" class="text-decoration-none fw-semibold">
                                        <?= htmlspecialchars($row['nombres'] . ' ' . $row['apellidos']) ?>
                                    </a>
                                </td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($row['rango_nombre'] ?? 'Inicial') ?></span></td>
                                <td class="text-end fw-bold text-primary"><?= (int)$row['entrenamientos_totales'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-star-fill text-warning me-1"></i> Ranking: Puntos Totales
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Afiliado</th>
                            <th>Rango</th>
                            <th class="text-end">Puntos</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rankingPuntos as $i => $row): ?>
                            <tr>
                                <td class="fw-bold"><?= $i + 1 ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>/perfil/ver/<?= (int)$row['id'] ?>" class="text-decoration-none fw-semibold">
                                        <?= htmlspecialchars($row['nombres'] . ' ' . $row['apellidos']) ?>
                                    </a>
                                </td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($row['rango_nombre'] ?? 'Inicial') ?></span></td>
                                <td class="text-end fw-bold text-warning"><?= (int)$row['puntos_totales'] ?> pts</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Retos + Otorgar Medalla (Admin / Entrenador) -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white fw-semibold">Otorgar Medalla / Logro</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/gamificacion/otorgar_logro" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label class="form-label small">Afiliado</label>
                        <select name="afiliado_id" class="form-select form-select-sm" required>
                            <?php foreach ($afiliados as $a): ?>
                                <option value="<?= (int)$a['id'] ?>"><?= htmlspecialchars($a['nombres'] . ' ' . $a['apellidos'] . ' (' . $a['codigo_afiliado'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Logro / Medalla</label>
                        <select name="logro_id" class="form-select form-select-sm" required>
                            <?php foreach ($logros as $l): ?>
                                <option value="<?= (int)$l['id'] ?>">
                                    [<?= ucfirst($l['categoria']) ?>] <?= htmlspecialchars($l['nombre']) ?> (+<?= (int)$l['puntos_recompensa'] ?> pts)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Motivo (opcional)</label>
                        <input type="text" name="motivo" class="form-control form-control-sm" placeholder="Ej: Destacado en reto mensual">
                    </div>
                    <button type="submit" class="btn btn-warning btn-sm fw-semibold w-100">
                        <i class="bi bi-award-fill me-1"></i> Otorgar Medalla
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white fw-semibold">Crear Nuevo Reto Deportivo</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/gamificacion/crear_reto" method="POST">
                    <?= csrf_field() ?>
                    <div class="row g-2 mb-2">
                        <div class="col-md-7">
                            <label class="form-label small">Nombre del reto *</label>
                            <input type="text" name="nombre" class="form-control form-control-sm" placeholder="Ej: Reto 20 días Box" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small">Tipo</label>
                            <select name="tipo" class="form-select form-select-sm">
                                <option value="constancia">Constancia</option>
                                <option value="mensual">Mensual</option>
                                <option value="individual">Individual</option>
                                <option value="grupal">Grupal</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label small">Inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Fin</label>
                            <input type="date" name="fecha_fin" class="form-control form-control-sm" value="<?= date('Y-m-d', strtotime('+30 days')) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Premio (pts)</label>
                            <input type="number" name="puntos_premio" class="form-control form-control-sm" value="100">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Meta</label>
                        <input type="text" name="meta_descripcion" class="form-control form-control-sm" placeholder="Ej: Asistir 16 veces en el mes">
                    </div>
                    <button type="submit" class="btn btn-dark btn-sm w-100">Crear Reto</button>
                </form>
            </div>
        </div>
    </div>
</div>
