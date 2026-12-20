<?php
class Usuario {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function findByEmail(string $email): ?array {
        $sql = "SELECT u.id, u.rol_id, u.email, u.password_hash, u.estado,
                       r.nombre AS rol_nombre
                FROM usuarios u
                INNER JOIN roles r ON u.rol_id = r.id
                WHERE u.email = :email
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function updateLastAccess(int $userId): void {
        $sql = "UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $userId]);
    }

    public function emailExists(string $email): bool {
        $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        return (bool)$stmt->fetch();
    }

    public function create(int $rolId, string $email, string $plainPassword): int {
        $hash = password_hash($plainPassword, PASSWORD_BCRYPT);
        $sql = "INSERT INTO usuarios (rol_id, email, password_hash, estado)
                VALUES (:rol_id, :email, :password_hash, 'activo')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':rol_id'        => $rolId,
            ':email'         => $email,
            ':password_hash' => $hash,
        ]);
        return (int)$this->db->lastInsertId();
    }
}
