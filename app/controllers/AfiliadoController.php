<?php
require_once APP_PATH . '/models/Afiliado.php';

class AfiliadoController {
    private Afiliado $model;

    public function __construct() {
        requireRole(['Administrador', 'Recepcionista']);
        $this->model = new Afiliado();
    }

    public function index(): void {
        $afiliados = $this->model->all();
        $pageTitle = 'Afiliados';

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/afiliados/index.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    public function crear(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify($_POST['csrf_token'] ?? null)) {
                $_SESSION['flash_error'] = 'Token de seguridad inválido.';
                header('Location: ' . BASE_URL . '/afiliado/crear');
                exit;
            }

            $docNum = trim($_POST['documento_numero'] ?? '');
            if ($docNum === '' || trim($_POST['nombres'] ?? '') === '' || trim($_POST['apellidos'] ?? '') === '') {
                $_SESSION['flash_error'] = 'Documento, nombres y apellidos son obligatorios.';
                header('Location: ' . BASE_URL . '/afiliado/crear');
                exit;
            }

            if ($this->model->documentoExists($docNum)) {
                $_SESSION['flash_error'] = 'Ya existe un afiliado con ese número de documento.';
                header('Location: ' . BASE_URL . '/afiliado/crear');
                exit;
            }

            $id = $this->model->create([
                'usuario_id'          => $_POST['usuario_id'] ?? null,
                'email'               => trim($_POST['email'] ?? ''),
                'documento_tipo'      => $_POST['documento_tipo'] ?? 'CC',
                'documento_numero'    => $docNum,
                'nombres'             => trim($_POST['nombres']),
                'apellidos'           => trim($_POST['apellidos']),
                'fecha_nacimiento'    => $_POST['fecha_nacimiento'] ?? null,
                'telefono'            => trim($_POST['telefono'] ?? ''),
                'contacto_emergencia' => trim($_POST['contacto_emergencia'] ?? ''),
                'telefono_emergencia' => trim($_POST['telefono_emergencia'] ?? ''),
                'fecha_inscripcion'   => $_POST['fecha_inscripcion'] ?? date('Y-m-d'),
                'estado'              => $_POST['estado'] ?? 'activo',
                'meta_semanal_dias'   => $_POST['meta_semanal_dias'] ?? 4,
            ]);

            $_SESSION['flash_success'] = 'Afiliado registrado con su código QR único.';
            header('Location: ' . BASE_URL . '/afiliado/carnet/' . $id);
            exit;
        }

        $usuariosDisponibles = $this->model->getUsuariosDisponibles();
        $pageTitle = 'Nuevo Afiliado';
        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/afiliados/form.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    public function editar(int $id): void {
        $afiliado = $this->model->findById($id);
        if (!$afiliado) {
            $_SESSION['flash_error'] = 'Afiliado no encontrado.';
            header('Location: ' . BASE_URL . '/afiliado/index');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify($_POST['csrf_token'] ?? null)) {
                $_SESSION['flash_error'] = 'Token de seguridad inválido.';
                header('Location: ' . BASE_URL . '/afiliado/editar/' . $id);
                exit;
            }

            $docNum = trim($_POST['documento_numero'] ?? '');
            if ($this->model->documentoExists($docNum, $id)) {
                $_SESSION['flash_error'] = 'El documento ya pertenece a otro afiliado.';
                header('Location: ' . BASE_URL . '/afiliado/editar/' . $id);
                exit;
            }

            $this->model->update($id, [
                'usuario_id'          => $_POST['usuario_id'] ?? null,
                'email'               => trim($_POST['email'] ?? ''),
                'documento_tipo'      => $_POST['documento_tipo'] ?? 'CC',
                'documento_numero'    => $docNum,
                'nombres'             => trim($_POST['nombres']),
                'apellidos'           => trim($_POST['apellidos']),
                'fecha_nacimiento'    => $_POST['fecha_nacimiento'] ?? null,
                'telefono'            => trim($_POST['telefono'] ?? ''),
                'contacto_emergencia' => trim($_POST['contacto_emergencia'] ?? ''),
                'telefono_emergencia' => trim($_POST['telefono_emergencia'] ?? ''),
                'estado'              => $_POST['estado'] ?? 'activo',
                'meta_semanal_dias'   => $_POST['meta_semanal_dias'] ?? 4,
            ]);

            $_SESSION['flash_success'] = 'Datos del afiliado actualizados.';
            header('Location: ' . BASE_URL . '/afiliado/index');
            exit;
        }

        $usuariosDisponibles = $this->model->getUsuariosDisponibles($afiliado['usuario_id'] ? (int)$afiliado['usuario_id'] : null);
        $pageTitle = 'Editar Afiliado';
        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/afiliados/form.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    public function carnet(int $id): void {
        $afiliado = $this->model->findById($id);
        if (!$afiliado) {
            $_SESSION['flash_error'] = 'Afiliado no encontrado.';
            header('Location: ' . BASE_URL . '/afiliado/index');
            exit;
        }

        $pageTitle = 'Carné QR - ' . $afiliado['codigo_afiliado'];
        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/afiliados/carnet.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }
}