<?php
/**
 * Controlador de Estudiantes
 * Gestiona todas las operaciones CRUD
 */

require_once __DIR__ . '/../models/Estudiante.php';
require_once __DIR__ . '/../utilities/Validator.php';
require_once __DIR__ . '/../utilities/ExcelExport.php';
require_once __DIR__ . '/../utilities/PDFExport.php';

class EstudianteController
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Estudiante();
    }

    /**
     * Listar estudiantes con paginación y búsqueda
     */
    public function index()
    {
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $orderBy = isset($_GET['orderBy']) ? $_GET['orderBy'] : 'nombre';
        $order = isset($_GET['order']) ? $_GET['order'] : 'ASC';

        $resultado = $this->modelo->getAll($page, $search, $orderBy, $order);
        $stats = $this->modelo->getStats();

        require_once __DIR__ . '/../views/estudiantes/index.php';
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        require_once __DIR__ . '/../views/estudiantes/create.php';
    }

    /**
     * Guardar nuevo estudiante
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }

        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $apellido = isset($_POST['apellido']) ? trim($_POST['apellido']) : '';
        $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
        $edad = isset($_POST['edad']) ? trim($_POST['edad']) : '';

        Validator::clearErrors();
        $valid = true;

        $valid &= Validator::validarNombre($nombre);
        $valid &= Validator::validarApellido($apellido);
        $valid &= Validator::validarCorreo($correo);
        $valid &= Validator::validarEdad($edad);

        if (!$valid) {
            $_SESSION['errors'] = Validator::getErrors();
            $_SESSION['old_data'] = $_POST;
            header('Location: ' . APP_URL . '/create.php');
            exit;
        }

        $resultado = $this->modelo->create($nombre, $apellido, $correo, (int)$edad);

        if ($resultado['success']) {
            $_SESSION['success'] = $resultado['message'];
            header('Location: ' . APP_URL . '/index.php');
        } else {
            $_SESSION['error'] = $resultado['message'];
            $_SESSION['old_data'] = $_POST;
            header('Location: ' . APP_URL . '/create.php');
        }
        exit;
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$id) {
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }

        $estudiante = $this->modelo->getById($id);

        if (!$estudiante) {
            $_SESSION['error'] = 'Estudiante no encontrado';
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }

        require_once __DIR__ . '/../views/estudiantes/edit.php';
    }

    /**
     * Actualizar estudiante
     */
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $apellido = isset($_POST['apellido']) ? trim($_POST['apellido']) : '';
        $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
        $edad = isset($_POST['edad']) ? trim($_POST['edad']) : '';

        Validator::clearErrors();
        $valid = true;

        $valid &= Validator::validarNombre($nombre);
        $valid &= Validator::validarApellido($apellido);
        $valid &= Validator::validarCorreo($correo);
        $valid &= Validator::validarEdad($edad);

        if (!$valid) {
            $_SESSION['errors'] = Validator::getErrors();
            header('Location: ' . APP_URL . '/edit.php?id=' . $id);
            exit;
        }

        $resultado = $this->modelo->update($id, $nombre, $apellido, $correo, (int)$edad);

        if ($resultado['success']) {
            $_SESSION['success'] = $resultado['message'];
            header('Location: ' . APP_URL . '/index.php');
        } else {
            $_SESSION['error'] = $resultado['message'];
            header('Location: ' . APP_URL . '/edit.php?id=' . $id);
        }
        exit;
    }

    /**
     * Eliminar estudiante
     */
    public function delete()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$id) {
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }

        $resultado = $this->modelo->delete($id);

        if ($resultado['success']) {
            $_SESSION['success'] = $resultado['message'];
        } else {
            $_SESSION['error'] = $resultado['message'];
        }

        header('Location: ' . APP_URL . '/index.php');
        exit;
    }

    /**
     * Exportar a PDF
     */
    public function exportPDF()
    {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $estudiantes = $this->modelo->getAllForExport($search);
        PDFExport::exportEstudiantes($estudiantes, 'estudiantes_' . date('Y-m-d_His') . '.pdf');
    }

    /**
     * Exportar a Excel/CSV
     */
    public function exportExcel()
    {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $estudiantes = $this->modelo->getAllForExport($search);
        ExcelExport::exportEstudiantes($estudiantes, 'estudiantes_' . date('Y-m-d_His') . '.csv');
    }

    /**
     * Importar desde CSV
     */
    public function import()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = 'Error al subir el archivo';
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }

        $file = $_FILES['file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ['csv', 'txt'])) {
            $_SESSION['error'] = 'Solo se permiten archivos CSV';
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }

        $resultado = $this->modelo->importFromCSV($file['tmp_name']);

        if ($resultado['success']) {
            $_SESSION['success'] = $resultado['message'];
            if (!empty($resultado['errors'])) {
                $_SESSION['warnings'] = $resultado['errors'];
            }
        } else {
            $_SESSION['error'] = $resultado['message'];
        }

        header('Location: ' . APP_URL . '/index.php');
        exit;
    }

    /**
     * Ver detalles de estudiante
     */
    public function show()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$id) {
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }

        $estudiante = $this->modelo->getById($id);

        if (!$estudiante) {
            $_SESSION['error'] = 'Estudiante no encontrado';
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }

        require_once __DIR__ . '/../views/estudiantes/show.php';
    }
}
