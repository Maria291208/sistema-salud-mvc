<?php
require __DIR__ . '/../includes/app.php';

use MVC\Router;
use Controllers\ProductController;
use Controllers\LoginController;
use Controllers\HomeController;
use Controllers\ServicioController;
use Controllers\AdminController;

$router = new Router();


//Auth
$router->get('/login', [LoginController::class, 'login']);
$router->post('/login', [LoginController::class, 'login']);
$router->get('/registro', [LoginController::class, 'registro']);
$router->post('/registro', [LoginController::class, 'registro']);
$router->get('/logout', [LoginController::class, 'logout']);

//Público autenticado 
$router->get('/inicio', [HomeController::class, 'inicio']);
$router->get('/nosotros', [HomeController::class, 'nosotros']);
$router->get('/contacto', [HomeController::class, 'contacto']);
$router->post('/contacto', [HomeController::class, 'contacto']);

// Servicios (paciente)
$router->get('/servicios', [ServicioController::class, 'index']);
$router->get('/servicios/agendar', [ServicioController::class, 'agendar']);
$router->post('/servicios/agendar', [ServicioController::class, 'agendar']);

// ADMIN 
$router->get('/admin', [AdminController::class, 'index']);
$router->get('/admin/citas', [AdminController::class, 'citas']);
$router->post('/admin/citas', [AdminController::class, 'citas']);
$router->get('/admin/medicos', [AdminController::class, 'medicos']);
$router->post('/admin/medicos', [AdminController::class, 'medicos']);
$router->get('/admin/historiales', [AdminController::class, 'historiales']);
$router->post('/admin/historiales', [AdminController::class, 'historiales']); 


/* Raíz */
$router->get('/', function($r){
    session_start();
    header('Location: ' . BASE . (empty($_SESSION['login']) ? '/login' : '/inicio'));
    exit;
});

$router->ComprobarRutas();
