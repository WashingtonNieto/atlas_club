<?php
require_once APP_PATH . '/models/Avanzado.php';

class InventarioController {
    private Avanzado $model;

    public function __construct() {
        requireRole(['Administrador', 'Entrenador']);
        $this->model = new Avanzado();
    }

    public function index(): void {
        $maquinas = $this->model->getMaquinas();
        $pageTitle = 'Inventario y Mantenimiento';

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/inventario/index.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    public function crear_maquina(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['csrf_token'] ?? null)) {
            $this->model->crearMaquina([
                'codigo_activo' => trim($_POST['codigo_activo'] ?? ''),
                'nombre'        => trim($_POST['nombre'] ?? ''),
                'area'          => $_POST['area'] ?? 'Gimnasio',
                'marca_modelo'  => trim($_POST['marca_modelo'] ?? ''),
                'fecha_compra'  => $_POST['fecha_compra'] ?? null,
                'estado'        => $_POST['estado'] ?? 'operativa',
            ]);
            $_SESSION['flash_success'] = 'Máquina registrada en el inventario.';
        }
        header('Location: ' . BASE_URL . '/inventario/index');
        exit;
    }

    public function registrar_mantenimiento(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['csrf_token'] ?? null)) {
            $this->model->registrarMantenimiento([
                'maquina_id'            => $_POST['maquina_id'] ?? 0,
                'tipo'                  => $_POST['tipo'] ?? 'preventivo',
                'fecha_mantenimiento'   => $_POST['fecha_mantenimiento'] ?? date('Y-m-d'),
                'descripcion'           => trim($_POST['descripcion'] ?? ''),
                'costo'                 => $_POST['costo'] ?? 0,
                'proximo_mantenimiento' => $_POST['proximo_mantenimiento'] ?? null,
            ]);
            $_SESSION['flash_success'] = 'Mantenimiento registrado correctamente.';
        }
        header('Location: ' . BASE_URL . '/inventario/index');
        exit;
    }
}
