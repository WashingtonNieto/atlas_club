<?php
class Rutina {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getEjercicios(): array {
        return $this->db->query("SELECT * FROM ejercicios ORDER BY grupo_muscular ASC, nombre ASC")->fetchAll();
    }

    public function getRutinasConAfiliado(): array {
        $sql = "SELECT r.*, a.nombres, a.apellidos, a.codigo_afiliado,
                       (SELECT COUNT(*) FROM rutina_detalles rd WHERE rd.rutina_id = r.id) AS total_ejercicios
                FROM rutinas r
                INNER JOIN afiliados a ON r.afiliado_id = a.id
                ORDER BY r.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getRutinasByAfiliado(int $afiliadoId): array {
        $sql = "SELECT r.* FROM rutinas r
                WHERE r.afiliado_id = :id AND r.estado = 'activa'
                ORDER BY r.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $afiliadoId]);
        $rutinas = $stmt->fetchAll();

        $stmtDet = $this->db->prepare(
            "SELECT rd.*, e.nombre AS ejercicio_nombre, e.grupo_muscular
             FROM rutina_detalles rd
             INNER JOIN ejercicios e ON rd.ejercicio_id = e.id
             WHERE rd.rutina_id = :rutina_id
             ORDER BY FIELD(rd.dia_semana,'Lunes','Martes','Miercoles','Jueves','Viernes','Sabado','Domingo','Libre')"
        );

        foreach ($rutinas as &$rutina) {
            $stmtDet->execute([':rutina_id' => $rutina['id']]);
            $rutina['ejercicios'] = $stmtDet->fetchAll();
        }
        return $rutinas;
    }

    public function create(array $data): int {
        $sql = "INSERT INTO rutinas (afiliado_id, nombre, nivel, objetivo, fecha_inicio, estado)
                VALUES (:afiliado_id, :nombre, :nivel, :objetivo, :fecha_inicio, 'activa')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':afiliado_id'  => (int)$data['afiliado_id'],
            ':nombre'       => $data['nombre'],
            ':nivel'        => $data['nivel'],
            ':objetivo'     => $data['objetivo'] ?: null,
            ':fecha_inicio' => $data['fecha_inicio'] ?: date('Y-m-d'),
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function addEjercicio(int $rutinaId, array $data): void {
        $sql = "INSERT INTO rutina_detalles (rutina_id, ejercicio_id, dia_semana, series, repeticiones, descanso_segundos, notas)
                VALUES (:rutina_id, :ejercicio_id, :dia_semana, :series, :repeticiones, :descanso, :notas)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':rutina_id'    => $rutinaId,
            ':ejercicio_id' => (int)$data['ejercicio_id'],
            ':dia_semana'   => $data['dia_semana'] ?? 'Libre',
            ':series'       => (int)($data['series'] ?? 3),
            ':repeticiones' => trim($data['repeticiones'] ?? '10-12'),
            ':descanso'     => (int)($data['descanso_segundos'] ?? 60),
            ':notas'        => trim($data['notas'] ?? '') ?: null,
        ]);
    }

    public function getSiguienteRango(int $entrenamientosActuales): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM rangos WHERE entrenamientos_requeridos > :ent ORDER BY entrenamientos_requeridos ASC LIMIT 1"
        );
        $stmt->execute([':ent' => $entrenamientosActuales]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getAsistenciasByAfiliado(int $afiliadoId, int $limit = 10): array {
        $sql = "SELECT asis.fecha_hora_ingreso, act.nombre AS actividad_nombre, act.puntos_asistencia
                FROM asistencias asis
                INNER JOIN actividades act ON asis.actividad_id = act.id
                WHERE asis.afiliado_id = :id
                ORDER BY asis.fecha_hora_ingreso DESC
                LIMIT " . (int)$limit;
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $afiliadoId]);
        return $stmt->fetchAll();
    }
}
