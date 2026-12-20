<?php
class HomeController {
    public function index(): void {
        $dbStatus = false;
        $totalRangos = 0;

        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->query('SELECT COUNT(*) AS total FROM rangos');
            $row = $stmt->fetch();
            $totalRangos = (int)($row['total'] ?? 0);
            $dbStatus = true;
        } catch (Throwable $e) {
            $dbStatus = false;
        }

        $pageTitle = 'Inicio';
        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/home/index.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }
}
