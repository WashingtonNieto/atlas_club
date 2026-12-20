<?php
require_once APP_PATH . '/models/Asistencia.php';

class AsistenciaController {
    private Asistencia $model;

    public function __construct() {
        requireRole(['Administrador', 'Recepcionista', 'Entrenador']);
        $this->model = new Asistencia();
    }

    public function escaner(): void {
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
}
