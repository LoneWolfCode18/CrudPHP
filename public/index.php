<?php
/**
 * Punto de entrada principal
 * Enrutador central de la aplicación
 */

require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/middleware/auth.php';

// Redireccionar si no ha iniciado sesión
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../app/controllers/EstudianteController.php';

$controller = new EstudianteController();

// Usar acción por GET
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

switch ($action) {
    case 'index':
        $controller->index();
        break;
    case 'create':
        require_once __DIR__ . '/../app/views/estudiantes/create.php';
        break;
    case 'edit':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $estudiante = (new Estudiante())->getById($id);
        if (!$estudiante) {
            $_SESSION['error'] = 'Estudiante no encontrado';
            header('Location: index.php');
            exit;
        }
        require_once __DIR__ . '/../app/views/estudiantes/edit.php';
        break;
    case 'show':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $estudiante = (new Estudiante())->getById($id);
        if (!$estudiante) {
            $_SESSION['error'] = 'Estudiante no encontrado';
            header('Location: index.php');
            exit;
        }
        require_once __DIR__ . '/../app/views/estudiantes/show.php';
        break;
    default:
        $controller->index();
}
