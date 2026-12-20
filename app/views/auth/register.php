<div class="row justify-content-center align-items-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-person-plus-fill text-primary display-5"></i>
                    <h1 class="h4 fw-bold mt-2 mb-0">Crear cuenta de Afiliado</h1>
                    <p class="text-muted small">Únete a la comunidad <?= APP_NAME ?></p>
                </div>

                <form action="<?= BASE_URL ?>/auth/register" method="POST" autocomplete="off">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña (mínimo 8 caracteres)</label>
                        <input type="password" class="form-control" id="password" name="password" minlength="8" required>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirm" class="form-label">Confirmar contraseña</label>
                        <input type="password" class="form-control" id="password_confirm" name="password_confirm" minlength="8" required>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary fw-semibold">
                            <i class="bi bi-check-circle me-1"></i> Registrarme
                        </button>
                    </div>
                </form>

                <hr class="my-4">
                <div class="text-center small">
                    ¿Ya tienes cuenta?
                    <a href="<?= BASE_URL ?>/auth/login" class="text-decoration-none fw-semibold">Inicia sesión</a>
                </div>
            </div>
        </div>
    </div>
</div>
