# Changelog

Todos los cambios notables en este proyecto se documentarán en este archivo.

## [2.0] - 2026

### ✨ Agregado
- **Sistema de Autenticación**: Login y registro con roles de administrador y usuario
- **CRUD Completo**: Crear, leer, actualizar y eliminar estudiantes
- **Paginación**: Navegación eficiente a través de registros (10 por página)
- **Búsqueda Avanzada**: Buscar por nombre, apellido o correo
- **Ordenamiento**: Ordenar estudiantes por cualquier columna (ASC/DESC)
- **Exportación**: Export a PDF y Excel/CSV con filtros
- **Importación**: Import masivo desde archivos CSV
- **Tema Oscuro/Claro**: Toggle entre temas con persistencia en localStorage
- **Validaciones**: Validación en cliente (JavaScript) y servidor (PHP)
- **Estadísticas**: Dashboard con métricas (total, edad promedio, min, max)
- **Interfaz Responsiva**: Compatible con dispositivos móviles y tablets
- **Rutas Amigables**: URLs limpias con reescritura via .htaccess
- **Seguridad Mejorada**: 
  - Prepared Statements para prevenir SQL Injection
  - Bcrypt para encriptación de contraseñas
  - Validación de sesiones
  - Protección de archivos sensibles

### 🔧 Tecnología
- **Backend**: PHP 7.4+ con PDO
- **Base de Datos**: MySQL 5.7+ / MariaDB 10.3+
- **Frontend**: HTML5, CSS3 (sin dependencias externas)
- **Servidor**: Apache con mod_rewrite
- **Control de Versiones**: Git

### 📁 Estructura
- Arquitectura MVC (Model-View-Controller)
- Separación clara de responsabilidades
- Código modular y reutilizable
- Fácil mantenimiento y extensión

### 📚 Documentación
- README.md completo con características y guía de uso
- INSTALLATION.md con pasos detallados por SO
- DEVELOPMENT.md con guía para desarrolladores
- CONTRIBUTING.md con guía de contribución
- Código comentado y bien estructurado

## [1.0] - 2025

### ✨ Agregado
- CRUD básico de estudiantes
- Interfaz simple con HTML y CSS
- Almacenamiento en MySQL
- Validación básica de formularios

---

## Estructura de Versionado

Este proyecto sigue [Semantic Versioning](https://semver.org/lang/es/):

- **MAJOR**: Cambios incompatibles
- **MINOR**: Nuevas características compatibles
- **PATCH**: Correcciones de bugs

## Cómo Contribuir

Ver [CONTRIBUTING.md](CONTRIBUTING.md) para detalles sobre cómo contribuir.

## Reportar Cambios

Para reportar cambios, bugs o sugerir mejoras, abre un [Issue](https://github.com/LoneWolfCode18/CrudPHP/issues).
