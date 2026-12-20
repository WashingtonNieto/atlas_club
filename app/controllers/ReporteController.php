<?php
require_once APP_PATH . '/models/Avanzado.php';

class ReporteController {
    private Avanzado $model;

    public function __construct() {
        requireRole(['Administrador']);
        $this->model = new Avanzado();
    }

    public function index(): void {
        $mes = $_GET['mes'] ?? date('Y-m');
        $pagos = $this->model->getIngresosMes($mes);
        $resumenMetodos = $this->model->getResumenPorMetodo($mes);
        $totalMes = array_sum(array_column($pagos, 'monto'));
        $alertasAbandono = $this->model->getAlertasAbandono(7);

        $pageTitle = 'Reportes Gerenciales';
        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/reportes/index.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    public function exportar_csv(): void {
        $mes = $_GET['mes'] ?? date('Y-m');
        $pagos = $this->model->getIngresosMes($mes);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="ingresos_' . $mes . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Fecha', 'Codigo', 'Afiliado', 'Plan', 'Metodo', 'Monto', 'Comprobante']);
        foreach ($pagos as $p) {
            fputcsv($out, [
                $p['fecha_pago'],
                $p['codigo_afiliado'],
                $p['nombres'] . ' ' . $p['apellidos'],
                $p['plan_nombre'],
                $p['metodo_pago'],
                $p['monto'],
                $p['referencia_comprobante'] ?? ''
            ]);
        }
        fclose($out);
        exit;
    }
}
