<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(($pageTitle ?? 'Inicio') . ' | ' . APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- PWA Meta Tags -->
    <link rel="manifest" href="<?= BASE_URL ?>/manifest.json?v=3">
    <meta name="theme-color" content="#111827">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Atlas Club">

    <!-- Bootstrap 5.3 + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/css/app.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>">
            <i class="bi bi-trophy-fill text-warning me-2"></i><?= APP_NAME ?>
        </a>
        <div class="ms-auto d-flex align-items-center gap-2">
            <?php if (isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>/dashboard/index" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-speedometer2 me-1"></i> Panel
                </a>
                <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-sm btn-warning">
                    <i class="bi bi-box-arrow-right"></i> Salir
                </a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/auth/login" class="btn btn-sm btn-outline-light">Iniciar sesión</a>
                <a href="<?= BASE_URL ?>/auth/register" class="btn btn-sm btn-warning">Registrarse</a>
            <?php endif; ?>
            <button id="btnInstallPwa" type="button" class="btn btn-sm btn-outline-warning d-none">
                <i class="bi bi-download me-1"></i> Instalar App
            </button>            
        </div>
    </div>
</nav>

<main class="container my-4 flex-grow-1">
    