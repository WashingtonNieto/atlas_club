<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-0">Panel Principal</h1>
        <p class="text-muted small mb-0">
            Sesión iniciada como <strong><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></strong>
            &middot; Rol: <span class="badge bg-dark"><?= htmlspecialchars($user['rol_nombre'], ENT_QUOTES, 'UTF-8') ?></span>
        </p>
    </div>
    <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-outline-danger btn-sm">
        <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión
    </a>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-shield-check text-success fs-3"></i>
                <h5 class="card-title mt-2">Autenticación Segura</h5>
                <p class="card-text text-muted small">
                    Sesión protegida con BCRYPT, regeneración de ID y tokens CSRF activos.
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-people text-primary fs-3"></i>
                <h5 class="card-title mt-2">Control de Roles (RBAC)</h5>
                <p class="card-text text-muted small">
                    Tu perfil actual tiene acceso habilitado para: <strong><?= htmlspecialchars($user['rol_nombre'], ENT_QUOTES, 'UTF-8') ?></strong>.
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-phone text-warning fs-3"></i>
                <h5 class="card-title mt-2">Siguiente Fase</h5>
                <p class="card-text text-muted small">
                    Fase 4: CRUD de Afiliados (con QR único), Entrenadores, Servicios, Planes y Mensualidades.
                </p>
            </div>
        </div>
    </div>

    <div class="mb-4 d-flex gap-2 flex-wrap">
        <?php if (in_array($user['rol_nombre'], ['Administrador', 'Recepcionista'], true)): ?>
            <a href="<?= BASE_URL ?>/afiliado/index" class="btn btn-dark">
                <i class="bi bi-people-fill me-1"></i> Gestionar Afiliados
            </a>
            <a href="<?= BASE_URL ?>/afiliado/crear" class="btn btn-outline-dark">
                <i class="bi bi-person-plus-fill me-1"></i> Nuevo Afiliado
            </a>
        <?php endif; ?>
    </div>

</div>
