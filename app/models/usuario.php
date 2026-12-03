<?php

require_once __DIR__ ."/../../config/Database.php";

class Usuario{
    private $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->conectar();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM usuario";
        $consulta = $this->connection->query($sql);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);

    }

    public function guardar($tipo_documento, $numero_documento, $nombre_usuario, $correo, $telefono, $direccion)
    {
        try {
        $sql = 
        "INSERT INTO usuario (tipo_documento, numero_documento, nombre_usuario, correo, telefono, direccion) VALUES (:tipo_documento, :numero_documento, :nombre_usuario, :correo, :telefono, :direccion)";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":tipo_documento", $tipo_documento);
        $consulta->bindParam(":numero_documento", $numero_documento);
        $consulta->bindParam(":nombre_usuario", $nombre_usuario);
        $consulta->bindParam(":correo", $correo);
        $consulta->bindParam(":telefono", $telefono);
        $consulta->bindParam(":direccion", $direccion);

        return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al guardar el usuario";
        }
    }
    public function eliminar($id)
    {
        try{
        $sql = "DELETE FROM usuario WHERE id = :id";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":id", $id);
        return $consulta->execute();
        } catch(PDOException $e){
            echo "Error al eliminar usuario: " . $e->getMessage();
            return false;
        }
        
    }

    public function GetByid($id)
    {
        $sql="SELECT * FROM usuario WHERE id = :id";
        $consulta = $this->connection->prepare($sql);
        $consulta-> bindParam(":id", $id);
        $consulta-> execute();
        return $consulta->fetch(PDO::FETCH_OBJ);
    }

    public function actualizar($id, $tipo_documento, $numero_documento, $nombre_usuario, $telefono, $correo, $direccion)
    {
        try{
            $sql="UPDATE usuario SET
            tipo_documento=:tipo_documento,
            numero_documento=:numero_documento,
            nombre_usuario=:nombre_usuario,
            telefono=:telefono,
            correo=:correo,
            direccion=:direccion
            WHERE id=:id";
            
            $consulta=$this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            $consulta->bindParam(":tipo_documento", $tipo_documento);
            $consulta->bindParam("numero_documento", $numero_documento);
            $consulta->bindParam(":nombre_usuario", $nombre_usuario);
            $consulta->bindParam(":telefono", $telefono);
            $consulta->bindParam(":correo", $correo);
            $consulta->bindParam(":direccion", $direccion);
            return $consulta->execute();
        } catch(PDOException){
            echo "Error al actualizar el usuario";
        }
    }
}
