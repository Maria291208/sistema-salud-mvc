<?php
namespace Model;
require_once __DIR__ . '/../includes/app.php';

class ActivaModelo {
    public static $db;
    protected static $tabla;
    protected static $columnasDB = [];

    public static function setDB($baseDatos) {
        self::$db = $baseDatos; // usar la conexión recibida
    }

    public static function listar() {
        $query = "SELECT * FROM " . static::$tabla;
        $res = self::$db->query($query);
        $data = [];
        if ($res) $data = $res->fetch_all(MYSQLI_ASSOC);
        return $data;
    }

    public function crear() {
        $atributos = $this->pasar();
        $query = "INSERT INTO " . static::$tabla . " (";
        $query .= join(', ', array_keys($atributos)) . ") VALUES ('";
        $query .= join("', '", array_values($atributos)) . "')";
        return self::$db->query($query);
    }

    public function pasar() {
        $resultado = [];
        foreach($this as $k => $v){
            $resultado[$k] = self::$db->escape_string((string)$v);
        }
        return $resultado;
    }
}
