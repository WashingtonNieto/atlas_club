<div class="row justify-content-center align-items-center py-4">
    <div class="col-md-5 col-lg-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-trophy-fill text-warning display-5"></i>
                    <h1 class="h4 fw-bold mt-2 mb-0"><?= APP_NAME ?></h1>
                    <p class="text-muted small">Inicia sesión en tu cuenta</p>
                </div>

                <form action="<?= BASE_URL ?>/auth/login" method="POST" autocomplete="off">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-dark fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Ingresar
                        </button>
                    </div>
                </form>

                <hr class="my-4">
                <div class="text-center small">
                    ¿Aún no tienes cuenta?
                    <a href="<?= BASE_URL ?>/auth/register" class="text-decoration-none fw-semibold">Regístrate aquí</a>
                </div>
            </div>
        </div>
    </div>
</div>
