<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-0"><i class="bi bi-people-fill me-2 text-primary"></i>Afiliados</h1>
        <p class="text-muted small mb-0">Gestión de miembros, estado de membresía y códigos QR únicos.</p>
    </div>
    
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/afiliado/crear" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Nuevo Afiliado
        </a>
        <a href="<?= BASE_URL ?>/dashboard/index" class="btn btn-outline-secondary btn-sm">
            Volver al Panel
        </a>
    </div>

</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="tablaAfiliados">
                <thead class="table-dark">
                    <tr>
                        <th>Código</th>
                        <th>Afiliado</th>
                        <th>Documento</th>
                        <th>Teléfono</th>
                        <th>Membresía</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($afiliados as $a): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($a['codigo_afiliado']) ?></td>
                            <td><?= htmlspecialchars($a['nombres'] . ' ' . $a['apellidos']) ?></td>
                            <td><?= htmlspecialchars($a['documento_tipo'] . ' ' . $a['documento_numero']) ?></td>
                            <td><?= htmlspecialchars($a['telefono'] ?? '-') ?></td>
                            <td>
                                <?php if (!empty($a['vencimiento_membresia'])): ?>
                                    <span class="badge <?= $a['estado_membresia'] === 'activa' ? 'bg-success' : 'bg-danger' ?>">
                                        <?= ucfirst($a['estado_membresia']) ?> (<?= htmlspecialchars($a['vencimiento_membresia']) ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Sin plan</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $badgeClass = match ($a['estado']) {
                                    'activo'     => 'bg-success',
                                    'suspendido' => 'bg-warning text-dark',
                                    default      => 'bg-secondary',
                                };
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= ucfirst($a['estado']) ?></span>
                            </td>
                            <td class="text-end">
                                <a href="<?= BASE_URL ?>/afiliado/carnet/<?= (int)$a['id'] ?>" class="btn btn-sm btn-outline-dark" title="Ver Carné QR">
                                    <i class="bi bi-qr-code"></i>
                                </a>
                                <a href="<?= BASE_URL ?>/membresia/asignar/<?= (int)$a['id'] ?>" class="btn btn-sm btn-outline-success" title="Asignar Plan / Pago">
                                    <i class="bi bi-credit-card"></i>
                                </a>
                                <a href="<?= BASE_URL ?>/afiliado/editar/<?= (int)$a['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
