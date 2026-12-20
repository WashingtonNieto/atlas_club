<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0"><i class="bi bi-tools me-2 text-dark"></i>Inventario y Mantenimiento</h1>
    <a href="<?= BASE_URL ?>/dashboard/index" class="btn btn-outline-secondary btn-sm">Volver al Panel</a>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-dark text-white fw-semibold">Registrar Máquina / Equipo</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/inventario/crear_maquina" method="POST">
                    <?= csrf_field() ?>
                    <div class="row g-2 mb-2">
                        <div class="col-5">
                            <input type="text" name="codigo_activo" class="form-control form-control-sm" placeholder="Código (MAQ-01)" required>
                        </div>
                        <div class="col-7">
                            <input type="text" name="nombre" class="form-control form-control-sm" placeholder="Nombre del equipo" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <select name="area" class="form-select form-select-sm">
                                <option value="Gimnasio">Gimnasio</option>
                                <option value="Box">Box</option>
                                <option value="Cardio">Cardio</option>
                                <option value="Peso Libre">Peso Libre</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <input type="text" name="marca_modelo" class="form-control form-control-sm" placeholder="Marca / Modelo">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark btn-sm w-100">Agregar Equipo</button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Registrar Mantenimiento</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/inventario/registrar_mantenimiento" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <select name="maquina_id" class="form-select form-select-sm" required>
                            <option value="">-- Selecciona equipo --</option>
                            <?php foreach ($maquinas as $m): ?>
                                <option value="<?= (int)$m['id'] ?>"><?= htmlspecialchars($m['codigo_activo'] . ' - ' . $m['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <select name="tipo" class="form-select form-select-sm">
                                <option value="preventivo">Preventivo</option>
                                <option value="correctivo">Correctivo</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <input type="number" step="0.01" name="costo" class="form-control form-control-sm" placeholder="Costo ($)">
                        </div>
                    </div>
                    <div class="mb-2">
                        <textarea name="descripcion" class="form-control form-control-sm" rows="2" placeholder="Detalle del mantenimiento" required></textarea>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="small text-muted">Fecha</label>
                            <input type="date" name="fecha_mantenimiento" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-6">
                            <label class="small text-muted">Próximo</label>
                            <input type="date" name="proximo_mantenimiento" class="form-control form-control-sm">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Guardar Mantenimiento</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Equipos Registrados</div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Equipo</th>
                            <th>Área</th>
                            <th>Próx. Mant.</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($maquinas)): ?>
                            <tr><td colspan="5" class="text-muted text-center py-3">Sin máquinas registradas.</td></tr>
                        <?php else: ?>
                            <?php foreach ($maquinas as $m): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($m['codigo_activo']) ?></td>
                                    <td><?= htmlspecialchars($m['nombre']) ?></td>
                                    <td><?= htmlspecialchars($m['area']) ?></td>
                                    <td><?= htmlspecialchars($m['proximo_mant'] ?? '-') ?></td>
                                    <td><span class="badge bg-success"><?= ucfirst($m['estado']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
