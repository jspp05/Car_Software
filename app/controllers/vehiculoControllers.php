<?php

require_once __DIR__ . "/../models/vehiculo.php";

class vehiculoControllers
{
    public function index()
    {
        $vehiculoModel = new Vehiculo();

        try {
            $vehiculos = $vehiculoModel->getAll();
        } catch (PDOException) {
            echo "No se encontraron vehiculos";
        }

        require_once __DIR__ . "/../views/vehiculo/index.php";
    }

    public function crear()
    {
        require_once __DIR__ . "/../views/vehiculo/crear.php";
    }

    public function guardar()
    {
       $placa = $_POST['placa'];
       $marca = $_POST['marca'];
       $modelo = $_POST['modelo'];
       $color = $_POST['color'];

       $vehiculo = new Vehiculo();
       $resultado = $vehiculo->guardar($placa, $marca, $modelo, $color);
       if ($resultado) {
           echo "Vehiculo guardado correctamente.";
       } else {
           echo "Error al guardar el vehiculo.";
       }
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $modeloVehiculo=new Vehiculo();
        $vehiculo=$modeloVehiculo->getByid($id);

        require_once __DIR__ . "/../views/vehiculo/editar.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $placa = $_POST['placa'];
        $marca = $_POST['marca'];
        $modelo = $_POST['modelo'];
        $color = $_POST['color'];

        $vehiculoModel = new Vehiculo();
        $resultado = $vehiculoModel->actualizar($id, $placa, $marca, $modelo, $color);

        if ($resultado) {
            echo "Vehiculo actualizado correctamente.";
            $this->index();
        } else {
            echo "Error al actualizar el vehiculo.";
        }
    }

    public function eliminar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $vehiculoModel = new Vehiculo();
            $resultado = $vehiculoModel->eliminar($id);
            if ($resultado) {
                header("Location: /vehiculo");
                exit;
            } 
        }

    }
}
?>