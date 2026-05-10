<?php
/**
 * Constantes globales de la aplicación
 */

// Roles de usuario
define('ROLE_ADMIN', 'administrador');
define('ROLE_USER', 'usuario');

// Estados
define('STATUS_ACTIVE', 'activo');
define('STATUS_INACTIVE', 'inactivo');

// Mensajes de validación
const VALIDATION_MESSAGES = [
    'nombre_required' => 'El nombre es requerido',
    'nombre_min' => 'El nombre debe tener al menos 3 caracteres',
    'nombre_max' => 'El nombre no debe exceder 100 caracteres',
    'apellido_required' => 'El apellido es requerido',
    'apellido_min' => 'El apellido debe tener al menos 3 caracteres',
    'apellido_max' => 'El apellido no debe exceder 100 caracteres',
    'correo_required' => 'El correo es requerido',
    'correo_email' => 'Ingrese un correo válido',
    'correo_unique' => 'El correo ya está registrado',
    'edad_required' => 'La edad es requerida',
    'edad_min' => 'La edad debe ser mayor a 0',
    'edad_max' => 'La edad no debe exceder 120 años',
    'password_required' => 'La contraseña es requerida',
    'password_min' => 'La contraseña debe tener al menos 6 caracteres',
    'password_max' => 'La contraseña no debe exceder 255 caracteres',
    'password_confirm' => 'Las contraseñas no coinciden',
];

// Configuración de paginación
const PAGINATION_ITEMS_PER_PAGE = 10;
const PAGINATION_MAX_LINKS = 5;

// Extensiones permitidas para importar
const ALLOWED_IMPORT_EXTENSIONS = ['csv', 'xlsx', 'xls'];

// Tamaño máximo de archivo
const MAX_FILE_SIZE = 5242880; // 5MB
