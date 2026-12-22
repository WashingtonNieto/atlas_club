<?php
class EntrenadorController {
    private PDO $db;

    public function __construct() {
        requireRole(['Administrador']);
        $this->db = Database::getConnection();
    }

    public function index(): void {
        $stmt = $this->db->query("
            SELECT id, documento_numero, nombres, apellidos, telefono,
                   especialidades, horario_base, dias_disponibles, estado, created_at
            FROM entrenadores
            ORDER BY nombres ASC, apellidos ASC
        ");
        $entrenadores = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pageTitle = 'Entrenadores';

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/entrenadores/index.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    public function crear(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify($_POST['csrf_token'] ?? null)) {
                $_SESSION['flash_error'] = 'Token de seguridad inválido.';
                header('Location: ' . BASE_URL . '/entrenador/crear');
                exit;
            }

            $documento      = trim($_POST['documento_numero'] ?? '');
            $nombres        = trim($_POST['nombres'] ?? '');
            $apellidos      = trim($_POST['apellidos'] ?? '');
            $telefono       = trim($_POST['telefono'] ?? '');
            $especialidades = trim($_POST['especialidades'] ?? '');
            $horarioBase    = trim($_POST['horario_base'] ?? '');
            $estado         = $_POST['estado'] ?? 'activo';
            $diasArr        = $_POST['dias'] ?? [];

            if ($documento === '' || $nombres === '' || $apellidos === '' || empty($diasArr)) {
                $_SESSION['flash_error'] = 'Documento, nombres, apellidos y al menos un día disponible son obligatorios.';
                header('Location: ' . BASE_URL . '/entrenador/crear');
                exit;
            }

            $check = $this->db->prepare("SELECT id FROM entrenadores WHERE documento_numero = :doc LIMIT 1");
            $check->execute([':doc' => $documento]);
            if ($check->fetchColumn()) {
                $_SESSION['flash_error'] = 'Ya existe un entrenador registrado con ese número de documento.';
                header('Location: ' . BASE_URL . '/entrenador/crear');
                exit;
            }

            $diasDisponibles = implode(',', array_map('intval', $diasArr));

            $ins = $this->db->prepare("
                INSERT INTO entrenadores (
                    documento_numero, nombres, apellidos, telefono,
                    especialidades, horario_base, dias_disponibles, estado
                ) VALUES (
                    :doc, :nombres, :apellidos, :telefono,
                    :especialidades, :horario_base, :dias, :estado
                )
            ");
            $ins->execute([
                ':doc'            => $documento,
                ':nombres'        => $nombres,
                ':apellidos'      => $apellidos,
                ':telefono'       => $telefono !== '' ? $telefono : null,
                ':especialidades' => $especialidades !== '' ? $especialidades : null,
                ':horario_base'   => $horarioBase !== '' ? $horarioBase : null,
                ':dias'           => $diasDisponibles,
                ':estado'         => $estado,
            ]);

            $_SESSION['flash_success'] = 'Entrenador registrado correctamente.';
            header('Location: ' . BASE_URL . '/entrenador/index');
            exit;
        }

        $pageTitle = 'Registrar Entrenador';
        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/entrenadores/form.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    public function editar(int $id): void {
        $stmt = $this->db->prepare("SELECT * FROM entrenadores WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $entrenador = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$entrenador) {
            $_SESSION['flash_error'] = 'Entrenador no encontrado.';
            header('Location: ' . BASE_URL . '/entrenador/index');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify($_POST['csrf_token'] ?? null)) {
                $_SESSION['flash_error'] = 'Token de seguridad inválido.';
                header('Location: ' . BASE_URL . '/entrenador/editar/' . $id);
                exit;
            }

            $documento      = trim($_POST['documento_numero'] ?? '');
            $nombres        = trim($_POST['nombres'] ?? '');
            $apellidos      = trim($_POST['apellidos'] ?? '');
            $telefono       = trim($_POST['telefono'] ?? '');
            $especialidades = trim($_POST['especialidades'] ?? '');
            $horarioBase    = trim($_POST['horario_base'] ?? '');
            $estado         = $_POST['estado'] ?? 'activo';
            $diasArr        = $_POST['dias'] ?? [];

            if ($documento === '' || $nombres === '' || $apellidos === '' || empty($diasArr)) {
                $_SESSION['flash_error'] = 'Documento, nombres, apellidos y al menos un día disponible son obligatorios.';
                header('Location: ' . BASE_URL . '/entrenador/editar/' . $id);
                exit;
            }

            $check = $this->db->prepare("SELECT id FROM entrenadores WHERE documento_numero = :doc AND id != :id LIMIT 1");
            $check->execute([':doc' => $documento, ':id' => $id]);
            if ($check->fetchColumn()) {
                $_SESSION['flash_error'] = 'Ese documento ya pertenece a otro entrenador.';
                header('Location: ' . BASE_URL . '/entrenador/editar/' . $id);
                exit;
            }

            $diasDisponibles = implode(',', array_map('intval', $diasArr));

            $upd = $this->db->prepare("
                UPDATE entrenadores SET
                    documento_numero = :doc,
                    nombres = :nombres,
                    apellidos = :apellidos,
                    telefono = :telefono,
                    especialidades = :especialidades,
                    horario_base = :horario_base,
                    dias_disponibles = :dias,
                    estado = :estado
                WHERE id = :id
            ");
            $upd->execute([
                ':doc'            => $documento,
                ':nombres'        => $nombres,
                ':apellidos'      => $apellidos,
                ':telefono'       => $telefono !== '' ? $telefono : null,
                ':especialidades' => $especialidades !== '' ? $especialidades : null,
                ':horario_base'   => $horarioBase !== '' ? $horarioBase : null,
                ':dias'           => $diasDisponibles,
                ':estado'         => $estado,
                ':id'             => $id,
            ]);

            $_SESSION['flash_success'] = 'Entrenador actualizado correctamente.';
            header('Location: ' . BASE_URL . '/entrenador/index');
            exit;
        }

        $pageTitle = 'Editar Entrenador';
        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/entrenadores/form.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }
}
