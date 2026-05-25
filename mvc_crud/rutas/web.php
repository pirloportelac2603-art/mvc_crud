<?php
require_once "../app/controladores/UsuarioControlador.php";
$controller = new UsuarioController();
$action = $_GET['action'] ?? 'index';
switch($action) {
    case "crear":
        $controller->crear();
    break;
    case "guardar":
        $controller->guardar();
    break;
    case "index":
        $controller->index();
    break;
    case "editar":
        $controller->editar();
    break;
    case "actualizar":
        $controller->actualizar();
    break;
    case "eliminar":
        $controller->eliminar();
    break;
    default:
        echo "Página no encontrada";
}
