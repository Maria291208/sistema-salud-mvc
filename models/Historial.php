<?php
namespace Model;

class Historial extends ActivaModelo {
    protected static $tabla = 'historiales';
    protected static $columnasDB = ['paciente_id','doctor_id','fecha','hora','descripcion'];

    public $id;
    public $paciente_id;
    public $doctor_id;
    public $fecha;        // DATE
    public $hora;         // TIME
    public $descripcion;  // TEXT

    public function __construct($args = [])
    {
        $this->id          = $args['id'] ?? null;
        $this->paciente_id = $args['paciente_id'] ?? null;
        $this->doctor_id   = $args['doctor_id'] ?? null;
        $this->fecha       = $args['fecha'] ?? '';
        $this->hora        = $args['hora'] ?? '';
        $this->descripcion = $args['descripcion'] ?? '';
    }

    //Buscar por nombre de paciente (incluye doctor)
    public static function buscarPorNombre(?string $q): array {
    $m = self::$db;
    $filtro = '';
    if ($q && trim($q) !== '') {
        $s = $m->escape_string('%'.trim($q).'%');
        $filtro = "WHERE u.nombre LIKE '$s'";
    }
    $sql = "SELECT h.id, h.paciente_id, h.doctor_id, h.fecha, h.hora, h.descripcion,
                   u.nombre AS paciente, u.email,
                   md.nombre AS doctor
            FROM historiales h
            JOIN usuarios u ON u.id = h.paciente_id
            LEFT JOIN medicos md ON md.id = h.doctor_id
            $filtro
            ORDER BY h.fecha DESC, h.hora DESC, h.id DESC";
    $res = $m->query($sql);
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}


    // Crear registro
    public static function crearRegistro(int $paciente_id, ?int $doctor_id, string $fecha, ?string $hora, string $descripcion): bool {
        $m  = self::$db;
        $pid = (int)$paciente_id;
        $did = $doctor_id ? (int)$doctor_id : 'NULL';
        $f   = $m->escape_string($fecha);
        $h   = ($hora && preg_match('/^\d{2}:\d{2}$/', $hora)) ? ("'".$m->escape_string($hora).":00'") : 'NULL';
        $d   = $m->escape_string($descripcion);

        $q = "INSERT INTO historiales (paciente_id, doctor_id, fecha, hora, descripcion)
              VALUES ($pid, $did, '$f', $h, '$d')";
        return $m->query($q);
    }
}
