<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0"><i class="bi bi-clipboard2-pulse me-2 text-primary"></i>Rutinas Asignadas</h1>
    <a href="<?= BASE_URL ?>/dashboard/index" class="btn btn-outline-secondary btn-sm">Volver al Panel</a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white fw-semibold">Nueva Rutina</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/rutina/crear" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Afiliado *</label>
                        <select name="afiliado_id" class="form-select" required>
                            <?php foreach ($afiliados as $a): ?>
                                <option value="<?= (int)$a['id'] ?>">
                                    <?= htmlspecialchars($a['nombres'] . ' ' . $a['apellidos'] . ' (' . $a['codigo_afiliado'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nombre de la rutina *</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: Fuerza Base - Full Body" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nivel</label>
                            <select name="nivel" class="form-select">
                                <option value="principiante">Principiante</option>
                                <option value="intermedio" selected>Intermedio</option>
                                <option value="avanzado">Avanzado</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Objetivo</label>
                        <input type="text" name="objetivo" class="form-control" placeholder="Ej: Hipertrofia, resistencia...">
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Crear Rutina</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Listado de Rutinas</div>
            <div class="card-body">
                <?php if (empty($rutinas)): ?>
                    <p class="text-muted small mb-0">Aún no hay rutinas registradas.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Rutina</th>
                                    <th>Afiliado</th>
                                    <th>Nivel</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rutinas as $r): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($r['nombre']) ?></strong><br>
                                            <small class="text-muted"><?= htmlspecialchars($r['objetivo'] ?? '-') ?></small>
                                        </td>
                                        <td><?= htmlspecialchars($r['nombres'] . ' ' . $r['apellidos']) ?></td>
                                        <td><span class="badge bg-info text-dark"><?= ucfirst($r['nivel']) ?></span></td>
                                        <td>
                                            <a href="<?= BASE_URL ?>/perfil/ver/<?= (int)$r['afiliado_id'] ?>" class="btn btn-sm btn-outline-dark">
                                                Ver Perfil
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
