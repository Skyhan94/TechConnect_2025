<?php
    require 'controllers/EstudianteController.php';

    $controller = new EstudianteController();

    $action = $_GET['action'] ?? 'read';
    $id_estudiante = $_GET['id_estudiante'] ?? null;

    switch($action){
        case 'create':
            $controller->crear();
            break;

        case 'read':
            $controller->leer();
            break;

        case 'update':
            $controller->actualizar($id_estudiante);
            break;

        case 'delete':
            $controller->eliminar($id_estudiante);
            break;
        
        default:
        $controller->leer();
        break;
    }

?>