<?php
require_once APP_PATH . '/models/Rutina.php';
require_once APP_PATH . '/models/Afiliado.php';

class RutinaController {
    private Rutina $model;
    private Afiliado $afiliadoModel;

    public function __construct() {
        requireRole(['Administrador', 'Entrenador']);
        $this->model = new Rutina();
        $this->afiliadoModel = new Afiliado();
    }

    public function index(): void {
        $rutinas = $this->model->getRutinasConAfiliado();
        $afiliados = $this->afiliadoModel->all();
        $pageTitle = 'Rutinas y Entrenamiento';

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/rutinas/index.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    public function crear(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['csrf_token'] ?? null)) {
            $id = $this->model->create([
                'afiliado_id'  => $_POST['afiliado_id'] ?? 0,
                'nombre'       => trim($_POST['nombre'] ?? ''),
                'nivel'        => $_POST['nivel'] ?? 'intermedio',
                'objetivo'     => trim($_POST['objetivo'] ?? ''),
                'fecha_inicio' => $_POST['fecha_inicio'] ?? date('Y-m-d'),
            ]);
            $_SESSION['flash_success'] = 'Rutina creada correctamente.';
            header('Location: ' . BASE_URL . '/rutina/index');
            exit;
        }
        header('Location: ' . BASE_URL . '/rutina/index');
        exit;
    }
}
