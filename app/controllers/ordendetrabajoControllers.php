<?php

require_once __DIR__ . "/../models/ordendetrabajo.php";

class ordendetrabajoControllers
{
    public function index()
    {
        $ordendetrabajoModel = new ordendetrabajo();

        try {
            $ordenes = $ordendetrabajoModel->getAll();
        } catch (PDOException) {
            echo "No se encontraron ordenes de trabajo";
        }

        require_once __DIR__ . "/../views/ordendetrabajo/index.php";
    }
     public function crear()
    {
        require_once __DIR__ . "/../views/ordendetrabajo/crear.php";
    }

    public function guardar()
    {
       $fechaIngreso = $_POST['fechaIngreso'];
       $fechaEntrega = $_POST['fechaEntrega'];
       $idVehiculo = $_POST['idVehiculo'];
       $idUsuario = $_POST['idUsuario'];
       $estado = $_POST['estado'];

       $ordendetrabajo = new ordendetrabajo();
       $resultado = $ordendetrabajo->guardar($fechaIngreso, $fechaEntrega, $idVehiculo, $idUsuario, $estado);
       if ($resultado) {
           echo "Orden de trabajo guardada correctamente.";
       } else {
           echo "Error al guardar la orden de trabajo.";
       }
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $modeloOrdendetrabajo=new ordendetrabajo();
        $ordendetrabajo=$modeloOrdendetrabajo->GetByid($id);

        require_once __DIR__ . "/../views/ordendetrabajo/editar.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $fechaIngreso = $_POST['fechaIngreso'];
        $fechaEntrega = $_POST['fechaEntrega'];
        $idVehiculo = $_POST['idVehiculo'];
        $idUsuario = $_POST['idUsuario'];
        $estado = $_POST['estado'];

        $ordendetrabajoModel = new ordendetrabajo();
        $resultado = $ordendetrabajoModel->actualizar($id, $fechaIngreso, $fechaEntrega, $idVehiculo, $idUsuario, $estado);

        if ($resultado) {
            echo "Orden de trabajo actualizada correctamente.";
            $this->index();
        } else {
            echo "Error al actualizar la orden de trabajo.";
        }
    }

    public function eliminar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $ordendetrabajoModel = new ordendetrabajo();
            $resultado = $ordendetrabajoModel->eliminar($id);

            if ($resultado) {
                header("Location: /ordendetrabajo");
                exit;
            }
        }

        echo "Error al eliminar la orden de trabajo.";
        
    }
}
?>