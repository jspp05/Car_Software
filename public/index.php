<?php
require_once __DIR__ . "/../app/controllers/usuarioControllers.php";
require_once __DIR__ . "/../app/controllers/ordendetrabajoControllers.php";
require_once __DIR__ . "/../app/controllers/vehiculoControllers.php";
$rutas = require dirname(__DIR__) . '/rutas/web.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI']; 
$ruta = parse_url($uri, PHP_URL_PATH);

$enrutamiento = $rutas[$method][$ruta] ?? null;

if ($enrutamiento !== null) {
    $nControlador = $enrutamiento[0];
    $nMetodo = $enrutamiento[1];
    $controlador = new $nControlador();
    $controlador->$nMetodo();
} else {
    echo "Error 404: Ruta no encontrada";
}
?>