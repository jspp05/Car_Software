<h1>Actualizando Datos</h1>
<form action="/actualizar/usuario" method="POST">
    <input type="hidden" name="id" value="<?= $usuario->id?>">
    <label>Tipo de Documento:</label>
    <input type="text" name="tipo_documento" value="<?= $usuario->tipo_documento ?>">
    <label>Número de Documento:</label>
    <input type="text" name="numero_documento" value="<?= $usuario->numero_documento ?>">
    <label>Nombre:</label>
    <input type="text" name="nombre_usuario" value="<?= $usuario->nombre_usuario ?>">
    <label>Teléfono:</label>
    <input type="text" name="telefono" value="<?= $usuario->telefono ?>">
    <label>Correo:</label>
    <input type="email" name="correo" value="<?= $usuario->correo ?>">
    <label>Dirección:</label>
    <input type="text" name="direccion" value="<?= $usuario->direccion ?>">
    <button type="submit">Actualizar</button>
</form>