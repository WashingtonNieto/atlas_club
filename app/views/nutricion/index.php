<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-0"><i class="bi bi-heart-pulse-fill me-2 text-danger"></i>Seguimiento Nutricional</h1>
        <p class="text-muted small mb-0">Módulo de acceso restringido para personal autorizado.</p>
    </div>
    <a href="<?= BASE_URL ?>/dashboard/index" class="btn btn-outline-secondary btn-sm">Volver al Panel</a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white fw-semibold">Nuevo Plan Nutricional</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/nutricion/crear" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label class="form-label small">Afiliado</label>
                        <select name="afiliado_id" class="form-select form-select-sm" required>
                            <?php foreach ($afiliados as $a): ?>
                                <option value="<?= (int)$a['id'] ?>"><?= htmlspecialchars($a['nombres'] . ' ' . $a['apellidos']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Objetivo nutricional *</label>
                        <input type="text" name="objetivo_nutricional" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Recomendaciones *</label>
                        <textarea name="recomendaciones" class="form-control form-control-sm" rows="3" required></textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small">Inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Revisión</label>
                            <input type="date" name="fecha_revision" class="form-control form-control-sm">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-danger btn-sm w-100">Guardar Plan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Planes Registrados</div>
            <div class="card-body">
                <?php if (empty($planes)): ?>
                    <p class="text-muted small mb-0">Sin planes nutricionales registrados.</p>
                <?php else: ?>
                    <?php foreach ($planes as $pl): ?>
                        <div class="border rounded-3 p-3 mb-2 bg-light small">
                            <div class="d-flex justify-content-between">
                                <strong><?= htmlspecialchars($pl['nombres'] . ' ' . $pl['apellidos']) ?></strong>
                                <span class="text-muted">Inicio: <?= htmlspecialchars($pl['fecha_inicio']) ?></span>
                            </div>
                            <div class="fw-semibold text-danger"><?= htmlspecialchars($pl['objetivo_nutricional']) ?></div>
                            <p class="mb-0 mt-1"><?= nl2br(htmlspecialchars($pl['recomendaciones'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
