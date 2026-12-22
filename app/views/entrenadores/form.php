<?php
$isEdit = isset($entrenador);
$diasSeleccionados = $isEdit && !empty($entrenador['dias_disponibles'])
    ? array_map('trim', explode(',', $entrenador['dias_disponibles']))
    : [];

$opcionesEspecialidad = [
    'Pesas / Musculación',
    'Entrenamiento Funcional',
    'Cardio / HIIT',
    'CrossFit',
    'Spinning / Ciclismo',
    'Yoga / Pilates',
    'Boxeo / Artes Marciales',
    'Rehabilitación / Movilidad',
    'Preparación Física',
    'General',
];

$opcionesHorario = [
    '05:00 - 11:00',
    '06:00 - 12:00',
    '07:00 - 13:00',
    '08:00 - 14:00',
    '12:00 - 18:00',
    '14:00 - 20:00',
    '15:00 - 21:00',
    '16:00 - 22:00',
    '06:00 - 14:00',
    '14:00 - 22:00',
    '06:00 - 20:00 (Jornada completa)',
];
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 fw-bold mb-0"><?= $isEdit ? 'Editar Entrenador' : 'Registrar Nuevo Entrenador' ?></h1>
            <a href="<?= BASE_URL ?>/entrenador/index" class="btn btn-outline-secondary btn-sm">Volver</a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="<?= $isEdit ? BASE_URL . '/entrenador/editar/' . (int)$entrenador['id'] : BASE_URL . '/entrenador/crear' ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Número de documento *</label>
                            <input type="text" name="documento_numero" class="form-control"
                                   value="<?= htmlspecialchars($entrenador['documento_numero'] ?? '') ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Nombres *</label>
                            <input type="text" name="nombres" class="form-control"
                                   value="<?= htmlspecialchars($entrenador['nombres'] ?? '') ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Apellidos *</label>
                            <input type="text" name="apellidos" class="form-control"
                                   value="<?= htmlspecialchars($entrenador['apellidos'] ?? '') ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Teléfono / WhatsApp</label>
                            <input type="text" name="telefono" class="form-control"
                                   value="<?= htmlspecialchars($entrenador['telefono'] ?? '') ?>">
                        </div>

                        <div class="col-md-4">
                            <label for="especialidades" class="form-label">Especialidad *</label>
                            <select name="especialidades" id="especialidades" class="form-select" required>
                                <option value="">-- Seleccionar especialidad --</option>
                                <?php foreach ($opcionesEspecialidad as $esp): ?>
                                    <option value="<?= htmlspecialchars($esp) ?>"
                                        <?= ($entrenador['especialidades'] ?? '') === $esp ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($esp) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="horario_base" class="form-label">Horario base *</label>
                            <select name="horario_base" id="horario_base" class="form-select" required>
                                <option value="">-- Seleccionar horario --</option>
                                <?php foreach ($opcionesHorario as $hor): ?>
                                    <option value="<?= htmlspecialchars($hor) ?>"
                                        <?= ($entrenador['horario_base'] ?? '') === $hor ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($hor) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Estado</label>
                            <select name="estado" class="form-select">
                                <option value="activo" <?= ($entrenador['estado'] ?? 'activo') === 'activo' ? 'selected' : '' ?>>Activo</option>
                                <option value="inactivo" <?= ($entrenador['estado'] ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label d-block">Días disponibles *</label>
                            <div class="d-flex flex-wrap gap-3 pt-1">
                                <?php
                                $diasSemana = [1 => 'Lun', 2 => 'Mar', 3 => 'Mié', 4 => 'Jue', 5 => 'Vie', 6 => 'Sáb', 7 => 'Dom'];
                                foreach ($diasSemana as $num => $texto):
                                    $checked = in_array((string)$num, $diasSeleccionados, true) ? 'checked' : '';
                                ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="dias[]" value="<?= $num ?>" id="dia_<?= $num ?>" <?= $checked ?>>
                                        <label class="form-check-label" for="dia_<?= $num ?>"><?= $texto ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-dark px-4">
                            <i class="bi bi-save me-1"></i> <?= $isEdit ? 'Guardar cambios' : 'Guardar Entrenador' ?>
                        </button>
                        <a href="<?= BASE_URL ?>/entrenador/index" class="btn btn-light border">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>