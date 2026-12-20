<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 fw-bold mb-0">
            <i class="bi bi-credit-card-2-front me-2 text-success"></i>Membresías y Pagos
        </h1>
        <p class="text-muted small mb-0">
            Afiliado: <strong><?= htmlspecialchars($afiliado['nombres'] . ' ' . $afiliado['apellidos']) ?></strong>
            (<?= htmlspecialchars($afiliado['codigo_afiliado']) ?>)
        </p>
    </div>
    <a href="<?= BASE_URL ?>/afiliado/index" class="btn btn-outline-secondary btn-sm">Volver a Afiliados</a>
</div>

<div class="row g-4">
    <!-- Formulario -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white fw-semibold">Asignar Nuevo Plan / Pago</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/membresia/asignar/<?= (int)$afiliado['id'] ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Plan comercial *</label>
                        <select name="plan_id" id="plan_id" class="form-select" required>
                            <option value="">-- Selecciona un plan --</option>
                            <?php foreach ($planes as $p): ?>
                                <option value="<?= (int)$p['id'] ?>" data-precio="<?= (float)$p['precio'] ?>">
                                    <?= htmlspecialchars($p['nombre']) ?> — $<?= number_format((float)$p['precio'], 0, ',', '.') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Fecha de inicio *</label>
                            <input type="date" name="fecha_inicio" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Monto pagado *</label>
                            <input type="number" step="0.01" name="monto" id="monto" class="form-control" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Método de pago *</label>
                            <select name="metodo_pago" class="form-select" required>
                                <option value="efectivo">Efectivo</option>
                                <option value="transferencia">Transferencia</option>
                                <option value="nequi_daviplata">Nequi / Daviplata</option>
                                <option value="tarjeta">Tarjeta</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">N° Comprobante</label>
                            <input type="text" name="referencia_comprobante" class="form-control" placeholder="Opcional">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea name="observaciones" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success fw-semibold">
                            <i class="bi bi-check2-circle me-1"></i> Registrar Membresía y Pago
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Historial -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Historial de Membresías</div>
            <div class="card-body">
                <?php if (empty($historial)): ?>
                    <p class="text-muted small mb-0">Este afiliado aún no tiene membresías registradas.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Plan</th>
                                    <th>Vigencia</th>
                                    <th>Pago</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($historial as $h): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?= htmlspecialchars($h['plan_nombre']) ?></div>
                                            <?php if ($h['tipo_duracion'] === 'sesiones'): ?>
                                                <small class="text-muted">Sesiones rest.: <?= (int)$h['sesiones_restantes'] ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="small">
                                            <?= htmlspecialchars($h['fecha_inicio']) ?> &rarr; <strong><?= htmlspecialchars($h['fecha_vencimiento']) ?></strong>
                                        </td>
                                        <td class="small">
                                            $<?= number_format((float)$h['monto'], 0, ',', '.') ?><br>
                                            <span class="text-muted"><?= ucfirst($h['metodo_pago']) ?></span>
                                        </td>
                                        <td>
                                            <span class="badge <?= $h['estado'] === 'activa' ? 'bg-success' : 'bg-secondary' ?>">
                                                <?= ucfirst($h['estado']) ?>
                                            </span>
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

<script>
document.getElementById('plan_id')?.addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const precio = selected.getAttribute('data-precio');
    if (precio) {
        document.getElementById('monto').value = precio;
    }
});
</script>
