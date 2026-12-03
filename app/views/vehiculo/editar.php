<H1>Actualizando Vehiculo</H1>
<form action="/actualizar/vehiculo" method="POST">
    <input type="hidden" name="id" value="<?= $vehiculo->id ?>">
    <label>Placa:</label>
    <input type="text" name="placa" value="<?= $vehiculo->placa ?>">
    <label>Marca:</label>
    <input type="text" name="marca" value="<?= $vehiculo->marca ?>">
    <label>Modelo:</label>
    <input type="text" name="modelo" value="<?= $vehiculo->modelo ?>">
    <label>Color:</label>
    <input type="text" name="color" value="<?= $vehiculo->color ?>">
    <button type="submit">Actualizar</button>
</form>