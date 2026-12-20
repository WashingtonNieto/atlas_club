<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow rounded-4 overflow-hidden mb-3">
            <div class="bg-dark text-white p-4 text-center">
                <span class="badge bg-warning text-dark mb-2">
                    <i class="bi bi-trophy-fill me-1"></i> Rango: <?= htmlspecialchars($afiliado['rango_nombre'] ?? 'Inicial') ?>
                </span>
                <h1 class="h4 fw-bold mb-0"><?= htmlspecialchars($afiliado['nombres'] . ' ' . $afiliado['apellidos']) ?></h1>
                <p class="small text-white-50 mb-0"><?= htmlspecialchars($afiliado['codigo_afiliado']) ?> &middot; Miembro desde <?= htmlspecialchars($afiliado['fecha_inscripcion']) ?></p>
            </div>

            <div class="card-body p-4">
                <div class="row text-center g-2 mb-4">
                    <div class="col-4">
                        <div class="p-2 bg-light rounded-3">
                            <div class="h4 fw-bold text-primary mb-0"><?= $entrenamientos ?></div>
                            <div class="small text-muted">Entrenos</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 bg-light rounded-3">
                            <div class="h4 fw-bold text-success mb-0"><?= (int)$afiliado['racha_actual'] ?></div>
                            <div class="small text-muted">Racha</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 bg-light rounded-3">
                            <div class="h4 fw-bold text-warning mb-0"><?= (int)$afiliado['puntos_totales'] ?></div>
                            <div class="small text-muted">Puntos</div>
                        </div>
                    </div>
                </div>

                <?php if ($siguienteRango): ?>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between small fw-semibold mb-1">
                            <span>Progreso a <?= htmlspecialchars($siguienteRango['nombre']) ?></span>
                            <span><?= $entrenamientos ?> / <?= (int)$siguienteRango['entrenamientos_requeridos'] ?> (<?= $progresoPct ?>%)</span>
                        </div>
                        <div class="progress" style="height: 12px;">
                            <div class="progress-bar bg-warning" style="width: <?= $progresoPct ?>%"></div>
                        </div>
                        <small class="text-muted">¡Te faltan <strong><?= $faltan ?></strong> entrenamientos para tu próximo rango y camiseta!</small>
                    </div>
                <?php endif; ?>

                <h2 class="h6 fw-bold mb-2"><i class="bi bi-clipboard2-check me-1 text-primary"></i> Rutinas Activas</h2>
                <?php if (empty($rutinas)): ?>
                    <p class="text-muted small mb-3">Aún no tienes rutinas asignadas.</p>
                <?php else: ?>
                    <?php foreach ($rutinas as $rut): ?>
                        <div class="border rounded-3 p-3 mb-2 bg-light">
                            <div class="fw-semibold"><?= htmlspecialchars($rut['nombre']) ?></div>
                            <small class="text-muted"><?= ucfirst($rut['nivel']) ?> &middot; <?= htmlspecialchars($rut['objetivo'] ?? 'General') ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <h2 class="h6 fw-bold mt-4 mb-2"><i class="bi bi-clock-history me-1 text-success"></i> Últimas Asistencias</h2>
                <?php if (empty($asistencias)): ?>
                    <p class="text-muted small mb-0">Sin asistencias registradas aún.</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush small">
                        <?php foreach ($asistencias as $asis): ?>
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <span><?= htmlspecialchars($asis['actividad_nombre']) ?> (+<?= (int)$asis['puntos_asistencia'] ?> pts)</span>
                                <span class="text-muted"><?= htmlspecialchars($asis['fecha_hora_ingreso']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <div class="d-grid gap-2 mt-4">
                    <a href="<?= BASE_URL ?>/afiliado/carnet/<?= (int)$afiliado['id'] ?>" class="btn btn-dark btn-sm">
                        <i class="bi bi-qr-code me-1"></i> Ver mi Carné QR
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
