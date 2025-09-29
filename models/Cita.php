<?php
namespace Model;

class Cita extends ActivaModelo {
    protected static $tabla = 'citas';
    protected static $columnasDB = ['usuario_id','medico_id','fecha','hora','motivo','estado'];

    public $usuario_id;
    public $medico_id;
    public $fecha;   // 'Y-m-d'
    public $hora;    // 'H:i'
    public $motivo;
    public $estado;

    public function __construct($args = [])
    {
        $this->usuario_id = $args['usuario_id'] ?? null;
        $this->medico_id  = $args['medico_id'] ?? null;
        $this->fecha      = $args['fecha'] ?? '';
        $this->hora       = $args['hora'] ?? '';
        $this->motivo     = $args['motivo'] ?? '';
        $this->estado     = $args['estado'] ?? 'pendiente';
    }

    /** Evita choque de horario para un médico */
    public static function existeConflicto(int $medico_id, string $fecha, string $hora): bool {
        $m = self::$db;
        $mid = (int)$medico_id;
        $f = $m->escape_string($fecha);
        $h = $m->escape_string($hora);
        $q = "SELECT id FROM " . static::$tabla . "
              WHERE medico_id = $mid AND fecha = '$f' AND hora = '$h' LIMIT 1";
        $r = $m->query($q);
        return $r && $r->num_rows > 0;
    }

    /** Inserta una cita pendiente */
    public function reservar(): bool {
        $m = self::$db;
        $uid = (int)$this->usuario_id;
        $mid = (int)$this->medico_id;
        $f   = $m->escape_string($this->fecha);
        $h   = $m->escape_string($this->hora);
        $mot = $m->escape_string($this->motivo);
        $q = "INSERT INTO " . static::$tabla . " (usuario_id, medico_id, fecha, hora, motivo, estado)
              VALUES ($uid, $mid, '$f', '$h', '$mot', 'pendiente')";
        return $m->query($q);
    }

    /** Siguiente cita del usuario (futura, incluida hoy) */
    public static function proximaPorUsuario(int $usuario_id): ?array {
        $uid = (int)$usuario_id;
        $q = "SELECT c.*, m.nombre AS medico, e.nombre AS especialidad
              FROM citas c
              JOIN medicos m ON c.medico_id = m.id
              JOIN especialidades e ON m.especialidad_id = e.id
              WHERE c.usuario_id = $uid
                AND (c.fecha > CURDATE() OR (c.fecha = CURDATE() AND c.hora >= CURTIME()))
              ORDER BY c.fecha ASC, c.hora ASC
              LIMIT 1";
        $r = self::$db->query($q);
        return ($r && $r->num_rows) ? $r->fetch_assoc() : null;
    }

    /** Listado completo con joins (para Admin) */
    public static function listarTodasConJoin(): array {
        $q = "SELECT c.id, c.usuario_id, c.medico_id, c.fecha, c.hora, c.estado, c.created_at,
                     u.nombre AS paciente, u.email AS email,
                     m.nombre AS medico, e.nombre AS especialidad
              FROM citas c
              JOIN usuarios u ON u.id = c.usuario_id
              JOIN medicos  m ON m.id = c.medico_id
              JOIN especialidades e ON e.id = m.especialidad_id
              ORDER BY c.fecha DESC, c.hora DESC";
        $r = self::$db->query($q);
        return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
    }

    /** Actualiza estado (admin) */
    public static function actualizarEstado(int $id, string $estado): bool {
        $id = (int)$id;
        $estado = strtolower($estado);
        if (!in_array($estado, ['pendiente','confirmada','cancelada'], true)) return false;
        $e = self::$db->escape_string($estado);
        $q = "UPDATE " . static::$tabla . " SET estado='$e' WHERE id=$id";
        return self::$db->query($q);
    }

    /** Lista de doctores con cita confirmada para paciente-fecha-hora */
    public static function doctoresElegiblesParaHistorial(int $paciente_id, string $fecha, string $hora): array {
        $m = self::$db;
        $pid = (int)$paciente_id;
        $f   = $m->escape_string($fecha);
        $h   = $m->escape_string($hora);

        $sql = "SELECT DISTINCT m.id, m.nombre
                FROM citas c
                JOIN medicos m ON m.id = c.medico_id
                WHERE c.usuario_id = $pid
                  AND c.fecha = '$f'
                  AND c.hora  = '$h'
                  AND c.estado = 'confirmada'
                ORDER BY m.nombre";
        $r = $m->query($sql);
        return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
    }

    /** Verifica que exista una cita confirmada exacta para ese doctor y ese momento */
    public static function existeCitaConfirmada(int $paciente_id, int $doctor_id, string $fecha, string $hora): bool {
        $m = self::$db;
        $pid = (int)$paciente_id;
        $did = (int)$doctor_id;
        $f   = $m->escape_string($fecha);
        $h   = $m->escape_string($hora);

        $sql = "SELECT id FROM citas
                WHERE usuario_id = $pid
                  AND medico_id  = $did
                  AND fecha = '$f'
                  AND hora  = '$h'
                  AND estado = 'confirmada'
                LIMIT 1";
        $r = $m->query($sql);
        return $r && $r->num_rows > 0;
    }
}
