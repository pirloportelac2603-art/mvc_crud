<?php

session_start();

require_once "../app/modelos/Usuario.php";

class UsuarioController {

    private $modelo;

    public function __construct(){

        $this->modelo = new Usuario();

    }

    public function login(){

        require_once "../app/vistas/login.php";

    }

    public function validar(){

        if($_POST){

            $correo = $_POST['correo'];
            $password = $_POST['password'];

            $usuario = $this->modelo->login($correo);

            if($usuario){

                if(password_verify(
                    $password,
                    $usuario['password']
                )){

                    $_SESSION['usuario'] = $usuario['nombre'];
                    $_SESSION['rol'] = $usuario['rol'];

                    if($usuario['rol'] == "admin"){

                        header("Location: index.php?action=admin");

                    }else{

                        header("Location: index.php?action=usuario");

                    }

                }else{

                    echo "Contraseña incorrecta";

                }

            }else{

                echo "Usuario no encontrado";

            }

        }

    }

    public function admin(){

        $usuarios = $this->modelo->obtenerUsuarios();

        require_once "../app/vistas/admin.php";

    }

    public function usuario(){

        $usuarios = $this->modelo->obtenerUsuarios();

        require_once "../app/vistas/usuario.php";

    }

    public function crear(){

        require_once "../app/vistas/crear.php";

    }

    public function guardar(){

        if($_POST){

            $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];
            $password = $_POST['password'];

            $this->modelo->guardar($nombre, $correo, $password);

            header("Location: index.php?action=admin");

        }

    }

    public function editar(){

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $usuario = $this->modelo->obtenerPorId($id);

        if (!$usuario) {
            header("Location: index.php?action=admin");
            exit;
        }

        require_once "../app/vistas/editar.php";

    }

    public function actualizar(){

        if($_POST){

            $id     = (int)$_POST['id'];
            $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];

            $this->modelo->actualizar($id, $nombre, $correo);

            header("Location: index.php?action=admin");
            exit;

        }

    }

    public function eliminar(){

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $this->modelo->eliminar($id);

        header("Location: index.php?action=admin");
        exit;

    }

    public function logout(){

        session_destroy();

        header("Location: index.php?action=login");
        exit;

    }

}