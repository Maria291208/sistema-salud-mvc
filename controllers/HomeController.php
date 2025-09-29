<?php
namespace Controllers;

use MVC\Router;

class HomeController {
    // Protege rutas privadas
    private static function requireLogin(): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['login'])) {
            header('Location: ' . BASE . '/login'); exit;
        }
    }

    public static function inicio(Router $router): void {
        self::requireLogin();
        $router->render('home/inicio', []);
    }

    //Placeholder que ya tenías; la vista real de servicios está en ServicioController 
    public static function servicios(Router $router): void {
        self::requireLogin();
        $router->render('home/servicios', []);
    }
    public static function nosotros(\MVC\Router $router): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['login'])) { header('Location: ' . BASE . '/login'); exit; }
    $router->render('home/nosotros', []);
}


    public static function contacto(\MVC\Router $router): void {
    // proteger ruta
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['login'])) {
        header('Location: ' . BASE . '/login'); exit;
    }

    $errores = [];
    $exito   = false;

    // Para repoblar el form si hay errores
    $data = [
        'nombre'   => '',
        'email'    => '',
        'telefono' => '',
        'asunto'   => '',
        'mensaje'  => ''
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Sanitizar
        $post = filter_input_array(INPUT_POST, [
            'nombre'   => FILTER_UNSAFE_RAW,
            'email'    => FILTER_SANITIZE_EMAIL,
            'telefono' => FILTER_UNSAFE_RAW,
            'asunto'   => FILTER_UNSAFE_RAW,
            'mensaje'  => FILTER_UNSAFE_RAW
        ]) ?? [];
        $data = array_map('trim', $post);

        // Validar
        if ($data['nombre'] === '') $errores[] = 'El nombre es obligatorio.';
        if ($data['email']  === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errores[] = 'Email inválido.';
        if ($data['mensaje'] === '') $errores[] = 'El mensaje es obligatorio.';
        if (strlen($data['mensaje']) > 1000) $errores[] = 'El mensaje no debe exceder 1000 caracteres.';

        if (empty($errores)) {
            // Carpeta fuera de /public
            $storageDir = dirname(__DIR__) . '/storage/contactos';
            if (!is_dir($storageDir)) {
                @mkdir($storageDir, 0775, true);
            }
            $file = $storageDir . '/consultas-' . date('Y-m') . '.txt';

            // Texto a guardar
            $line  = "-------------------------------\n";
            $line .= "Fecha: " . date('Y-m-d H:i:s') . "\n";
            $line .= "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'desconocida') . "\n";
            $line .= "UsuarioID: " . ((int)($_SESSION['usuario_id'] ?? 0)) . "\n";
            foreach (['nombre','email','telefono','asunto'] as $k) {
                $line .= ucfirst($k) . ": " . $data[$k] . "\n";
            }
            $line .= "Mensaje:\n" . $data['mensaje'] . "\n\n";

            // Guardar SIN lock (append simple)
            $bytes = @file_put_contents($file, $line, FILE_APPEND);
            if ($bytes !== false) {
                $exito = true;
                // limpiar el form tras guardar
                $data = ['nombre'=>'','email'=>'','telefono'=>'','asunto'=>'','mensaje'=>''];
            } else {
                $errores[] = 'No se pudo guardar tu mensaje. Revisa permisos de la carpeta storage/contactos.';
            }
        }
    }
    

    $router->render('home/contacto', [
        'errores' => $errores,
        'exito'   => $exito,
        'data'    => $data
    ]);
}


}
