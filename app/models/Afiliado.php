<?php
class Afiliado {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function all(): array {
        $sql = "SELECT a.*, r.nombre AS rango_nombre, r.color_hex,
                       (SELECT m.estado FROM membresias m
                        WHERE m.afiliado_id = a.id
                        ORDER BY m.fecha_vencimiento DESC LIMIT 1) AS estado_membresia,
                       (SELECT m.fecha_vencimiento FROM membresias m
                        WHERE m.afiliado_id = a.id
                        ORDER BY m.fecha_vencimiento DESC LIMIT 1) AS vencimiento_membresia
                FROM afiliados a
                LEFT JOIN rangos r ON a.rango_actual_id = r.id
                ORDER BY a.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array {
        $sql = "SELECT a.*, r.nombre AS rango_nombre, r.color_hex
                FROM afiliados a
                LEFT JOIN rangos r ON a.rango_actual_id = r.id
                WHERE a.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function documentoExists(string $numero, ?int $excludeId = null): bool {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT id FROM afiliados WHERE documento_numero = :doc AND id != :id LIMIT 1");
            $stmt->execute([':doc' => $numero, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM afiliados WHERE documento_numero = :doc LIMIT 1");
            $stmt->execute([':doc' => $numero]);
        }
        return (bool)$stmt->fetch();
    }

    public function generateNextCode(): string {
        $stmt = $this->db->query("SELECT MAX(id) AS max_id FROM afiliados");
        $next = (int)($stmt->fetch()['max_id'] ?? 0) + 1;
        return 'AFI-' . str_pad((string)$next, 6, '0', STR_PAD_LEFT);
    }

    public function create(array $data): int {
        $codigo = $this->generateNextCode();
        $qrToken = bin2hex(random_bytes(32)); // Token seguro de 64 chars para QR

        $sql = "INSERT INTO afiliados (
                    codigo_afiliado, qr_token, documento_tipo, documento_numero,
                    nombres, apellidos, fecha_nacimiento, telefono,
                    contacto_emergencia, telefono_emergencia,
                    fecha_inscripcion, estado, meta_semanal_dias
                ) VALUES (
                    :codigo, :qr_token, :doc_tipo, :doc_num,
                    :nombres, :apellidos, :fecha_nac, :telefono,
                    :contacto_em, :tel_em,
                    :fecha_ins, :estado, :meta_semanal
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':codigo'       => $codigo,
            ':qr_token'     => $qrToken,
            ':doc_tipo'     => $data['documento_tipo'],
            ':doc_num'      => $data['documento_numero'],
            ':nombres'      => $data['nombres'],
            ':apellidos'    => $data['apellidos'],
            ':fecha_nac'    => $data['fecha_nacimiento'] ?: null,
            ':telefono'     => $data['telefono'] ?: null,
            ':contacto_em'  => $data['contacto_emergencia'] ?: null,
            ':tel_em'       => $data['telefono_emergencia'] ?: null,
            ':fecha_ins'    => $data['fecha_inscripcion'] ?: date('Y-m-d'),
            ':estado'       => $data['estado'] ?? 'activo',
            ':meta_semanal' => (int)($data['meta_semanal_dias'] ?? 4),
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE afiliados SET
                    documento_tipo = :doc_tipo,
                    documento_numero = :doc_num,
                    nombres = :nombres,
                    apellidos = :apellidos,
                    fecha_nacimiento = :fecha_nac,
                    telefono = :telefono,
                    contacto_emergencia = :contacto_em,
                    telefono_emergencia = :tel_em,
                    estado = :estado,
                    meta_semanal_dias = :meta_semanal
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':doc_tipo'     => $data['documento_tipo'],
            ':doc_num'      => $data['documento_numero'],
            ':nombres'      => $data['nombres'],
            ':apellidos'    => $data['apellidos'],
            ':fecha_nac'    => $data['fecha_nacimiento'] ?: null,
            ':telefono'     => $data['telefono'] ?: null,
            ':contacto_em'  => $data['contacto_emergencia'] ?: null,
            ':tel_em'       => $data['telefono_emergencia'] ?: null,
            ':estado'       => $data['estado'],
            ':meta_semanal' => (int)($data['meta_semanal_dias'] ?? 4),
            ':id'           => $id,
        ]);
    }
}
