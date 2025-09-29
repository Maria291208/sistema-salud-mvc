<?php
namespace MVC;

class Router {
    public function __construct(){}

    public array $getRoutes = [];
    public array $postRoutes = [];

    public function get(string $url, callable $fn): void { $this->getRoutes[$url]  = $fn; }
    public function post(string $url, callable $fn): void { $this->postRoutes[$url] = $fn; }

    public function ComprobarRutas(): void
    {
        $urlActual = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

        // Recorta el prefijo (p. ej. /MVC/public). Con php -S y -t public esto será ''
        $base = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        if ($base && $base !== '/' && strpos($urlActual, $base) === 0) {
            $urlActual = substr($urlActual, strlen($base));
            if ($urlActual === '') $urlActual = '/';
        }

        $metodo = $_SERVER['REQUEST_METHOD'];
        $fn = $metodo === 'GET'
            ? ($this->getRoutes[$urlActual] ?? null)
            : ($this->postRoutes[$urlActual] ?? null);

        if ($fn) {
            call_user_func($fn, $this);
        } else {
            http_response_code(404);
            echo "<h3>Pagina no encontrada</h3>";
        }
    }

    public function render(string $ubicacion, array $datos = []): void
    {
        foreach($datos as $key => $value){ $$key = $value; }
        ob_start();
        include __DIR__ . "/views/$ubicacion.php";
        $contenido = ob_get_clean();
        include __DIR__ . "/views/layout.php";
    }
}
