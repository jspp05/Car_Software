<?php

require_once __DIR__ . "/../models/usuario.php";

class usuarioControllers
{
    public function index()
    {
        $usuarioModel = new Usuario();

        try {
            $usuarios = $usuarioModel->getAll();
        } catch (PDOException) {
            echo "No se encontraron usuarios";
        }

        require_once __DIR__ . "/../views/usuario/index.php";
    }
    public function crear()
    {
        require_once __DIR__ . "/../views/usuario/crear.php";
    }

    public function guardar()
    {
       $TipoDeDocumento = $_POST['TipoDeDocumento'];
       $numeroDocumento = $_POST['numeroDocumento'];
       $nombreUsuario = $_POST['nombreUsuario'];
       $telefono = $_POST['telefono'];
       $correo = $_POST['correo'];
       $direccion = $_POST['dirección'];

       $usuario = new Usuario();
       $resultado = $usuario->guardar($TipoDeDocumento, $numeroDocumento, $nombreUsuario, $correo, $telefono, $direccion);
       if ($resultado) {
           echo "Usuario guardado correctamente.";
       } else {
           echo "Error al guardar el usuario.";
       }
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $modeloUsuario=new Usuario();
        $usuario=$modeloUsuario->GetByid($id);

        require_once __DIR__ . "/../views/usuario/editar.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $tipoDocumento = $_POST['TipoDeDocumento'];
        $numeroDocumento = $_POST['numeroDocumento'];
        $nombreUsuario = $_POST['nombreUsuario'];
        $correo = $_POST['correo'];
        $telefono = $_POST['telefono'];
        $direccion = $_POST['dirección'];

        $usuarioModel = new Usuario();
        $resultado = $usuarioModel->actualizar($id, $tipoDocumento, $numeroDocumento, $nombreUsuario, $correo, $telefono, $direccion);
        if ($resultado) {
            echo "Usuario actualizado correctamente.";
            $this->index();
        } else {
            echo "Error al actualizar el usuario.";
        }
    }
    public function eliminar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        
        if($id){
            $usuarioModel = new Usuario();
            $resultado = $usuarioModel->eliminar($id);

            if ($resultado){
                header("Location: /usuario");
                exit();
            }
        }

        echo "Error al eliminar el usuario.";
    }
}
?>