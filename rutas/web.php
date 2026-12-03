<?php
$rutas=[
    
    'GET'=>[
        '/usuario'=>['usuarioControllers','index'],
        '/crear/usuario'=>['usuarioControllers','crear'],
        '/editar/usuario'=>['usuarioControllers','editar'],

        '/vehiculo'=>['vehiculoControllers','index'],
        '/crear/vehiculo'=>['vehiculoControllers','crear'],
        '/editar/vehiculo'=>['vehiculoControllers','editar'],

        '/ordendetrabajo'=>['ordendetrabajoControllers','index'],
        '/crear/ordendetrabajo'=>['ordendetrabajoControllers','crear'],
        '/editar/ordendetrabajo'=>['ordendetrabajoControllers','editar'],
    ],
    'POST'=>[
        '/usuario'=>['usuarioControllers','guardar'],
        '/actualizar/usuario'=>['usuarioControllers','actualizar'],
        '/eliminar/usuario'=>['usuarioControllers','eliminar'],

        '/vehiculo'=>['vehiculoControllers','guardar'],
        '/actualizar/vehiculo'=>['vehiculoControllers','actualizar'],
        '/eliminar/vehiculo'=>['vehiculoControllers','eliminar'],

        '/ordendetrabajo'=>['ordendetrabajoControllers','guardar'],
        '/actualizar/ordendetrabajo'=>['ordendetrabajoControllers','actualizar'],
        '/eliminar/ordendetrabajo'=>['ordendetrabajoControllers','eliminar'],
    ]
];

return $rutas;
?>