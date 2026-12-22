<?php
class Asistencia {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getActividades(): array {
        return $this->db->query("SELECT * FROM actividades WHERE estado = 'activo' ORDER BY id ASC")->fetchAll();
    }

    /**
     * Valida el QR del afiliado (cuando el Staff escanea), evita doble registro en < 5 min,
     * registra la asistencia, descuenta sesión si aplica, suma puntos y actualiza rango.
     */
    public function registrarPorQr(string $qrToken, int $actividadId, ?int $usuarioId): array {
        $this->db->beginTransaction();
        try {
            // 1. Buscar afiliado por token QR
            $stmtAfi = $this->db->prepare("SELECT * FROM afiliados WHERE qr_token = :token LIMIT 1");
            $stmtAfi->execute([':token' => trim($qrToken)]);
            $afiliado = $stmtAfi->fetch();

            if (!$afiliado) {
                $this->db->rollBack();
                return ['ok' => false, 'msg' => 'Código QR no reconocido.'];
            }

            if ($afiliado['estado'] !== 'activo') {
                $this->db->rollBack();
                return [
                    'ok' => false,
                    'msg' => 'Afiliado ' . $afiliado['estado'] . '. No puede ingresar.',
                    'afiliado' => $afiliado
                ];
            }

            // 2. Anti-rebote: verificar si ya ingresó en los últimos 5 minutos
            $stmtRb = $this->db->prepare(
                "SELECT id, fecha_hora_ingreso FROM asistencias
                 WHERE afiliado_id = :id AND fecha_hora_ingreso >= (NOW() - INTERVAL 5 MINUTE)
                 ORDER BY id DESC LIMIT 1"
            );
            $stmtRb->execute([':id' => $afiliado['id']]);
            if ($stmtRb->fetch()) {
                $this->db->rollBack();
                return [
                    'ok' => false,
                    'msg' => 'Ingreso duplicado evitado: ya registraste entrada hace menos de 5 minutos.',
                    'afiliado' => $afiliado
                ];
            }

            // 3. Verificar membresía vigente
            $stmtMem = $this->db->prepare(
                "SELECT m.*, p.nombre AS plan_nombre, p.tipo_duracion
                 FROM membresias m
                 INNER JOIN planes p ON m.plan_id = p.id
                 WHERE m.afiliado_id = :id
                   AND m.estado = 'activa'
                   AND m.fecha_vencimiento >= CURDATE()
                   AND (p.tipo_duracion = 'dias' OR m.sesiones_restantes > 0)
                 ORDER BY m.fecha_vencimiento DESC LIMIT 1"
            );
            $stmtMem->execute([':id' => $afiliado['id']]);
            $membresia = $stmtMem->fetch();

            if (!$membresia) {
                $this->db->rollBack();
                return [
                    'ok' => false,
                    'msg' => 'Sin membresía vigente o sin sesiones disponibles.',
                    'afiliado' => $afiliado
                ];
            }

            // 4. Obtener puntos de la actividad
            $stmtAct = $this->db->prepare("SELECT * FROM actividades WHERE id = :id LIMIT 1");
            $stmtAct->execute([':id' => $actividadId]);
            $actividad = $stmtAct->fetch();
            $puntos = (int)($actividad['puntos_asistencia'] ?? 10);

            // 5. Insertar asistencia
            $stmtIns = $this->db->prepare(
                "INSERT INTO asistencias (afiliado_id, membresia_id, actividad_id, registrado_por_usuario_id, metodo_registro)
                 VALUES (:afi, :mem, :act, :usr, 'qr')"
            );
            $stmtIns->execute([
                ':afi' => $afiliado['id'],
                ':mem' => $membresia['id'],
                ':act' => $actividadId,
                ':usr' => $usuarioId,
            ]);

            // 6. Descontar sesión si es plan por sesiones
            if ($membresia['tipo_duracion'] === 'sesiones') {
                $stmtSes = $this->db->prepare(
                    "UPDATE membresias SET sesiones_restantes = sesiones_restantes - 1 WHERE id = :id"
                );
                $stmtSes->execute([':id' => $membresia['id']]);
            }

            // 7. Actualizar contador de entrenamientos y puntos del afiliado
            $nuevosEntrenamientos = (int)$afiliado['entrenamientos_totales'] + 1;
            $nuevosPuntos = (int)$afiliado['puntos_totales'] + $puntos;

            // Calcular nuevo rango si aplica
            $stmtRango = $this->db->prepare(
                "SELECT id, nombre FROM rangos
                 WHERE entrenamientos_requeridos <= :ent
                 ORDER BY entrenamientos_requeridos DESC LIMIT 1"
            );
            $stmtRango->execute([':ent' => $nuevosEntrenamientos]);
            $rangoAlcanzado = $stmtRango->fetch();
            $nuevoRangoId = $rangoAlcanzado ? (int)$rangoAlcanzado['id'] : $afiliado['rango_actual_id'];

            $stmtUpd = $this->db->prepare(
                "UPDATE afiliados
                 SET entrenamientos_totales = :ent,
                     puntos_totales = :pts,
                     rango_actual_id = :rango
                 WHERE id = :id"
            );
            $stmtUpd->execute([
                ':ent'   => $nuevosEntrenamientos,
                ':pts'   => $nuevosPuntos,
                ':rango' => $nuevoRangoId,
                ':id'    => $afiliado['id'],
            ]);

            $this->db->commit();

            return [
                'ok' => true,
                'msg' => 'Ingreso registrado correctamente.',
                'afiliado' => [
                    'nombre' => $afiliado['nombres'] . ' ' . $afiliado['apellidos'],
                    'codigo' => $afiliado['codigo_afiliado'],
                    'plan'   => $membresia['plan_nombre'],
                    'entrenamientos' => $nuevosEntrenamientos,
                    'puntos_sumados' => $puntos,
                    'rango' => $rangoAlcanzado['nombre'] ?? 'Inicial',
                ]
            ];
        } catch (Throwable $e) {
            $this->db->rollBack();
            return ['ok' => false, 'msg' => 'Error interno al registrar la asistencia.'];
        }
    }

    /**
     * Obtiene el QR único del día de hoy; si aún no existe, lo genera automáticamente.
     * Uso exclusivo del Administrador / Staff.
     */
    public function obtenerOGenerarQrDiario(int $adminUserId, int $actividadId = 1): array {
        $hoy = date('Y-m-d');

        $stmt = $this->db->prepare("SELECT * FROM qr_diarios WHERE fecha = :fecha LIMIT 1");
        $stmt->execute([':fecha' => $hoy]);
        $qr = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($qr) {
            return $qr;
        }

        // Token corto y único para facilitar la lectura desde cualquier celular
        $token = 'ATLAS-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $insert = $this->db->prepare(
            "INSERT INTO qr_diarios (fecha, token, actividad_id, creado_por_usuario_id)
             VALUES (:fecha, :token, :actividad_id, :admin_id)"
        );
        $insert->execute([
            ':fecha'        => $hoy,
            ':token'        => $token,
            ':actividad_id' => $actividadId,
            ':admin_id'     => $adminUserId,
        ]);

        $stmt->execute([':fecha' => $hoy]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Registra la asistencia del afiliado autenticado al escanear el QR diario del club.
     * Valida que el token sea del día actual, evita duplicados el mismo día,
     * descuenta sesión si aplica, suma puntos y actualiza rango.
     */
    public function registrarAsistenciaPorQrDiario(int $userId, string $tokenEscaneado): array {
        $hoy = date('Y-m-d');
        $tokenEscaneado = trim($tokenEscaneado);

        $this->db->beginTransaction();
        try {
            // 1. Buscar el perfil de afiliado vinculado al usuario en sesión
            $stmtAfi = $this->db->prepare("SELECT * FROM afiliados WHERE usuario_id = :uid LIMIT 1");
            $stmtAfi->execute([':uid' => $userId]);
            $afiliado = $stmtAfi->fetch();

            if (!$afiliado) {
                $this->db->rollBack();
                return ['ok' => false, 'msg' => 'Tu usuario no está vinculado a un perfil de afiliado.'];
            }

            if ($afiliado['estado'] !== 'activo') {
                $this->db->rollBack();
                return ['ok' => false, 'msg' => 'Tu perfil está ' . $afiliado['estado'] . '. No puedes registrar asistencia.'];
            }

            // 2. Validar que el QR diario exista y corresponda al día de hoy
            $stmtQr = $this->db->prepare(
                "SELECT * FROM qr_diarios WHERE token = :token AND fecha = :hoy LIMIT 1"
            );
            $stmtQr->execute([':token' => $tokenEscaneado, ':hoy' => $hoy]);
            $qr = $stmtQr->fetch();

            if (!$qr) {
                $this->db->rollBack();
                return ['ok' => false, 'msg' => 'El código QR no es válido o ya venció (no corresponde al día de hoy).'];
            }

            // 3. Evitar doble asistencia el mismo día
            $stmtDup = $this->db->prepare(
                "SELECT id FROM asistencias
                 WHERE afiliado_id = :aid AND DATE(fecha_hora_ingreso) = :hoy
                 LIMIT 1"
            );
            $stmtDup->execute([':aid' => $afiliado['id'], ':hoy' => $hoy]);
            if ($stmtDup->fetchColumn()) {
                $this->db->rollBack();
                return ['ok' => false, 'msg' => 'Ya registraste tu asistencia el día de hoy.'];
            }

            // 4. Verificar membresía vigente
            $stmtMem = $this->db->prepare(
                "SELECT m.*, p.nombre AS plan_nombre, p.tipo_duracion
                 FROM membresias m
                 INNER JOIN planes p ON m.plan_id = p.id
                 WHERE m.afiliado_id = :id
                   AND m.estado = 'activa'
                   AND m.fecha_vencimiento >= CURDATE()
                   AND (p.tipo_duracion = 'dias' OR m.sesiones_restantes > 0)
                 ORDER BY m.fecha_vencimiento DESC LIMIT 1"
            );
            $stmtMem->execute([':id' => $afiliado['id']]);
            $membresia = $stmtMem->fetch();

            if (!$membresia) {
                $this->db->rollBack();
                return ['ok' => false, 'msg' => 'No tienes una membresía vigente o sesiones disponibles.'];
            }

            // 5. Obtener puntos de la actividad asociada al QR diario
            $actividadId = (int)($qr['actividad_id'] ?: 1);
            $stmtAct = $this->db->prepare("SELECT * FROM actividades WHERE id = :id LIMIT 1");
            $stmtAct->execute([':id' => $actividadId]);
            $actividad = $stmtAct->fetch();
            $puntos = (int)($actividad['puntos_asistencia'] ?? 10);

            // 6. Insertar asistencia
            $stmtIns = $this->db->prepare(
                "INSERT INTO asistencias (afiliado_id, membresia_id, actividad_id, registrado_por_usuario_id, metodo_registro, observaciones)
                 VALUES (:afi, :mem, :act, :usr, 'qr', :obs)"
            );
            $stmtIns->execute([
                ':afi' => $afiliado['id'],
                ':mem' => $membresia['id'],
                ':act' => $actividadId,
                ':usr' => $userId,
                ':obs' => 'Auto-registro QR diario ' . $hoy,
            ]);

            // 7. Descontar sesión si es plan por sesiones
            if ($membresia['tipo_duracion'] === 'sesiones') {
                $stmtSes = $this->db->prepare(
                    "UPDATE membresias SET sesiones_restantes = sesiones_restantes - 1 WHERE id = :id"
                );
                $stmtSes->execute([':id' => $membresia['id']]);
            }

            // 8. Actualizar contador de entrenamientos, puntos y rango del afiliado
            $nuevosEntrenamientos = (int)$afiliado['entrenamientos_totales'] + 1;
            $nuevosPuntos = (int)$afiliado['puntos_totales'] + $puntos;

            $stmtRango = $this->db->prepare(
                "SELECT id, nombre FROM rangos
                 WHERE entrenamientos_requeridos <= :ent
                 ORDER BY entrenamientos_requeridos DESC LIMIT 1"
            );
            $stmtRango->execute([':ent' => $nuevosEntrenamientos]);
            $rangoAlcanzado = $stmtRango->fetch();
            $nuevoRangoId = $rangoAlcanzado ? (int)$rangoAlcanzado['id'] : $afiliado['rango_actual_id'];

            $stmtUpd = $this->db->prepare(
                "UPDATE afiliados
                 SET entrenamientos_totales = :ent,
                     puntos_totales = :pts,
                     rango_actual_id = :rango
                 WHERE id = :id"
            );
            $stmtUpd->execute([
                ':ent'   => $nuevosEntrenamientos,
                ':pts'   => $nuevosPuntos,
                ':rango' => $nuevoRangoId,
                ':id'    => $afiliado['id'],
            ]);

            $this->db->commit();

            return [
                'ok' => true,
                'msg' => '¡Asistencia registrada con éxito! +' . $puntos . ' pts.',
                'afiliado' => [
                    'nombre' => $afiliado['nombres'] . ' ' . $afiliado['apellidos'],
                    'codigo' => $afiliado['codigo_afiliado'],
                    'plan'   => $membresia['plan_nombre'],
                    'entrenamientos' => $nuevosEntrenamientos,
                    'puntos_sumados' => $puntos,
                    'rango' => $rangoAlcanzado['nombre'] ?? 'Inicial',
                ]
            ];
        } catch (Throwable $e) {
            $this->db->rollBack();
            return ['ok' => false, 'msg' => 'Error interno al registrar la asistencia.'];
        }
    }

    public function getUltimasAsistencias(int $limit = 10): array {
        $sql = "SELECT asis.fecha_hora_ingreso, a.codigo_afiliado, a.nombres, a.apellidos,
                       act.nombre AS actividad_nombre
                FROM asistencias asis
                INNER JOIN afiliados a ON asis.afiliado_id = a.id
                INNER JOIN actividades act ON asis.actividad_id = act.id
                ORDER BY asis.fecha_hora_ingreso DESC
                LIMIT " . (int)$limit;
        return $this->db->query($sql)->fetchAll();
    }

    public function getResumenDashboard(): array {
        $kpis = [
            'afiliados_activos' => (int)$this->db->query("SELECT COUNT(*) FROM afiliados WHERE estado = 'activo'")->fetchColumn(),
            'asistencias_hoy'   => (int)$this->db->query("SELECT COUNT(*) FROM asistencias WHERE DATE(fecha_hora_ingreso) = CURDATE()")->fetchColumn(),
            'ingresos_mes'      => (float)$this->db->query("SELECT COALESCE(SUM(monto), 0) FROM pagos WHERE MONTH(fecha_pago) = MONTH(CURDATE()) AND YEAR(fecha_pago) = YEAR(CURDATE())")->fetchColumn(),
            'por_vencer'        => (int)$this->db->query("SELECT COUNT(*) FROM membresias WHERE estado = 'activa' AND fecha_vencimiento BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)")->fetchColumn(),
        ];

        $sqlChart = "SELECT DATE(fecha_hora_ingreso) AS fecha, COUNT(*) AS total
                     FROM asistencias
                     WHERE fecha_hora_ingreso >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                     GROUP BY DATE(fecha_hora_ingreso)
                     ORDER BY fecha ASC";
        $serie = $this->db->query($sqlChart)->fetchAll();

        return ['kpis' => $kpis, 'serie' => $serie];
    }
}
