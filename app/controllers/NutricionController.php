<?php
require_once APP_PATH . '/models/Avanzado.php';
require_once APP_PATH . '/models/Afiliado.php';

class NutricionController {
    private Avanzado $model;
    private Afiliado $afiliadoModel;

    public function __construct() {
        requireRole(['Administrador', 'Entrenador']);
        $this->model = new Avanzado();
        $this->afiliadoModel = new Afiliado();
    }

    public function index(): void {
        $planes = $this->model->getPlanesNutricion();
        $afiliados = $this->afiliadoModel->all();
        $pageTitle = 'Seguimiento Nutricional';

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/nutricion/index.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    public function crear(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['csrf_token'] ?? null)) {
            $this->model->crearPlanNutricion([
                'afiliado_id'            => $_POST['afiliado_id'] ?? 0,
                'profesional_usuario_id' => currentUser()['id'] ?? null,
                'objetivo_nutricional'   => trim($_POST['objetivo_nutricional'] ?? ''),
                'recomendaciones'        => trim($_POST['recomendaciones'] ?? ''),
                'fecha_inicio'           => $_POST['fecha_inicio'] ?? date('Y-m-d'),
                'fecha_revision'         => $_POST['fecha_revision'] ?? null,
            ]);
            $_SESSION['flash_success'] = 'Plan nutricional guardado correctamente.';
        }
        header('Location: ' . BASE_URL . '/nutricion/index');
        exit;
    }
}
