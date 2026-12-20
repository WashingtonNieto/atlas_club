<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 text-center">
                <i class="bi bi-shield-check display-4 <?= $dbStatus ? 'text-success' : 'text-danger' ?>"></i>
                <h1 class="h3 mt-3 fw-bold">Entorno Base MVC + PWA Operativo</h1>
                <p class="text-muted mb-4">
                    Verificación técnica de la <strong>Fase 2</strong> para <?= APP_NAME ?> (v<?= APP_VERSION ?>).
                </p>

                <div class="list-group text-start mb-3">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Conexión PDO a MySQL (<code><?= DB_NAME ?></code>)</span>
                        <span class="badge <?= $dbStatus ? 'bg-success' : 'bg-danger' ?> rounded-pill">
                            <?= $dbStatus ? 'Conectado' : 'Error' ?>
                        </span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Rangos deportivos cargados en BD</span>
                        <span class="badge bg-primary rounded-pill"><?= $totalRangos ?> niveles</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Estado del Service Worker (PWA)</span>
                        <span id="sw-status" class="badge bg-secondary rounded-pill">Verificando...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
