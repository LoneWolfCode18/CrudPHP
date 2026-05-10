<?php
/**
 * Funciones de validación
 */

class Validator
{
    private static $errors = [];

    /**
     * Validar nombre
     */
    public static function validarNombre($nombre)
    {
        if (empty($nombre)) {
            self::$errors['nombre'] = 'El nombre es requerido';
            return false;
        }
        if (strlen($nombre) < 3) {
            self::$errors['nombre'] = 'El nombre debe tener al menos 3 caracteres';
            return false;
        }
        if (strlen($nombre) > 100) {
            self::$errors['nombre'] = 'El nombre no debe exceder 100 caracteres';
            return false;
        }
        return true;
    }

    /**
     * Validar apellido
     */
    public static function validarApellido($apellido)
    {
        if (empty($apellido)) {
            self::$errors['apellido'] = 'El apellido es requerido';
            return false;
        }
        if (strlen($apellido) < 3) {
            self::$errors['apellido'] = 'El apellido debe tener al menos 3 caracteres';
            return false;
        }
        if (strlen($apellido) > 100) {
            self::$errors['apellido'] = 'El apellido no debe exceder 100 caracteres';
            return false;
        }
        return true;
    }

    /**
     * Validar correo
     */
    public static function validarCorreo($correo)
    {
        if (empty($correo)) {
            self::$errors['correo'] = 'El correo es requerido';
            return false;
        }
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            self::$errors['correo'] = 'El correo no es válido';
            return false;
        }
        if (strlen($correo) > 150) {
            self::$errors['correo'] = 'El correo no debe exceder 150 caracteres';
            return false;
        }
        return true;
    }

    /**
     * Validar edad
     */
    public static function validarEdad($edad)
    {
        if (empty($edad)) {
            self::$errors['edad'] = 'La edad es requerida';
            return false;
        }
        if (!is_numeric($edad)) {
            self::$errors['edad'] = 'La edad debe ser un número';
            return false;
        }
        $edad = (int)$edad;
        if ($edad < 1 || $edad > 120) {
            self::$errors['edad'] = 'La edad debe estar entre 1 y 120 años';
            return false;
        }
        return true;
    }

    /**
     * Validar contraseña
     */
    public static function validarContrasena($password)
    {
        if (empty($password)) {
            self::$errors['password'] = 'La contraseña es requerida';
            return false;
        }
        if (strlen($password) < 6) {
            self::$errors['password'] = 'La contraseña debe tener al menos 6 caracteres';
            return false;
        }
        return true;
    }

    /**
     * Validar confirmación de contraseña
     */
    public static function validarConfirmacionContrasena($password, $password_confirm)
    {
        if ($password !== $password_confirm) {
            self::$errors['password_confirm'] = 'Las contraseñas no coinciden';
            return false;
        }
        return true;
    }

    /**
     * Obtener errores
     */
    public static function getErrors()
    {
        return self::$errors;
    }

    /**
     * Limpiar errores
     */
    public static function clearErrors()
    {
        self::$errors = [];
    }

    /**
     * Verificar si hay errores
     */
    public static function hasErrors()
    {
        return !empty(self::$errors);
    }
}
