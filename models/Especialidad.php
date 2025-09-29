<?php
namespace Model;

class Especialidad extends ActivaModelo {
    protected static $tabla = 'especialidades';
    protected static $columnasDB = ['id','nombre'];

    public $id;
    public $nombre;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
    }

    public static function todas(): array {
        $sql = "SELECT id, nombre FROM " . static::$tabla . " ORDER BY nombre";
        $res = self::$db->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Crea una especialidad y retorna su id 
    public static function crearYObtenerId(string $nombre): ?int {
        $m = self::$db;
        $n = trim($nombre);
        if ($n === '') return null;
        $n = $m->escape_string($n);

        // Si ya existe, devolver id
        $ex = $m->query("SELECT id FROM especialidades WHERE nombre='$n' LIMIT 1");
        if ($ex && $ex->num_rows) return (int)$ex->fetch_assoc()['id'];

        if ($m->query("INSERT INTO especialidades (nombre) VALUES ('$n')")) {
            return (int)$m->insert_id;
        }
        return null;
    }
}
