<!-- Banner Hero Carrusel (1 Video + 3 Fotos) - Atlas Performance Club -->
<div id="atlasHeroCarousel" class="carousel slide carousel-fade rounded-4 overflow-hidden shadow mb-4" data-bs-ride="carousel" data-bs-interval="6000">
    <!-- Indicadores (4 slides: 0 a 3) -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#atlasHeroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#atlasHeroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#atlasHeroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        <button type="button" data-bs-target="#atlasHeroCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
    </div>

    <div class="carousel-inner">
        <!-- Slide 1: Video MP4 -->
        <div class="carousel-item active position-relative" style="height: 430px; background-color: #111827;" data-bs-interval="10000">
            <video class="d-block w-100 h-100 object-fit-cover"
                   autoplay
                   muted
                   loop
                   playsinline
                   poster="<?= BASE_URL ?>/img/banner/banner1.jpg">
                <source src="<?= BASE_URL ?>/img/banner/video.mp4" type="video/mp4">
                Tu navegador no soporta la reproducción de video.
            </video>
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                 style="background: linear-gradient(90deg, rgba(17,24,39,0.88) 0%, rgba(17,24,39,0.45) 60%, rgba(17,24,39,0.2) 100%);">
                <div class="container px-4 px-md-5 text-white">
                    <span class="badge bg-warning text-dark fw-semibold mb-2">
                        <i class="bi bi-trophy-fill me-1"></i> <?= APP_NAME ?>
                    </span>
                    <h1 class="display-5 fw-bold mb-2">Supera tus límites.<br>Sube de nivel.</h1>
                    <p class="lead text-white-50 mb-4 col-lg-7">
                        Gimnasio, Box, entrenamiento personalizado y un sistema de rangos, retos y reconocimientos diseñado para tu evolución.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <?php if (isLoggedIn()): ?>
                            <a href="<?= BASE_URL ?>/dashboard/index" class="btn btn-warning fw-semibold px-4">
                                <i class="bi bi-speedometer2 me-1"></i> Ir a mi Panel
                            </a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/auth/login" class="btn btn-warning fw-semibold px-4">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar sesión
                            </a>
                            <a href="<?= BASE_URL ?>/auth/register" class="btn btn-outline-light px-4">
                                Registrarme
                            </a>
                        <?php endif; ?>
                        <a href="https://www.instagram.com/atlas.pclub/" target="_blank" rel="noopener" class="btn btn-outline-light px-3">
                            <i class="bi bi-instagram me-1"></i> @atlas.pclub
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2: Foto 1 -->
        <div class="carousel-item position-relative" style="height: 430px; background-color: #111827;">
            <img src="<?= BASE_URL ?>/img/banner/banner3.jpg"
                 class="d-block w-100 h-100 object-fit-cover"
                 alt="Atlas Performance Club - Entrenamiento"
                 onerror="this.style.display='none';">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                 style="background: linear-gradient(90deg, rgba(17,24,39,0.88) 0%, rgba(17,24,39,0.45) 60%, rgba(17,24,39,0.2) 100%);">
                <div class="container px-4 px-md-5 text-white">
                    <span class="badge bg-warning text-dark fw-semibold mb-2">
                        <i class="bi bi-lightning-charge-fill me-1"></i> Alto Rendimiento
                    </span>
                    <h2 class="display-5 fw-bold mb-2">Entrena con propósito.<br>Mide tu progreso.</h2>
                    <p class="lead text-white-50 mb-4 col-lg-7">
                        Accede con tu código QR desde el celular y lleva el control real de tus rutinas, asistencias y metas.
                    </p>
                    <a href="<?= BASE_URL ?>/auth/register" class="btn btn-warning fw-semibold px-4">
                        <i class="bi bi-person-plus me-1"></i> Únete al Club
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide 3: Foto 2 -->
        <div class="carousel-item position-relative" style="height: 430px; background-color: #1f2937;">
            <img src="<?= BASE_URL ?>/img/banner/banner2.jpg"
                 class="d-block w-100 h-100 object-fit-cover"
                 alt="Atlas Performance Club - Box y Funcional"
                 onerror="this.style.display='none';">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                 style="background: linear-gradient(90deg, rgba(17,24,39,0.88) 0%, rgba(17,24,39,0.4) 65%, rgba(17,24,39,0.2) 100%);">
                <div class="container px-4 px-md-5 text-white">
                    <span class="badge bg-primary mb-2">Comunidad &amp; Competencia</span>
                    <h2 class="display-5 fw-bold mb-2">Entrena en el Box.<br>Compite en equipo.</h2>
                    <p class="lead text-white-50 mb-4 col-lg-7">
                        Participa en retos mensuales, suma puntos en cada asistencia QR y escala desde Madera hasta Leyenda.
                    </p>
                    <a href="https://www.instagram.com/atlas.pclub/" target="_blank" rel="noopener" class="btn btn-warning fw-semibold px-4">
                        <i class="bi bi-instagram me-1"></i> Ver fotos en Instagram
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide 4: Foto 3 -->
        <div class="carousel-item position-relative" style="height: 430px; background-color: #0f172a;">
            <img src="<?= BASE_URL ?>/img/banner/banner1.jpg"
                 class="d-block w-100 h-100 object-fit-cover"
                 alt="Atlas Performance Club - Rangos y Camisetas"
                 onerror="this.style.display='none';">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                 style="background: linear-gradient(90deg, rgba(17,24,39,0.88) 0%, rgba(17,24,39,0.4) 65%, rgba(17,24,39,0.2) 100%);">
                <div class="container px-4 px-md-5 text-white">
                    <span class="badge bg-success mb-2">Gamificación Real</span>
                    <h2 class="display-5 fw-bold mb-2">Cada entrenamiento<br>cuenta.</h2>
                    <p class="lead text-white-50 mb-4 col-lg-7">
                        Consulta tus rutinas, tu racha semanal y reclama tu camiseta oficial al alcanzar cada nuevo rango deportivo.
                    </p>
                    <a href="<?= BASE_URL ?>/gamificacion/index" class="btn btn-outline-light px-4">
                        <i class="bi bi-trophy me-1"></i> Ver Escalafón
                    </a>
                </div>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#atlasHeroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#atlasHeroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>



<!-- Tarjetas de pilares del club -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-qr-code-scan text-primary fs-3"></i>
                <h3 class="h5 fw-bold mt-2">Acceso Rápido con QR</h3>
                <p class="text-muted small mb-0">
                    Registra tu ingreso desde celular, tablet o recepción y suma puntos automáticamente en cada sesión.
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-clipboard2-pulse text-success fs-3"></i>
                <h3 class="h5 fw-bold mt-2">Rutinas y Seguimiento</h3>
                <p class="text-muted small mb-0">
                    Planes personalizados de Gimnasio, Box y entrenamiento 1 a 1 con control de tu evolución real.
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-award-fill text-warning fs-3"></i>
                <h3 class="h5 fw-bold mt-2">Rangos, Medallas y Retos</h3>
                <p class="text-muted small mb-0">
                    Desbloquea los niveles Madera, Plata, Oro, Platino, Diamante y Leyenda con camisetas de reconocimiento.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Barra discreta de estado técnico -->
<div class="card border-0 shadow-sm">
    <div class="card-body py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small">
        <span class="text-muted">Estado de la plataforma (v<?= APP_VERSION ?>)</span>
        <div class="d-flex flex-wrap gap-2">
            <span class="badge <?= $dbStatus ? 'bg-success' : 'bg-danger' ?> rounded-pill">
                BD: <?= $dbStatus ? 'Conectado' : 'Error' ?>
            </span>
            <span class="badge bg-primary rounded-pill"><?= $totalRangos ?> rangos</span>
            <span id="sw-status" class="badge bg-secondary rounded-pill">Verificando PWA...</span>
        </div>
    </div>
</div>