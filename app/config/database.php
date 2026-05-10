<?php
/**
 * Configuración de la base de datos
 * Sistema de Gestión de Estudiantes CRUD
 */

// Configuración de conexión
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'crud_estudiantes');
define('DB_PORT', '3306');

// Configuración de la aplicación
define('APP_NAME', 'Sistema de Gestión de Estudiantes');
define('APP_URL', 'http://localhost/CrudPHP/public');
define('ITEMS_PER_PAGE', 10);

// Configuración de sesión
ini_set('session.gc_maxlifetime', 3600); // 1 hora
session_start();

// Conexión PDO
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        )
    );
} catch (PDOException $e) {
    error_log("Error de conexión a BD: " . $e->getMessage());
    die("Error de conexión. Por favor, contacte al administrador.");
}
