<?php
$mapaDias = [1 => 'Lun', 2 => 'Mar', 3 => 'Mié', 4 => 'Jue', 5 => 'Vie', 6 => 'Sáb', 7 => 'Dom'];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h1 class="h4 fw-bold mb-0">Entrenadores</h1>
        <small class="text-muted">Gestiona los entrenadores y sus días de disponibilidad.</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/entrenador/crear" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Nuevo Entrenador
        </a>
        <a href="<?= BASE_URL ?>/dashboard/index" class="btn btn-outline-secondary btn-sm">
            Volver al Panel
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Documento</th>
                        <th>Nombre</th>
                        <th>Especialidad</th>
                        <th>Horario</th>
                        <th>Días</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($entrenadores)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No hay entrenadores registrados.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($entrenadores as $e): ?>
                            <?php
                            $diasTexto = [];
                            foreach (explode(',', $e['dias_disponibles'] ?? '') as $d) {
                                $num = (int)trim($d);
                                if (isset($mapaDias[$num])) {
                                    $diasTexto[] = $mapaDias[$num];
                                }
                            }
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($e['documento_numero']) ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars(trim($e['nombres'] . ' ' . $e['apellidos'])) ?></td>
                                <td><?= htmlspecialchars($e['especialidades'] ?? 'General') ?></td>
                                <td><?= htmlspecialchars($e['horario_base'] ?? '-') ?></td>
                                <td><small><?= htmlspecialchars(implode(', ', $diasTexto) ?: '-') ?></small></td>
                                <td>
                                    <span class="badge <?= ($e['estado'] ?? '') === 'activo' ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= ucfirst($e['estado'] ?? 'inactivo') ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="<?= BASE_URL ?>/entrenador/editar/<?= (int)$e['id'] ?>" class="btn btn-outline-dark btn-sm">
                                        <i class="bi bi-pencil me-1"></i> Editar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
