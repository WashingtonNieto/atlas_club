<?php
class Plan {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function allActive(): array {
        $sql = "SELECT p.*, GROUP_CONCAT(s.nombre SEPARATOR ', ') AS servicios
                FROM planes p
                LEFT JOIN plan_servicios ps ON p.id = ps.plan_id
                LEFT JOIN servicios s ON ps.servicio_id = s.id
                WHERE p.estado = 'activo'
                GROUP BY p.id
                ORDER BY p.precio ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function all(): array {
        $sql = "SELECT p.*, GROUP_CONCAT(s.nombre SEPARATOR ', ') AS servicios
                FROM planes p
                LEFT JOIN plan_servicios ps ON p.id = ps.plan_id
                LEFT JOIN servicios s ON ps.servicio_id = s.id
                GROUP BY p.id
                ORDER BY p.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM planes WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getAllServicios(): array {
        return $this->db->query("SELECT * FROM servicios WHERE estado = 'activo' ORDER BY id ASC")->fetchAll();
    }

    public function create(array $data, array $servicioIds): int {
        $this->db->beginTransaction();
        try {
            $sql = "INSERT INTO planes (nombre, descripcion, tipo_duracion, duracion_valor, precio, estado)
                    VALUES (:nombre, :descripcion, :tipo_duracion, :duracion_valor, :precio, :estado)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':nombre'         => $data['nombre'],
                ':descripcion'    => $data['descripcion'] ?: null,
                ':tipo_duracion'  => $data['tipo_duracion'],
                ':duracion_valor' => (int)$data['duracion_valor'],
                ':precio'         => (float)$data['precio'],
                ':estado'         => $data['estado'] ?? 'activo',
            ]);
            $planId = (int)$this->db->lastInsertId();

            if (!empty($servicioIds)) {
                $stmtServ = $this->db->prepare("INSERT INTO plan_servicios (plan_id, servicio_id) VALUES (:plan_id, :servicio_id)");
                foreach ($servicioIds as $sId) {
                    $stmtServ->execute([':plan_id' => $planId, ':servicio_id' => (int)$sId]);
                }
            }

            $this->db->commit();
            return $planId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
