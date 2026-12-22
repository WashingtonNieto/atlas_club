<?php
// app/models/DashboardModel.php

class DashboardModel {
    private PDO $db;

    public function __construct() {
        // Usa la clase/función de conexión que ya tenga tu proyecto (Database::getConnection() o similar)
        if (class_exists('Database')) {
            $this->db = Database::getConnection();
        } elseif (isset($GLOBALS['pdo'])) {
            $this->db = $GLOBALS['pdo'];
        } else {
            require_once APP_PATH . '/config/database.php';
            $this->db = Database::getConnection();
        }
    }

    /**
     * Obtiene el afiliado_id a partir del user_id de sesión
     */
    private function getAfiliadoIdPorUsuario(int $userId): ?int {
        $stmt = $this->db->prepare("SELECT id FROM afiliados WHERE usuario_id = :uid LIMIT 1");
        $stmt->execute([':uid' => $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (int)$row['id'] : null;
    }

    /* ==================== MÉTODOS GLOBALES (ADMIN / STAFF) ==================== */

    public function getAfiliadosActivos(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM afiliados WHERE estado = 'activo'");
        return (int)$stmt->fetchColumn();
    }

    public function getAsistenciasHoy(): int {
        $stmt = $this->db->query("SELECT COUNT(*) 
                                FROM asistencias asis 
                                WHERE DATE(fecha_hora_ingreso) = CURDATE() 
                                AND asis.metodo_registro = 'qr' 
                                AND asis.observaciones 
                                LIKE 'Auto-registro QR diario%'");
        return (int)$stmt->fetchColumn();
    }


    public function getIngresosMes(): float {
        $stmt = $this->db->query("
            SELECT COALESCE(SUM(monto), 0)
            FROM pagos
            WHERE MONTH(fecha_pago) = MONTH(CURDATE())
              AND YEAR(fecha_pago) = YEAR(CURDATE())
        ");
        return (float)$stmt->fetchColumn();
    }

    public function getPorVencer7Dias(): int {
        $stmt = $this->db->query("
            SELECT COUNT(*)
            FROM membresias
            WHERE estado = 'activa'
              AND fecha_vencimiento BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
        ");
        return (int)$stmt->fetchColumn();
    }

    public function getAsistenciasUltimos7Dias(): array {
        $stmt = $this->db->query("
            SELECT DATE(fecha_hora_ingreso) AS fecha, COUNT(*) AS total
            FROM asistencias
            WHERE fecha_hora_ingreso >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
            GROUP BY DATE(fecha_hora_ingreso)
            ORDER BY fecha ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /* ==================== MÉTODOS PERSONALES (AFILIADO) ==================== */

    public function getPuntosPorUsuario(int $userId): int {
        $afiliadoId = $this->getAfiliadoIdPorUsuario($userId);
        if (!$afiliadoId) {
            return 0;
        }

        try {
            $stmt = $this->db->prepare("
                SELECT COALESCE(SUM(act.puntos_asistencia), 0)
                FROM asistencias a
                INNER JOIN actividades act ON act.id = a.actividad_id
                WHERE a.afiliado_id = :aid
            ");
            $stmt->execute([':aid' => $afiliadoId]);
            return (int)$stmt->fetchColumn();
        } catch (Throwable $e) {
            return 0;
        }
    }


    public function getRangoPorUsuario(int $userId): string {
        $puntos = $this->getPuntosPorUsuario($userId);

        // Consulta la tabla rangos si existe; si no, devuelve 'Madera' por defecto
        try {
            $stmt = $this->db->prepare("
                SELECT nombre
                FROM rangos
                WHERE puntos_minimos <= :pts
                ORDER BY puntos_minimos DESC
                LIMIT 1
            ");
            $stmt->execute([':pts' => $puntos]);
            $nombre = $stmt->fetchColumn();
            if ($nombre) {
                return (string)$nombre;
            }
        } catch (Throwable $e) {
            // Respaldo si la tabla o columna tiene otro nombre
        }

        return 'Madera';
    }

    public function getAsistenciasMesUsuario(int $userId): int {
        $afiliadoId = $this->getAfiliadoIdPorUsuario($userId);
        if (!$afiliadoId) {
            return 0;
        }
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM asistencias
            WHERE afiliado_id = :aid
              AND MONTH(fecha_hora_ingreso) = MONTH(CURDATE())
              AND YEAR(fecha_hora_ingreso) = YEAR(CURDATE())
        ");
        $stmt->execute([':aid' => $afiliadoId]);
        return (int)$stmt->fetchColumn();
    }

    public function getDiasRestantesPlan(int $userId): int {
        $afiliadoId = $this->getAfiliadoIdPorUsuario($userId);
        if (!$afiliadoId) {
            return 0;
        }
        $stmt = $this->db->prepare("
            SELECT GREATEST(DATEDIFF(fecha_vencimiento, CURDATE()), 0)
            FROM membresias
            WHERE afiliado_id = :aid
              AND estado = 'activa'
            ORDER BY fecha_vencimiento DESC
            LIMIT 1
        ");
        $stmt->execute([':aid' => $afiliadoId]);
        return (int)$stmt->fetchColumn();
    }

    public function getAsistenciasUltimos7DiasUsuario(int $userId): array {
        $afiliadoId = $this->getAfiliadoIdPorUsuario($userId);
        if (!$afiliadoId) {
            return [];
        }
        $stmt = $this->db->prepare("
            SELECT DATE(fecha_hora_ingreso) AS fecha, COUNT(*) AS total
            FROM asistencias
            WHERE afiliado_id = :aid
              AND fecha_hora_ingreso >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
            GROUP BY DATE(fecha_hora_ingreso)
            ORDER BY fecha ASC
        ");
        $stmt->execute([':aid' => $afiliadoId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

/**
     * Lista de afiliados que han registrado asistencia el día de hoy.
     */
    public function getAsistenciasHoyDetalle(): array {
        $sql = "SELECT a.id AS afiliado_id,
                       a.codigo_afiliado,
                       a.nombres,
                       a.apellidos,
                       act.nombre AS actividad_nombre,
                       MIN(TIME(asis.fecha_hora_ingreso)) AS hora_ingreso
                FROM asistencias asis
                INNER JOIN afiliados a ON asis.afiliado_id = a.id
                INNER JOIN actividades act ON asis.actividad_id = act.id
                WHERE DATE(asis.fecha_hora_ingreso) = CURDATE()
                  AND asis.metodo_registro = 'qr'
                  AND asis.observaciones LIKE 'Auto-registro QR diario%'
                GROUP BY a.id, a.codigo_afiliado, a.nombres, a.apellidos, act.nombre
                ORDER BY hora_ingreso DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lista de entrenadores activos (ajustar si manejas tabla de turnos/horarios).
     */
    public function getEntrenadoresHoy(): array {
        $diaHoy = (string)date('N'); // 1=Lunes ... 7=Domingo
        try {
            $sql = "SELECT id, nombres, apellidos, especialidades, horario_base, telefono
                    FROM entrenadores
                    WHERE estado = 'activo'
                      AND FIND_IN_SET(:dia, dias_disponibles) > 0
                    ORDER BY horario_base ASC, nombres ASC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':dia' => $diaHoy]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return [];
        }
    }

    /**
     * Obtiene o genera el QR único del día (para mostrarlo directo en la recepción).
     */
    public function getQrDiarioHoy(int $adminUserId): array {
        $hoy = date('Y-m-d');
        $stmt = $this->db->prepare("SELECT * FROM qr_diarios WHERE fecha = :fecha LIMIT 1");
        $stmt->execute([':fecha' => $hoy]);
        $qr = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($qr) {
            return $qr;
        }

        $token = 'ATLAS-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $ins = $this->db->prepare(
            "INSERT INTO qr_diarios (fecha, token, actividad_id, creado_por_usuario_id)
             VALUES (:fecha, :token, 1, :admin_id)"
        );
        $ins->execute([
            ':fecha'    => $hoy,
            ':token'    => $token,
            ':admin_id' => $adminUserId,
        ]);

        $stmt->execute([':fecha' => $hoy]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}