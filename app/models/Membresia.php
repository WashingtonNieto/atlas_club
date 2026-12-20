<?php
class Membresia {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getByAfiliado(int $afiliadoId): array {
        $sql = "SELECT m.*, p.nombre AS plan_nombre, p.tipo_duracion,
                       pg.monto, pg.metodo_pago, pg.fecha_pago, pg.referencia_comprobante
                FROM membresias m
                INNER JOIN planes p ON m.plan_id = p.id
                LEFT JOIN pagos pg ON pg.membresia_id = m.id
                WHERE m.afiliado_id = :afiliado_id
                ORDER BY m.fecha_vencimiento DESC, m.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':afiliado_id' => $afiliadoId]);
        return $stmt->fetchAll();
    }

    /**
     * Registra la membresía y su pago en una sola transacción PDO.
     */
    public function asignarConPago(array $data): int {
        $this->db->beginTransaction();
        try {
            // 1. Marcar membresías anteriores activas como vencidas si aplica
            $stmtOld = $this->db->prepare(
                "UPDATE membresias SET estado = 'vencida'
                 WHERE afiliado_id = :afiliado_id AND estado = 'activa' AND fecha_vencimiento < :fecha_inicio"
            );
            $stmtOld->execute([
                ':afiliado_id'  => (int)$data['afiliado_id'],
                ':fecha_inicio' => $data['fecha_inicio'],
            ]);

            // 2. Insertar nueva membresía
            $sqlMem = "INSERT INTO membresias (
                            afiliado_id, plan_id, fecha_inicio, fecha_vencimiento,
                            sesiones_restantes, estado, observaciones
                       ) VALUES (
                            :afiliado_id, :plan_id, :fecha_inicio, :fecha_vencimiento,
                            :sesiones_restantes, 'activa', :observaciones
                       )";
            $stmtMem = $this->db->prepare($sqlMem);
            $stmtMem->execute([
                ':afiliado_id'        => (int)$data['afiliado_id'],
                ':plan_id'            => (int)$data['plan_id'],
                ':fecha_inicio'       => $data['fecha_inicio'],
                ':fecha_vencimiento'  => $data['fecha_vencimiento'],
                ':sesiones_restantes' => $data['sesiones_restantes'],
                ':observaciones'      => $data['observaciones'] ?: null,
            ]);
            $membresiaId = (int)$this->db->lastInsertId();

            // 3. Registrar pago
            $sqlPago = "INSERT INTO pagos (
                            membresia_id, afiliado_id, registrado_por_usuario_id,
                            monto, metodo_pago, referencia_comprobante, observaciones
                        ) VALUES (
                            :membresia_id, :afiliado_id, :usuario_id,
                            :monto, :metodo_pago, :referencia, :observaciones
                        )";
            $stmtPago = $this->db->prepare($sqlPago);
            $stmtPago->execute([
                ':membresia_id'  => $membresiaId,
                ':afiliado_id'   => (int)$data['afiliado_id'],
                ':usuario_id'    => (int)$data['usuario_id'],
                ':monto'         => (float)$data['monto'],
                ':metodo_pago'   => $data['metodo_pago'],
                ':referencia'    => $data['referencia_comprobante'] ?: null,
                ':observaciones' => $data['observaciones'] ?: null,
            ]);

            $this->db->commit();
            return $membresiaId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
