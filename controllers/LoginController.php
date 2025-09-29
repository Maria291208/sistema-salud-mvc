<?php
namespace Controllers;

use MVC\Router;
use Model\Usuario;

class LoginController {

    public static function login(Router $router): void
    {
        $errores = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $postData = filter_input_array(INPUT_POST, [
                'email' => FILTER_SANITIZE_EMAIL,
                'password' => FILTER_UNSAFE_RAW
            ]) ?? [];

            $auth = new Usuario($postData);
            if(!$auth->email)    $errores[] = "El email es obligatorio";
            if(!$auth->password) $errores[] = "La contraseña es obligatoria";

            if(empty($errores)){
                $resultado = $auth->existeUsuario();
                if(!$resultado){
                    $errores = Usuario::getErrores();
                } else {
                    if($auth->comprobarPassword($resultado)){
                        $auth->autenticar(); // redirige a BASE/inicio
                        return;
                    } else {
                        $errores = Usuario::getErrores();
                    }
                }
            }
        }

        $router->render('auth/login', ['errores' => $errores]);
    }

    public static function registro(Router $router): void
    {
        $errores = [];
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $postData = filter_input_array(INPUT_POST, [
                'nombre'   => FILTER_UNSAFE_RAW,
                'email'    => FILTER_SANITIZE_EMAIL,
                'password' => FILTER_UNSAFE_RAW
            ]) ?? [];

            $user = new Usuario($postData);
            $errores = $user->validar();

            if(empty($errores)){
                if($user->yaExisteEmail()){
                    $errores[] = 'Ese email ya está registrado';
                } else {
                    if($user->registrar()){
                        header('Location: ' . BASE . '/login');
                        exit;
                    } else {
                        $errores[] = 'No se pudo registrar. Intenta de nuevo.';
                    }
                }
            }
        }

        $router->render('auth/registro', ['errores' => $errores]);
    }

    public static function logout(): void
    {
        session_start();
        $_SESSION = [];
        session_destroy();
        header('Location: ' . BASE . '/login');
        exit;
    }
}
