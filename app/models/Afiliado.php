<?php
class Afiliado {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function all(): array {
        $sql = "SELECT a.*, r.nombre AS rango_nombre, r.color_hex,
                       u.email AS usuario_email,
                       (SELECT m.estado FROM membresias m
                        WHERE m.afiliado_id = a.id
                        ORDER BY m.fecha_vencimiento DESC LIMIT 1) AS estado_membresia,
                       (SELECT m.fecha_vencimiento FROM membresias m
                        WHERE m.afiliado_id = a.id
                        ORDER BY m.fecha_vencimiento DESC LIMIT 1) AS vencimiento_membresia
                FROM afiliados a
                LEFT JOIN rangos r ON a.rango_actual_id = r.id
                LEFT JOIN usuarios u ON a.usuario_id = u.id
                ORDER BY a.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array {
        $sql = "SELECT a.*, r.nombre AS rango_nombre, r.color_hex,
                       u.email AS usuario_email
                FROM afiliados a
                LEFT JOIN rangos r ON a.rango_actual_id = r.id
                LEFT JOIN usuarios u ON a.usuario_id = u.id
                WHERE a.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Obtiene usuarios que aún no están vinculados a un perfil de afiliado.
     * Si se edita un afiliado, incluye su usuario_id actual para que siga apareciendo seleccionado.
     */
    public function getUsuariosDisponibles(?int $includeUsuarioId = null): array {
        if ($includeUsuarioId) {
            $sql = "SELECT u.id, u.email
                    FROM usuarios u
                    LEFT JOIN afiliados a ON a.usuario_id = u.id
                    WHERE a.id IS NULL OR u.id = :uid
                    ORDER BY u.email ASC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':uid' => $includeUsuarioId]);
            return $stmt->fetchAll();
        }

        $sql = "SELECT u.id, u.email
                FROM usuarios u
                LEFT JOIN afiliados a ON a.usuario_id = u.id
                WHERE a.id IS NULL
                ORDER BY u.email ASC";
        return $this->db->query($sql)->fetchAll();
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

    /**
     * Busca el usuario_id explícito del formulario o, si no llega,
     * intenta encontrarlo por correo electrónico en la tabla usuarios.
     */
    private function resolverUsuarioId(array $data): ?int {
        if (!empty($data['usuario_id'])) {
            return (int)$data['usuario_id'];
        }

        if (!empty($data['email'])) {
            $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => trim($data['email'])]);
            $foundId = $stmt->fetchColumn();
            if ($foundId) {
                return (int)$foundId;
            }
        }

        return null;
    }

    public function create(array $data): int {
        $codigo = $this->generateNextCode();
        $qrToken = bin2hex(random_bytes(32)); // Token seguro de 64 chars para QR
        $usuarioId = $this->resolverUsuarioId($data);

        $sql = "INSERT INTO afiliados (
                    usuario_id, codigo_afiliado, qr_token, documento_tipo, documento_numero,
                    nombres, apellidos, fecha_nacimiento, telefono,
                    contacto_emergencia, telefono_emergencia,
                    fecha_inscripcion, estado, meta_semanal_dias
                ) VALUES (
                    :usuario_id, :codigo, :qr_token, :doc_tipo, :doc_num,
                    :nombres, :apellidos, :fecha_nac, :telefono,
                    :contacto_em, :tel_em,
                    :fecha_ins, :estado, :meta_semanal
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':usuario_id'   => $usuarioId,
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
        $usuarioId = array_key_exists('usuario_id', $data)
            ? ($data['usuario_id'] ? (int)$data['usuario_id'] : null)
            : $this->resolverUsuarioId($data);

        $sql = "UPDATE afiliados SET
                    usuario_id = :usuario_id,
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
            ':usuario_id'   => $usuarioId,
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
