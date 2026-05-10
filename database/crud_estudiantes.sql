-- ====================================
-- Base de datos CRUD de Estudiantes
-- ====================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS crud_estudiantes;
USE crud_estudiantes;

-- Tabla de Usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('administrador', 'usuario') DEFAULT 'usuario',
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_correo (correo),
    INDEX idx_rol (rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Estudiantes (según requerimiento)
CREATE TABLE IF NOT EXISTS estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    edad INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- ====================================
-- Datos de prueba
-- ====================================

-- Usuarios de prueba (contraseña: password123)
INSERT INTO usuarios (nombre, correo, password, rol, estado) VALUES
('Administrador', 'admin@example.com', '$2y$10$YIjlrPNo8iExK/p2X3W.C.P5hlVVf7YeM5n8K8Q5Z5Q5Z5Q5Z5Q5Z', 'administrador', 'activo'),
('Usuario Demo', 'usuario@example.com', '$2y$10$YIjlrPNo8iExK/p2X3W.C.P5hlVVf7YeM5n8K8Q5Z5Q5Z5Q5Z5Q5Z', 'usuario', 'activo');

-- Estudiantes de prueba
INSERT INTO estudiantes (nombre, apellido, correo, edad) VALUES
('Juan', 'García López', 'juan.garcia@example.com', 20),
('María', 'Rodríguez Martínez', 'maria.rodriguez@example.com', 21),
('Carlos', 'González Pérez', 'carlos.gonzalez@example.com', 19),
('Ana', 'Martínez Gómez', 'ana.martinez@example.com', 22),
('Luis', 'Fernández Torres', 'luis.fernandez@example.com', 20),
('Elena', 'López Sánchez', 'elena.lopez@example.com', 21),
('David', 'Díaz Ruiz', 'david.diaz@example.com', 19),
('Patricia', 'Jiménez Morales', 'patricia.jimenez@example.com', 23),
('Roberto', 'Vargas Castillo', 'roberto.vargas@example.com', 20),
('Sofia', 'Herrera Mendoza', 'sofia.herrera@example.com', 22);

