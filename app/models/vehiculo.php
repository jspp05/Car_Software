<?php

require_once __DIR__ ."/../../config/Database.php";

class Vehiculo{
    private $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->conectar();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM vehiculo";
        $consulta = $this->connection->query($sql);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);

    }

    public function guardar($placa, $marca, $modelo, $color)
    {
        try {
        $sql = 
        "INSERT INTO vehiculo (placa, marca, modelo, color) VALUES (:placa, :marca, :modelo, :color)";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":placa", $placa);
        $consulta->bindParam(":marca", $marca);
        $consulta->bindParam(":modelo", $modelo);
        $consulta->bindParam(":color", $color);

        return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al guardar el vehiculo:";
        }
    }

    public function getByid($id)
    {
            $sql="SELECT * FROM vehiculo WHERE id=:id";
            $consulta = $this->connection->prepare($sql);
            $consulta -> bindParam(":id", $id);
            $consulta->execute();
            return $consulta->fetch(PDO::FETCH_OBJ);
    }

    public function actualizar($id, $placa, $marca, $modelo, $color)
    {
        try{
            $sql = "UPDATE vehiculo SET
            placa=:placa,
            marca=:marca,
            modelo=:modelo,
            color=:color
            WHERE id=:id";

            $consulta=$this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            $consulta->bindParam(":placa", $placa);
            $consulta->bindParam(":marca", $marca);
            $consulta->bindParam(":modelo", $modelo);
            $consulta->bindParam(":color", $color);
            return $consulta->execute();
        } catch(PDOException){
            echo "Error al actualizar el vehiculo";
        }
    }

    public function eliminar($id)
    {
        try{
            $sql = "DELETE FROM vehiculo WHERE id=:id";
            $consulta = $this->connection->prepare($sql);
            $consulta -> bindParam(":id",$id);
            return $consulta->execute();
        } catch(PDOException $e){
            echo "Error al eliminar el vehiculo" . $e -> getMessage();
            return false;
        }
    }
}
