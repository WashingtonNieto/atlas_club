<?php
require_once APP_PATH . '/models/Afiliado.php';
require_once APP_PATH . '/models/Rutina.php';

class PerfilController {
    public function ver(int $afiliadoId): void {
        requireAuth();
        $afiliadoModel = new Afiliado();
        $rutinaModel = new Rutina();

        $afiliado = $afiliadoModel->findById($afiliadoId);
        if (!$afiliado) {
            $_SESSION['flash_error'] = 'Afiliado no encontrado.';
            header('Location: ' . BASE_URL . '/dashboard/index');
            exit;
        }

        $entrenamientos = (int)$afiliado['entrenamientos_totales'];
        $siguienteRango = $rutinaModel->getSiguienteRango($entrenamientos);
        $progresoPct = 100;
        $faltan = 0;

        if ($siguienteRango) {
            $meta = (int)$siguienteRango['entrenamientos_requeridos'];
            $progresoPct = $meta > 0 ? min(100, (int)round(($entrenamientos / $meta) * 100)) : 0;
            $faltan = max(0, $meta - $entrenamientos);
        }

        $rutinas = $rutinaModel->getRutinasByAfiliado($afiliadoId);
        $asistencias = $rutinaModel->getAsistenciasByAfiliado($afiliadoId, 6);
        $pageTitle = 'Perfil Deportivo - ' . $afiliado['nombres'];

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/perfil/ver.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }
}
