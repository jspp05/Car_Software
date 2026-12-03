<?php

require_once __DIR__ . "/../app/controllers/vehiculoControllers.php";
require_once __DIR__ . "/../app/controllers/usuarioControllers.php";
require_once __DIR__ . "/../app/controllers/ordendetrabajoControllers.php";

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];
$ruta = parse_url($uri, PHP_URL_PATH);

?>

<a href="/vehiculo">Vehículos</a>
<a href="/usuario">Usuarios</a>
<a href="/ordendetrabajo">Órdenes de trabajo</a>
<a href="/crear/vehiculo">Crear Vehículo</a>
<a href="/crear/usuario">Crear Usuario</a>
<a href="/crear/ordendetrabajo">Crear Orden de Trabajo</a>

<?php
//Usuario

switch ($uri) {
    case '/usuario':
        if ($method === 'GET') {
            $usuarioController = new usuarioControllers();
            $usuarioController->index();
    }
}
switch ($uri){
    case '/usuario':
        if ($method === 'POST') {
            $usuarioController = new usuarioControllers();
            $usuarioController->guardar();
    }
}
switch ($uri) {
    case '/crear/usuario':
        if ($method === 'GET') {
            $usuarioController = new usuarioControllers();
            $usuarioController->crear();
    }
}
switch ($ruta){
    case '/editar/usuario':
        if ($method === 'GET') {
            $usuarioController = new usuarioControllers();
            $usuarioController->editar();
    }
}
switch ($ruta){
    case '/actualizar/usuario':
        if ($method === 'POST') {
            $usuarioController = new usuarioControllers();
            $usuarioController->actualizar();
    }
}
switch ($ruta){
    case '/eliminar/usuario':
        if ($method === 'POST') {
            $usuarioController = new usuarioControllers();
            $usuarioController->eliminar();
    }
}

//Vehiculo
switch ($uri) {
    case '/vehiculo':
        if ($method === 'GET') {
            $vehiculoController = new vehiculoControllers();
            $vehiculoController->index();
    }
}
switch ($uri){
    case '/vehiculo':
        if ($method === 'POST') {
            $vehiculoController = new vehiculoControllers();
            $vehiculoController->guardar();
    }
}
switch ($uri) {
    case '/crear/vehiculo':
        if ($method === 'GET') {
            $vehiculoController = new vehiculoControllers();
            $vehiculoController->crear();
    }
}
switch ($ruta){
    case '/editar/vehiculo':
        if ($method === 'GET') {
            $vehiculoController = new vehiculoControllers();
            $vehiculoController->editar();
    }
}
switch ($ruta){
    case '/actualizar/vehiculo':
        if ($method === 'POST') {
            $vehiculoController = new vehiculoControllers();
            $vehiculoController->actualizar();
    }
}
switch ($ruta){
    case '/eliminar/vehiculo':
        if ($method === 'POST') {
            $vehiculoController = new vehiculoControllers();
            $vehiculoController->eliminar();
    }
}

//Orden de trabajo
switch ($uri) {
    case '/ordendetrabajo':
        if ($method === 'GET') {
            $ordendetrabajoController = new ordendetrabajoControllers();
            $ordendetrabajoController->index();
    }
}   
switch ($uri){
    case '/ordendetrabajo':
        if ($method === 'POST') {
            $ordendetrabajoController = new ordendetrabajoControllers();
            $ordendetrabajoController->guardar();
    }
}
switch ($uri) {
    case '/crear/ordendetrabajo':
        if ($method === 'GET') {
            $ordendetrabajoController = new ordendetrabajoControllers();
            $ordendetrabajoController->crear();
    }
}
switch ($ruta){
    case '/editar/ordendetrabajo':
        if ($method === 'GET') {
            $ordendetrabajoController = new ordendetrabajoControllers();
            $ordendetrabajoController->editar();
    }
}
switch ($ruta){
    case '/actualizar/ordendetrabajo':
        if ($method === 'POST') {
            $ordendetrabajoController = new ordendetrabajoControllers();
            $ordendetrabajoController->actualizar();
    }
}
switch ($ruta){
    case '/eliminar/ordendetrabajo':
        if ($method === 'POST') {
            $ordendetrabajoController = new ordendetrabajoControllers();
            $ordendetrabajoController->eliminar();
    }
}
