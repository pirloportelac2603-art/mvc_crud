<?php
require_once "../app/modelos/Usuario.php";
class UsuarioController {
    private $modelo;
    public function __construct() {
        $this->modelo = new Usuario();
    }
    public function crear() {
        require_once "../app/vistas/crear.php";
    }
    public function guardar() {
        if ($_POST) {
            $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];
            $password = $_POST['password'];
            $this->modelo->guardar($nombre, $correo, $password);
            header("Location: index.php?action=index");
        }
    }
    public function index() {
        $usuarios = $this->modelo->obtenerUsuarios();
        require_once "../app/vistas/index.php";
    }
    public function editar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $usuario = $this->modelo->obtenerPorId($id);
        if (!$usuario) {
            header("Location: index.php?action=index");
            exit;
        }
        require_once "../app/vistas/editar.php";
    }
    public function actualizar() {
        if ($_POST) {
            $id     = (int)$_POST['id'];
            $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];
            $this->modelo->actualizar($id, $nombre, $correo);
            header("Location: index.php?action=index");
            exit;
        }
    }
    public function eliminar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $this->modelo->eliminar($id);
        header("Location: index.php?action=index");
        exit;
    }
}