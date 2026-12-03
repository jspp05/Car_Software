<h1>Actualizando Orden de Trabajo</h1>
<form action="/actualizar/ordendetrabajo" method="POST">
    <input type="hidden" name="id" value="<?= $ordendetrabajo->id ?>">

    <label>Fecha Ingreso</label>
    <input type="date" name="fechaIngreso" value="<?= $ordendetrabajo->fechaIngreso ?>">

    <label>Fecha Entrega</label>
    <input type="date" name="fechaEntrega" value="<?= $ordendetrabajo->fechaEntrega ?>">

    <label>idVehiculo</label>
    <input type="text" name="idVehiculo" value="<?= $ordendetrabajo->idVehiculo ?>">

    <label>idUsuario</label>
    <input type="text" name="idUsuario" value="<?= $ordendetrabajo->idUsuario ?>">

    <label>Estado</label>
    <input type="text" name="estado" value="<?= $ordendetrabajo->estado ?>">

    <button type="submit">Actualizar</button>
</form>