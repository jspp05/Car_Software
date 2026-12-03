<?php

require_once __DIR__ ."/../../config/Database.php";

class Ordendetrabajo{
    private $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->conectar();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM ordendetrabajo";
        $consulta = $this->connection->query($sql);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);

    }

    public function guardar($fechaIngreso, $fechaEntrega, $idVehiculo, $idUsuario, $estado)
    {
        try {
        $sql = 
        "INSERT INTO ordendetrabajo (fechaIngreso, fechaEntrega, idVehiculo, idUsuario, estado) VALUES (:fechaIngreso, :fechaEntrega, :idVehiculo, :idUsuario, :estado)";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":fechaIngreso", $fechaIngreso);
        $consulta->bindParam(":fechaEntrega", $fechaEntrega);
        $consulta->bindParam(":idVehiculo", $idVehiculo);
        $consulta->bindParam(":idUsuario", $idUsuario);
        $consulta->bindParam(":estado", $estado);

        return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al guardar la orden de trabajo: " . $e->getMessage();
        }
    }

    public function GetByid($id)
    {
        $sql="SELECT * FROM ordendetrabajo WHERE id=:id";
        $consulta=$this->connection->prepare($sql);
        $consulta->bindParam(":id", $id);
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_OBJ);
    }

    public function actualizar($id, $fechaIngreso, $fechaEntrega, $idVehiculo, $idUsuario, $estado)
    {
        try{
            $sql="UPDATE ordendetrabajo SET
            fechaIngreso=:fechaIngreso,
            fechaEntrega=:fechaEntrega,
            idVehiculo=:idVehiculo,
            idUsuario=:idUsuario,
            estado=:estado
            WHERE id=:id";

            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            $consulta->bindParam(":fechaIngreso", $fechaIngreso);
            $consulta->bindParam(":fechaEntrega", $fechaEntrega);
            $consulta->bindParam(":idVehiculo", $idVehiculo);
            $consulta->bindParam(":idUsuario", $idUsuario);
            $consulta->bindParam(":estado", $estado);
            return $consulta->execute();
        } catch(PDOException){
            echo "Error al actualizar la orden de trabajo";
        }
    }

    public function eliminar($id)
    {
        try{
            $sql="DELETE FROM ordendetrabajo WHERE id=:id";
            $consulta = $this->connection->prepare($sql);
            $consulta ->bindParam(":id", $id);
            return $consulta->execute();
        } catch(PDOException $e){
            echo "Error al eliminar orden de trabajo: " . $e -> getMessage();
            return false;
        }
    }
}
