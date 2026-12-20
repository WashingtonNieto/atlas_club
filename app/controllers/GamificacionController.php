<?php
require_once APP_PATH . '/models/Gamificacion.php';
require_once APP_PATH . '/models/Afiliado.php';

class GamificacionController {
    private Gamificacion $model;
    private Afiliado $afiliadoModel;

    public function __construct() {
        requireAuth();
        $this->model = new Gamificacion();
        $this->afiliadoModel = new Afiliado();
    }

    public function index(): void {
        $rangos = $this->model->getRangos();
        $logros = $this->model->getLogros();
        $retos = $this->model->getRetos();
        $rankingConstancia = $this->model->getRankingConstancia(10);
        $rankingPuntos = $this->model->getRankingPuntos(10);
        $afiliados = $this->afiliadoModel->all();
        $pageTitle = 'Gamificación y Rankings';

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/gamificacion/index.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    public function crear_reto(): void {
        requireRole(['Administrador', 'Entrenador']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['csrf_token'] ?? null)) {
            $this->model->crearReto([
                'nombre'           => trim($_POST['nombre'] ?? ''),
                'tipo'             => $_POST['tipo'] ?? 'mensual',
                'descripcion'      => trim($_POST['descripcion'] ?? ''),
                'fecha_inicio'     => $_POST['fecha_inicio'] ?? date('Y-m-d'),
                'fecha_fin'        => $_POST['fecha_fin'] ?? date('Y-m-d', strtotime('+30 days')),
                'meta_descripcion' => trim($_POST['meta_descripcion'] ?? ''),
                'puntos_premio'    => $_POST['puntos_premio'] ?? 100,
                'estado'           => 'activo',
            ]);
            $_SESSION['flash_success'] = 'Reto deportivo creado correctamente.';
        }
        header('Location: ' . BASE_URL . '/gamificacion/index');
        exit;
    }

    public function otorgar_logro(): void {
        requireRole(['Administrador', 'Entrenador']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['csrf_token'] ?? null)) {
            $res = $this->model->otorgarLogro(
                (int)($_POST['afiliado_id'] ?? 0),
                (int)($_POST['logro_id'] ?? 0),
                trim($_POST['motivo'] ?? '')
            );
            $_SESSION[$res['ok'] ? 'flash_success' : 'flash_error'] = $res['msg'];
        }
        header('Location: ' . BASE_URL . '/gamificacion/index');
        exit;
    }
}
