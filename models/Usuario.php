<?php
namespace Model;

class Usuario extends ActivaModelo {
    protected static $tabla = 'usuarios';
    protected static $columnasDB = ['id','nombre','email','password','rol','created_at'];

    public $id;
    public $nombre;
    public $email;
    public $password;
    public $rol;
    public $autenticado = false;
    public static $errores = [];

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->email = $args['email'] ?? '';
        $this->password = $args['password'] ?? '';
        $this->rol = $args['rol'] ?? 'paciente';
    }

    public function validar(): array {
        self::$errores = [];
        if(!$this->nombre)   self::$errores[] = "El nombre es obligatorio";
        if(!$this->email)    self::$errores[] = "El email es obligatorio";
        if(!$this->password) self::$errores[] = "La contraseña es obligatoria";
        return self::$errores;
    }

    public function yaExisteEmail(): bool {
        $email = self::$db->escape_string($this->email);
        $sql = "SELECT id FROM " . static::$tabla . " WHERE email = '$email' LIMIT 1";
        $res = self::$db->query($sql);
        return $res && $res->num_rows > 0;
    }

    public function registrar(): bool {
        $nombre = self::$db->escape_string($this->nombre);
        $email  = self::$db->escape_string($this->email);
        $hash   = password_hash($this->password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO " . static::$tabla . " (nombre, email, password, rol)
                VALUES ('$nombre', '$email', '$hash', 'paciente')";
        return self::$db->query($sql);
    }

    public function existeUsuario() {
        $email = self::$db->escape_string($this->email);
        $sql = "SELECT * FROM " . static::$tabla . " WHERE email = '$email' LIMIT 1";
        $res = self::$db->query($sql);
        if(!$res || !$res->num_rows){
            self::$errores[] = 'El usuario no existe';
            return null;
        }
        return $res;
    }

    public function comprobarPassword($resultado): bool {
        $usuario = $resultado->fetch_object();
        if(!$usuario){
            self::$errores[] = 'Usuario inválido';
            return false;
        }
        $ok = password_verify(trim($this->password), $usuario->password);
        if($ok){
            $this->autenticado = true;
            $this->id = (int)$usuario->id;      // ← MUY IMPORTANTE
            $this->nombre = $usuario->nombre;
            $this->rol = $usuario->rol;
        } else {
            self::$errores[] = 'El password es incorrecto';
        }
        return $this->autenticado;
    }

    public function autenticar() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['usuario_id'] = (int)$this->id;   // ← GUARDA EL ID
        $_SESSION['usuario']    = $this->email;
        $_SESSION['nombre']     = $this->nombre;
        $_SESSION['rol']        = $this->rol;
        $_SESSION['login']      = true;
        header('Location: ' . BASE . '/inicio');
        exit;
    }

    public static function idPorEmail(string $email): ?int {
        $e = self::$db->escape_string($email);
        $sql = "SELECT id FROM " . static::$tabla . " WHERE email = '$e' LIMIT 1";
        $res = self::$db->query($sql);
        if ($res && ($row = $res->fetch_assoc())) return (int)$row['id'];
        return null;
    }

    public static function getErrores() { return self::$errores; }
}
