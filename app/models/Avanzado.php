<?php
class Avanzado {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // ---- REPORTES GERENCIALES ----
    public function getIngresosMes(string $anioMes): array {
        $sql = "SELECT p.fecha_pago, a.codigo_afiliado, a.nombres, a.apellidos,
                       pl.nombre AS plan_nombre, p.metodo_pago, p.monto, p.referencia_comprobante
                FROM pagos p
                INNER JOIN afiliados a ON p.afiliado_id = a.id
                INNER JOIN membresias m ON p.membresia_id = m.id
                INNER JOIN planes pl ON m.plan_id = pl.id
                WHERE DATE_FORMAT(fecha_pago, '%Y-%m') COLLATE utf8mb4_unicode_ci = :mes COLLATE utf8mb4_unicode_ci
                ORDER BY p.fecha_pago DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':mes' => $anioMes]);
        return $stmt->fetchAll();
    }

    public function getResumenPorMetodo(string $anioMes): array {
        $sql = "SELECT metodo_pago, COUNT(*) AS cantidad, COALESCE(SUM(monto), 0) AS total
                FROM pagos
                WHERE DATE_FORMAT(fecha_pago, '%Y-%m') COLLATE utf8mb4_unicode_ci = :mes COLLATE utf8mb4_unicode_ci
                GROUP BY metodo_pago";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':mes' => $anioMes]);
        return $stmt->fetchAll();
    }

    public function getAlertasAbandono(int $dias = 7): array {
        $sql = "SELECT a.id, a.codigo_afiliado, a.nombres, a.apellidos, a.telefono,
                       MAX(asis.fecha_hora_ingreso) AS ultima_asistencia,
                       DATEDIFF(CURDATE(), COALESCE(MAX(DATE(asis.fecha_hora_ingreso)), a.fecha_inscripcion)) AS dias_sin_ir
                FROM afiliados a
                LEFT JOIN asistencias asis ON a.id = asis.afiliado_id
                WHERE a.estado = 'activo'
                GROUP BY a.id
                HAVING dias_sin_ir >= :dias
                ORDER BY dias_sin_ir DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':dias' => $dias]);
        return $stmt->fetchAll();
    }

    // ---- INVENTARIO Y MANTENIMIENTO ----
    public function getMaquinas(): array {
        $sql = "SELECT m.*,
                       (SELECT MAX(mt.proximo_mantenimiento) FROM mantenimientos mt WHERE mt.maquina_id = m.id) AS proximo_mant
                FROM maquinas m
                ORDER BY m.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function crearMaquina(array $data): int {
        $sql = "INSERT INTO maquinas (codigo_activo, nombre, area, marca_modelo, fecha_compra, estado)
                VALUES (:codigo, :nombre, :area, :marca, :fecha, :estado)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':codigo' => $data['codigo_activo'],
            ':nombre' => $data['nombre'],
            ':area'   => $data['area'],
            ':marca'  => $data['marca_modelo'] ?: null,
            ':fecha'  => $data['fecha_compra'] ?: null,
            ':estado' => $data['estado'] ?? 'operativa',
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function registrarMantenimiento(array $data): int {
        $sql = "INSERT INTO mantenimientos (maquina_id, tipo, fecha_mantenimiento, descripcion, costo, proximo_mantenimiento)
                VALUES (:maquina_id, :tipo, :fecha, :descripcion, :costo, :proximo)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':maquina_id'  => (int)$data['maquina_id'],
            ':tipo'        => $data['tipo'],
            ':fecha'       => $data['fecha_mantenimiento'],
            ':descripcion' => $data['descripcion'],
            ':costo'       => (float)($data['costo'] ?? 0),
            ':proximo'     => $data['proximo_mantenimiento'] ?: null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    // ---- NUTRICIÓN ----
    public function getPlanesNutricion(): array {
        $sql = "SELECT n.*, a.codigo_afiliado, a.nombres, a.apellidos
                FROM nutricion_planes n
                INNER JOIN afiliados a ON n.afiliado_id = a.id
                ORDER BY n.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function crearPlanNutricion(array $data): int {
        $sql = "INSERT INTO nutricion_planes (afiliado_id, profesional_usuario_id, objetivo_nutricional, recomendaciones, fecha_inicio, fecha_revision)
                VALUES (:afi, :usr, :obj, :rec, :inicio, :rev)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':afi'    => (int)$data['afiliado_id'],
            ':usr'    => $data['profesional_usuario_id'] ?: null,
            ':obj'    => $data['objetivo_nutricional'],
            ':rec'    => $data['recomendaciones'],
            ':inicio' => $data['fecha_inicio'] ?: date('Y-m-d'),
            ':rev'    => $data['fecha_revision'] ?: null,
        ]);
        return (int)$this->db->lastInsertId();
    }
}
