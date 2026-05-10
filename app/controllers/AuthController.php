<?php
/**
 * Controlador de Autenticación
 */

require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../utilities/Validator.php';

class AuthController
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Usuario();
    }

    /**
     * Mostrar formulario de login
     */
    public function showLogin()
    {
        if (isLoggedIn()) {
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Procesar login
     */
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_URL . '/login.php');
            exit;
        }

        $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';

        if (empty($correo) || empty($password)) {
            $_SESSION['error'] = 'Correo y contraseña son requeridos';
            header('Location: ' . APP_URL . '/login.php');
            exit;
        }

        $resultado = $this->modelo->login($correo, $password);

        if ($resultado['success']) {
            $_SESSION['success'] = 'Bienvenido ' . $_SESSION['usuario_nombre'];
            header('Location: ' . APP_URL . '/index.php');
        } else {
            $_SESSION['error'] = $resultado['message'];
            header('Location: ' . APP_URL . '/login.php');
        }
        exit;
    }

    /**
     * Mostrar formulario de registro
     */
    public function showRegister()
    {
        if (isLoggedIn()) {
            header('Location: ' . APP_URL . '/index.php');
            exit;
        }
        require_once __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Procesar registro
     */
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . APP_URL . '/register.php');
            exit;
        }

        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $password_confirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';

        Validator::clearErrors();
        $valid = true;

        $valid &= Validator::validarNombre($nombre);
        $valid &= Validator::validarCorreo($correo);
        $valid &= Validator::validarContrasena($password);
        $valid &= Validator::validarConfirmacionContrasena($password, $password_confirm);

        if (!$valid) {
            $_SESSION['errors'] = Validator::getErrors();
            $_SESSION['old_data'] = $_POST;
            header('Location: ' . APP_URL . '/register.php');
            exit;
        }

        $resultado = $this->modelo->register($nombre, $correo, $password, ROLE_USER);

        if ($resultado['success']) {
            $_SESSION['success'] = 'Registro exitoso. Por favor inicia sesión.';
            header('Location: ' . APP_URL . '/login.php');
        } else {
            $_SESSION['error'] = $resultado['message'];
            $_SESSION['old_data'] = $_POST;
            header('Location: ' . APP_URL . '/register.php');
        }
        exit;
    }

    /**
     * Logout
     */
    public function logout()
    {
        $this->modelo->logout();
        $_SESSION['success'] = 'Sesión cerrada correctamente';
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }

    /**
     * Cambiar contraseña
     */
    public function changePassword()
    {
        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require_once __DIR__ . '/../views/auth/change-password.php';
            return;
        }

        $old_password = isset($_POST['old_password']) ? $_POST['old_password'] : '';
        $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
        $new_password_confirm = isset($_POST['new_password_confirm']) ? $_POST['new_password_confirm'] : '';

        if (empty($old_password) || empty($new_password) || empty($new_password_confirm)) {
            $_SESSION['error'] = 'Todos los campos son requeridos';
            header('Location: ' . APP_URL . '/change-password.php');
            exit;
        }

        if ($new_password !== $new_password_confirm) {
            $_SESSION['error'] = 'Las nuevas contraseñas no coinciden';
            header('Location: ' . APP_URL . '/change-password.php');
            exit;
        }

        $resultado = $this->modelo->changePassword($_SESSION['usuario_id'], $old_password, $new_password);

        if ($resultado['success']) {
            $_SESSION['success'] = 'Contraseña actualizada correctamente';
            header('Location: ' . APP_URL . '/index.php');
        } else {
            $_SESSION['error'] = $resultado['message'];
            header('Location: ' . APP_URL . '/change-password.php');
        }
        exit;
    }
}
