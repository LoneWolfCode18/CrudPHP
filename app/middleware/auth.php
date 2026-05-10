<?php
/**
 * Middleware de Autenticación
 * Verifica que el usuario tenga sesión activa
 */

function requireLogin()
{
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }
}

function requireAdmin()
{
    if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== ROLE_ADMIN) {
        header('Location: ' . APP_URL . '/unauthorized.php');
        exit;
    }
}

function isLoggedIn()
{
    return isset($_SESSION['usuario_id']);
}

function isAdmin()
{
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === ROLE_ADMIN;
}

function getCurrentUser()
{
    return $_SESSION['usuario_id'] ?? null;
}
