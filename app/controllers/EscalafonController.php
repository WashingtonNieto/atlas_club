<?php
class EscalafonController {
    private PDO $db;

    public function __construct() {
        if (!isLoggedIn()) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
        $this->db = Database::getConnection();
    }

    public function index(): void {
        $sql = "SELECT a.codigo_afiliado,
                       a.nombres,
                       a.apellidos,
                       COALESCE(r.nombre, 'Madera') AS rango_nombre,
                       COALESCE(r.color_hex, '#6c757d') AS color_hex,
                       COALESCE(SUM(act.puntos_asistencia), 0) AS total_puntos,
                       COUNT(asis.id) AS total_asistencias
                FROM afiliados a
                LEFT JOIN rangos r ON a.rango_actual_id = r.id
                LEFT JOIN asistencias asis ON asis.afiliado_id = a.id
                LEFT JOIN actividades act ON asis.actividad_id = act.id
                WHERE a.estado = 'activo'
                GROUP BY a.id, a.codigo_afiliado, a.nombres, a.apellidos, r.nombre, r.color_hex
                ORDER BY total_puntos DESC, total_asistencias DESC, a.nombres ASC";

        $ranking = $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        $pageTitle = 'Escalafón';

        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/escalafon/index.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }
}
