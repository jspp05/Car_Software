<h1>Listado De Ordenes de Trabajo</h1>


<?php if (!empty($ordenes)) { ?>
<table border="1">
    <tr>
        <th>id</th>
        <th>fechaIngreso</th>
        <th>fechaEntrega</th>
        <th>idVehiculo</th>
        <th>idUsuario</th>
        <th>estado</th>
        <th>Acciones</th>

    </tr>
    <?php foreach ($ordenes as $orden): ?>
      <tr>

        <td><?= $orden["id"]?> </td>
        <td><?= $orden["fechaIngreso"]?> </td>
        <td><?= $orden["fechaEntrega"]?> </td>
        <td><?= $orden["idVehiculo"]?> </td>
        <td><?= $orden["idUsuario"]?> </td>
        <td><?= $orden["estado"]?> </td>
        <td> <a href="/editar/ordendetrabajo?id=<?= $orden["id"] ?>">Editar</a>
          <form action="/eliminar/ordendetrabajo" method="POST" style="display:inline"
            onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta orden de trabajo?');">
            <input type="hidden" name="id" value="<?= $orden["id"] ?>">
            <button type="submit">Eliminar</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
</table>
<?php } else { ?>
    <p>No hay ordenes de trabajo disponibles.</p>
<?php } ?>