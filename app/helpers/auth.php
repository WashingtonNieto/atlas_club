<?php
function isLoggedIn(): bool {
    return isset($_SESSION['user']) && is_array($_SESSION['user']);
}

function currentUser(): ?array {
    return $_SESSION['user'] ?? null;
}

function requireAuth(): void {
    if (!isLoggedIn()) {
        $_SESSION['flash_error'] = 'Debes iniciar sesión para acceder a esta sección.';
        header('Location: ' . BASE_URL . '/auth/login');
        exit;
    }
}

/**
 * Verifica que el usuario autenticado tenga uno de los roles permitidos.
 * Ejemplo: requireRole(['Administrador', 'Recepcionista']);
 */
function requireRole(array $allowedRoles): void {
    requireAuth();
    $userRole = $_SESSION['user']['rol_nombre'] ?? '';
    if (!in_array($userRole, $allowedRoles, true)) {
        http_response_code(403);
        $pageTitle = 'Acceso denegado';
        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/auth/forbidden.php';
        require_once APP_PATH . '/views/layouts/footer.php';
        exit;
    }
}
