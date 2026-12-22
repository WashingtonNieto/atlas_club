<?php
require_once APP_PATH . '/models/Asistencia.php';

class AsistenciaController {
    private Asistencia $model;

    public function __construct() {
        requireRole(['Administrador', 'Recepcionista', 'Entrenador', 'Afiliado']);
        $this->model = new Asistencia();
    }

    public function escaner(): void {
        requireRole(['Administrador', 'Recepcionista', 'Entrenador']);

        $actividades = $this->model->getActividades();
        $ultimas = $this->model->getUltimasAsistencias(8);
        $pageTitle = 'Control de Acceso QR';

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/asistencias/escaner.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    public function registrar(): void {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'msg' => 'Método no permitido.']);
            return;
        }

        $payload = json_decode(file_get_contents('php://input'), true) ?? [];
        $qrToken = trim($payload['qr_token'] ?? '');
        $actividadId = (int)($payload['actividad_id'] ?? 1);

        if ($qrToken === '') {
            echo json_encode(['ok' => false, 'msg' => 'Token QR vacío.']);
            return;
        }

        $resultado = $this->model->registrarPorQr($qrToken, $actividadId, currentUser()['id'] ?? null);
        echo json_encode($resultado);
    }

    /**
     * Vista para el Administrador/Staff: muestra el QR único del día.
     */
    public function qrDiario(): void {
        requireRole(['Administrador', 'Recepcionista', 'Entrenador']);

        $userId = (int)(currentUser()['id'] ?? 0);
        $actividadId = (int)($_GET['actividad_id'] ?? 1);

        $actividades = $this->model->getActividades();
        $qr = $this->model->obtenerOGenerarQrDiario($userId, $actividadId);
        $pageTitle = 'QR Diario de Asistencia';

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/asistencias/qr_diario.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    /**
     * Vista para el Afiliado: abre la cámara para escanear el QR diario del club.
     */
    public function escanearDiario(): void {
        $pageTitle = 'Registrar Asistencia con QR';

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/asistencias/escanear_diario.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    /**
     * Endpoint JSON (POST) que procesa el escaneo del QR diario por parte del afiliado.
     */
    public function registrarPorQrDiario(): void {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'msg' => 'Método no permitido.']);
            return;
        }

        $payload = json_decode(file_get_contents('php://input'), true) ?? [];
        $token = trim($payload['token'] ?? '');
        $userId = (int)(currentUser()['id'] ?? 0);

        if ($token === '') {
            echo json_encode(['ok' => false, 'msg' => 'Token QR vacío.']);
            return;
        }

        if ($userId <= 0) {
            http_response_code(401);
            echo json_encode(['ok' => false, 'msg' => 'Sesión no válida. Inicia sesión nuevamente.']);
            return;
        }

        $resultado = $this->model->registrarAsistenciaPorQrDiario($userId, $token);
        echo json_encode($resultado);
    }
}
