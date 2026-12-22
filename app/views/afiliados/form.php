<?php $isEdit = isset($afiliado); ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 fw-bold mb-0"><?= $isEdit ? 'Editar Afiliado' : 'Registrar Nuevo Afiliado' ?></h1>
            <a href="<?= BASE_URL ?>/afiliado/index" class="btn btn-outline-secondary btn-sm">Volver</a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="<?= $isEdit ? BASE_URL . '/afiliado/editar/' . (int)$afiliado['id'] : BASE_URL . '/afiliado/crear' ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Tipo doc.</label>
                            <select name="documento_tipo" class="form-select">
                                <?php foreach (['CC', 'TI', 'CE', 'PAS'] as $tipo): ?>
                                    <option value="<?= $tipo ?>" <?= ($afiliado['documento_tipo'] ?? 'CC') === $tipo ? 'selected' : '' ?>><?= $tipo ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Número de documento *</label>
                            <input type="text" name="documento_numero" class="form-control" value="<?= htmlspecialchars($afiliado['documento_numero'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Estado</label>
                            <select name="estado" class="form-select">
                                <?php foreach (['activo', 'inactivo', 'suspendido'] as $est): ?>
                                    <option value="<?= $est ?>" <?= ($afiliado['estado'] ?? 'activo') === $est ? 'selected' : '' ?>><?= ucfirst($est) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nombres *</label>
                            <input type="text" name="nombres" class="form-control" value="<?= htmlspecialchars($afiliado['nombres'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Apellidos *</label>
                            <input type="text" name="apellidos" class="form-control" value="<?= htmlspecialchars($afiliado['apellidos'] ?? '') ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Fecha de nacimiento</label>
                            <input type="date" name="fecha_nacimiento" class="form-control" value="<?= htmlspecialchars($afiliado['fecha_nacimiento'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Teléfono / WhatsApp</label>
                            <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($afiliado['telefono'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Meta semanal (días)</label>
                            <input type="number" name="meta_semanal_dias" class="form-control" min="1" max="7" value="<?= (int)($afiliado['meta_semanal_dias'] ?? 4) ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Contacto de emergencia</label>
                            <input type="text" name="contacto_emergencia" class="form-control" value="<?= htmlspecialchars($afiliado['contacto_emergencia'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono de emergencia</label>
                            <input type="text" name="telefono_emergencia" class="form-control" value="<?= htmlspecialchars($afiliado['telefono_emergencia'] ?? '') ?>">
                        </div>

                        <!-- Nuevo campo: Vinculación con la cuenta de usuario -->
                        <div class="col-12">
                            <label for="usuario_id" class="form-label">Cuenta de usuario vinculada</label>
                            <select name="usuario_id" id="usuario_id" class="form-select">
                                <option value="">-- Sin vincular --</option>
                                <?php foreach (($usuariosDisponibles ?? []) as $u): ?>
                                    <option value="<?= (int)$u['id'] ?>"
                                        <?= (isset($afiliado['usuario_id']) && (int)$afiliado['usuario_id'] === (int)$u['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($u['email']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">
                                Permite que el afiliado inicie sesión, vea sus puntos y registre su asistencia escaneando el QR diario.
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-dark px-4">
                            <i class="bi bi-save me-1"></i> <?= $isEdit ? 'Guardar cambios' : 'Registrar Afiliado' ?>
                        </button>
                        <a href="<?= BASE_URL ?>/afiliado/index" class="btn btn-light border">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>