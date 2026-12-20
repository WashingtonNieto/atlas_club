<?php
require_once APP_PATH . '/models/Afiliado.php';
require_once APP_PATH . '/models/Plan.php';
require_once APP_PATH . '/models/Membresia.php';

class MembresiaController {
    private Afiliado $afiliadoModel;
    private Plan $planModel;
    private Membresia $membresiaModel;

    public function __construct() {
        requireRole(['Administrador', 'Recepcionista']);
        $this->afiliadoModel  = new Afiliado();
        $this->planModel      = new Plan();
        $this->membresiaModel = new Membresia();
    }

    public function asignar(int $afiliadoId): void {
        $afiliado = $this->afiliadoModel->findById($afiliadoId);
        if (!$afiliado) {
            $_SESSION['flash_error'] = 'Afiliado no encontrado.';
            header('Location: ' . BASE_URL . '/afiliado/index');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify($_POST['csrf_token'] ?? null)) {
                $_SESSION['flash_error'] = 'Token de seguridad inválido.';
                header('Location: ' . BASE_URL . '/membresia/asignar/' . $afiliadoId);
                exit;
            }

            $planId = (int)($_POST['plan_id'] ?? 0);
            $plan = $this->planModel->findById($planId);
            if (!$plan) {
                $_SESSION['flash_error'] = 'Selecciona un plan válido.';
                header('Location: ' . BASE_URL . '/membresia/asignar/' . $afiliadoId);
                exit;
            }

            $fechaInicio = $_POST['fecha_inicio'] ?? date('Y-m-d');
            if ($plan['tipo_duracion'] === 'dias') {
                $fechaVencimiento = date('Y-m-d', strtotime($fechaInicio . ' + ' . (int)$plan['duracion_valor'] . ' days'));
                $sesionesRestantes = null;
            } else {
                // Por defecto, las tiqueteras por sesiones tienen vigencia de 60 días
                $fechaVencimiento = date('Y-m-d', strtotime($fechaInicio . ' + 60 days'));
                $sesionesRestantes = (int)$plan['duracion_valor'];
            }

            $this->membresiaModel->asignarConPago([
                'afiliado_id'            => $afiliadoId,
                'plan_id'                => $planId,
                'usuario_id'             => currentUser()['id'],
                'fecha_inicio'           => $fechaInicio,
                'fecha_vencimiento'      => $fechaVencimiento,
                'sesiones_restantes'     => $sesionesRestantes,
                'monto'                  => $_POST['monto'] ?? $plan['precio'],
                'metodo_pago'            => $_POST['metodo_pago'] ?? 'efectivo',
                'referencia_comprobante' => trim($_POST['referencia_comprobante'] ?? ''),
                'observaciones'          => trim($_POST['observaciones'] ?? ''),
            ]);

            $_SESSION['flash_success'] = 'Membresía y pago registrados correctamente.';
            header('Location: ' . BASE_URL . '/membresia/asignar/' . $afiliadoId);
            exit;
        }

        $planes = $this->planModel->allActive();
        $historial = $this->membresiaModel->getByAfiliado($afiliadoId);
        $pageTitle = 'Membresías - ' . $afiliado['codigo_afiliado'];

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/membresias/asignar.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }
}
