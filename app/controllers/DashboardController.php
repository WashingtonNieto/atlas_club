<?php
// app/controllers/DashboardController.php

class DashboardController {

    private $dashboardModel;

    public function __construct() {
        if (file_exists(APP_PATH . '/models/DashboardModel.php')) {
            require_once APP_PATH . '/models/DashboardModel.php';
            $this->dashboardModel = new DashboardModel();
        }
    }

    public function index() {
        // Asegurar que el usuario haya iniciado sesión
        if (!isLoggedIn()) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }

        $rol = strtolower($_SESSION['user']['rol_nombre'] ?? 'afiliado');
        $userId = (int)($_SESSION['user']['id'] ?? 0);

        $data = [
            'pageTitle' => 'Panel Principal'
        ];

        if (in_array($rol, ['admin', 'administrador', 'superadmin', 'recepcion', 'recepcionista', 'entrenador'])) {
            // Pantalla operativa de recepción (sin ingresos a la vista)
            $data['esAdmin'] = true;
            $data['pageTitle'] = 'Recepción · Atlas Performance Club';
            $data['asistenciasHoyDetalle'] = $this->dashboardModel ? $this->dashboardModel->getAsistenciasHoyDetalle() : [];
            $data['entrenadoresHoy'] = $this->dashboardModel ? $this->dashboardModel->getEntrenadoresHoy() : [];
            $data['qrDiario'] = $this->dashboardModel ? $this->dashboardModel->getQrDiarioHoy($userId) : null;
        } else {
            // Datos exclusivos del afiliado autenticado
            $data['esAdmin'] = false;
            $data['miRango'] = $this->dashboardModel ? $this->dashboardModel->getRangoPorUsuario($userId) : 'Madera';
            $data['misPuntos'] = $this->dashboardModel ? $this->dashboardModel->getPuntosPorUsuario($userId) : 0;
            $data['misAsistenciasMes'] = $this->dashboardModel ? $this->dashboardModel->getAsistenciasMesUsuario($userId) : 0;
            $data['diasRestantes'] = $this->dashboardModel ? $this->dashboardModel->getDiasRestantesPlan($userId) : 0;
            $data['chartAsistencias'] = $this->dashboardModel ? $this->dashboardModel->getAsistenciasUltimos7DiasUsuario($userId) : [];
        }

        extract($data);

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/dashboard/index.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    /**
     * Dashboard privado con datos financieros, afiliados activos y reportes.
     * Solo accesible para Administrador.
     */
    public function financiero() {
        if (!isLoggedIn()) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }

        requireRole(['Administrador']);

        $data = [
            'pageTitle'        => 'Dashboard Financiero',
            'afiliadosActivos' => $this->dashboardModel ? $this->dashboardModel->getAfiliadosActivos() : 0,
            'asistenciasHoy'   => $this->dashboardModel ? $this->dashboardModel->getAsistenciasHoy() : 0,
            'ingresosMes'      => $this->dashboardModel ? $this->dashboardModel->getIngresosMes() : 0,
            'porVencer'        => $this->dashboardModel ? $this->dashboardModel->getPorVencer7Dias() : 0,
            'chartAsistencias' => $this->dashboardModel ? $this->dashboardModel->getAsistenciasUltimos7Dias() : [],
        ];

        extract($data);

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/dashboard/financiero.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }
}
