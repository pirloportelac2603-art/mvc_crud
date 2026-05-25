<?php

require_once "../app/controladores/UsuarioController.php";

$controller = new UsuarioController();

$action = $_GET['action'] ?? 'login';

switch($action){

    case "login":
        $controller->login();
    break;

    case "validar":
        $controller->validar();
    break;

    case "admin":
        $controller->admin();
    break;

    case "usuario":
        $controller->usuario();
    break;

    case "crear":
        $controller->crear();
    break;

    case "guardar":
        $controller->guardar();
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

    case "logout":
        $controller->logout();
    break;

    default:
        echo "Página no encontrada";

}