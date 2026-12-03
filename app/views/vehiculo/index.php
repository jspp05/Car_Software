<h1>Listado De vehiculo</h1>


<?php if (!empty($vehiculos)) { ?>
<table border="1">
    <tr>
        <th>id</th>
        <th>placa</th>
        <th>marca</th>
        <th>modelo</th>
        <th>color</th>
        <th>Acciones</th>

    </tr>
    <?php foreach ($vehiculos as $vehiculo): ?>
      <tr>

        <td><?= $vehiculo["id"]?> </td>
        <td><?= $vehiculo["placa"]?> </td>
        <td><?= $vehiculo["marca"]?> </td>
        <td><?= $vehiculo["modelo"]?> </td>
        <td><?= $vehiculo["color"]?> </td>
        <td><a href="/editar/vehiculo?id=<?= $vehiculo["id"] ?>">Editar</a>
          <form action="/eliminar/vehiculo" method="POST" style="display:inline"
            onsubmit="return confirm('¿Estás seguro de que deseas eliminar este vehiculo?');">
            <input type="hidden" name="id" value=<?= $vehiculo["id"] ?>>
            <button type="submit">Eliminar</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
</table>
<?php } else { ?>
    <p>No hay vehiculo disponibles.</p>
<?php } ?>