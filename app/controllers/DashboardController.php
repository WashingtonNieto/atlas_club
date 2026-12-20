<?php
class DashboardController {
    public function index(): void {
        requireAuth();
        $user = currentUser();
        $pageTitle = 'Panel Principal';

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/dashboard/index.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }
}
