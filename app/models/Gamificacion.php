<?php
class Gamificacion {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getRangos(): array {
        return $this->db->query("SELECT * FROM rangos ORDER BY orden_nivel ASC")->fetchAll();
    }

    public function getLogros(): array {
        return $this->db->query("SELECT * FROM logros WHERE estado = 'activo' ORDER BY categoria ASC, id ASC")->fetchAll();
    }

    public function getRankingConstancia(int $limit = 10): array {
        $sql = "SELECT a.id, a.codigo_afiliado, a.nombres, a.apellidos,
                       a.entrenamientos_totales, a.puntos_totales, a.racha_actual,
                       r.nombre AS rango_nombre, r.color_hex
                FROM afiliados a
                LEFT JOIN rangos r ON a.rango_actual_id = r.id
                WHERE a.estado = 'activo'
                ORDER BY a.entrenamientos_totales DESC, a.puntos_totales DESC
                LIMIT " . (int)$limit;
        return $this->db->query($sql)->fetchAll();
    }

    public function getRankingPuntos(int $limit = 10): array {
        $sql = "SELECT a.id, a.codigo_afiliado, a.nombres, a.apellidos,
                       a.entrenamientos_totales, a.puntos_totales,
                       r.nombre AS rango_nombre, r.color_hex
                FROM afiliados a
                LEFT JOIN rangos r ON a.rango_actual_id = r.id
                WHERE a.estado = 'activo'
                ORDER BY a.puntos_totales DESC, a.entrenamientos_totales DESC
                LIMIT " . (int)$limit;
        return $this->db->query($sql)->fetchAll();
    }

    public function getRetos(): array {
        $sql = "SELECT r.*,
                       (SELECT COUNT(*) FROM reto_participantes rp WHERE rp.reto_id = r.id) AS inscritos
                FROM retos r
                ORDER BY r.fecha_inicio DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function crearReto(array $data): int {
        $sql = "INSERT INTO retos (nombre, tipo, descripcion, fecha_inicio, fecha_fin, meta_descripcion, puntos_premio, estado)
                VALUES (:nombre, :tipo, :descripcion, :fecha_inicio, :fecha_fin, :meta_descripcion, :puntos_premio, :estado)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nombre'           => $data['nombre'],
            ':tipo'             => $data['tipo'],
            ':descripcion'      => $data['descripcion'] ?: null,
            ':fecha_inicio'     => $data['fecha_inicio'],
            ':fecha_fin'        => $data['fecha_fin'],
            ':meta_descripcion' => $data['meta_descripcion'] ?: null,
            ':puntos_premio'    => (int)($data['puntos_premio'] ?? 100),
            ':estado'           => $data['estado'] ?? 'activo',
        ]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Otorga una medalla/logro a un afiliado y suma los puntos de recompensa en transacción.
     */
    public function otorgarLogro(int $afiliadoId, int $logroId, ?string $motivo = null): array {
        $this->db->beginTransaction();
        try {
            $stmtCheck = $this->db->prepare(
                "SELECT id FROM afiliado_logros WHERE afiliado_id = :afi AND logro_id = :log LIMIT 1"
            );
            $stmtCheck->execute([':afi' => $afiliadoId, ':log' => $logroId]);
            if ($stmtCheck->fetch()) {
                $this->db->rollBack();
                return ['ok' => false, 'msg' => 'El afiliado ya posee este logro.'];
            }

            $stmtLogro = $this->db->prepare("SELECT nombre, puntos_recompensa FROM logros WHERE id = :id LIMIT 1");
            $stmtLogro->execute([':id' => $logroId]);
            $logro = $stmtLogro->fetch();
            if (!$logro) {
                $this->db->rollBack();
                return ['ok' => false, 'msg' => 'Logro no encontrado.'];
            }

            $stmtIns = $this->db->prepare(
                "INSERT INTO afiliado_logros (afiliado_id, logro_id, motivo) VALUES (:afi, :log, :motivo)"
            );
            $stmtIns->execute([
                ':afi'    => $afiliadoId,
                ':log'    => $logroId,
                ':motivo' => $motivo ?: 'Reconocimiento otorgado por administración',
            ]);

            $stmtPts = $this->db->prepare(
                "UPDATE afiliados SET puntos_totales = puntos_totales + :pts WHERE id = :id"
            );
            $stmtPts->execute([
                ':pts' => (int)$logro['puntos_recompensa'],
                ':id'  => $afiliadoId,
            ]);

            $this->db->commit();
            return [
                'ok'  => true,
                'msg' => "Medalla «{$logro['nombre']}» otorgada (+{$logro['puntos_recompensa']} pts)."
            ];
        } catch (Throwable $e) {
            $this->db->rollBack();
            return ['ok' => false, 'msg' => 'Error al otorgar el logro.'];
        }
    }
}
