<?php
namespace Model;

class Medico extends ActivaModelo {
    protected static $tabla = 'medicos';
    protected static $columnasDB = ['id','nombre','especialidad_id'];

    public $id;
    public $nombre;
    public $especialidad_id;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->especialidad_id = $args['especialidad_id'] ?? null;
    }

    public static function porEspecialidad(?int $espId): array {
        $where = $espId ? "WHERE especialidad_id = " . (int)$espId : "";
        $sql = "SELECT id, nombre, especialidad_id FROM " . static::$tabla . " $where ORDER BY nombre";
        $res = self::$db->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    public static function crearMedico(string $nombre, int $especialidad_id): bool {
        $m = self::$db;
        $n = trim($nombre);
        if ($n === '' || $especialidad_id <= 0) return false;
        $n = $m->escape_string($n);
        $eid = (int)$especialidad_id;
        return $m->query("INSERT INTO medicos (nombre, especialidad_id) VALUES ('$n',$eid)");
    }
}
