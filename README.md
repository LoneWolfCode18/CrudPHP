# 🎓 Sistema de Gestión de Estudiantes - CRUD PHP

![Version](https://img.shields.io/badge/version-2.0-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-brightgreen.svg)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-blue.svg)
![License](https://img.shields.io/badge/license-MIT-green.svg)

Aplicación CRUD profesional desarrollada en PHP para gestionar registros de estudiantes con sistema de autenticación, paginación, búsqueda avanzada y exportación de datos.

## ✨ Características principales

- ✅ **Sistema de Autenticación** - Login y registro de usuarios con roles
- ✅ **CRUD Completo** - Crear, leer, actualizar y eliminar estudiantes
- ✅ **Paginación** - Navegación eficiente a través de registros
- ✅ **Búsqueda Avanzada** - Buscar por nombre, apellido o correo
- ✅ **Ordenamiento** - Ordenar estudiantes por cualquier columna
- ✅ **Exportación de Datos** - Exportar a PDF y Excel/CSV
- ✅ **Importación de Datos** - Importar masivamente desde CSV
- ✅ **Sistema de Roles** - Administrador y Usuario estándar
- ✅ **Tema Oscuro/Claro** - Toggle entre temas con persistencia
- ✅ **Validaciones** - Validación de datos en cliente y servidor
- ✅ **Estadísticas** - Dashboard con métricas de estudiantes
- ✅ **Interfaz Responsiva** - Compatible con dispositivos móviles
- ✅ **Rutas Amigables** - URLs limpias con .htaccess
- ✅ **Seguridad** - Prepared Statements, bcrypt, session management

## 📋 Requisitos del sistema

- **PHP 7.4+** o superior
- **MySQL 5.7+** o MariaDB 10.3+
- **Apache** con mod_rewrite habilitado
- **Navegador moderno** (Chrome, Firefox, Safari, Edge)

## 🚀 Instalación paso a paso

### Paso 1: Clonar o descargar el repositorio

```bash
git clone https://github.com/LoneWolfCode18/CrudPHP.git
cd CrudPHP
```

O descarga el ZIP y extrae en tu servidor web.

### Paso 2: Crear la base de datos

#### Opción A: Usando línea de comandos MySQL

```bash
mysql -u root -p < database/crud_estudiantes.sql
```

#### Opción B: Usando phpMyAdmin

1. Abre phpMyAdmin en tu navegador
2. Crea una nueva base de datos llamada `crud_estudiantes`
3. Importa el archivo `database/crud_estudiantes.sql`
4. Ejecuta el script

#### Opción C: Ejecución manual con cliente MySQL

```sql
-- Conectar a MySQL
mysql -u root -p

-- Ejecutar el contenido del archivo
source /ruta/al/archivo/database/crud_estudiantes.sql;
```

### Paso 3: Configurar la conexión a la base de datos

Edita el archivo `app/config/database.php`:

```php
// Líneas a modificar con tus credenciales
define('DB_HOST', 'localhost');      // Host del servidor MySQL
define('DB_USER', 'root');           // Usuario de MySQL
define('DB_PASS', '');               // Contraseña de MySQL
define('DB_NAME', 'crud_estudiantes'); // Nombre de la BD
define('DB_PORT', '3306');           // Puerto de MySQL
```

### Paso 4: Configurar el servidor web

#### Apache (Windows/Linux)

1. Coloca la carpeta `CrudPHP` en la raíz de documentos de Apache:
   - Windows: `C:\xampp\htdocs\`
   - Linux: `/var/www/html/`

2. Asegúrate de que `mod_rewrite` está habilitado:

```bash
# Linux
sudo a2enmod rewrite
sudo systemctl restart apache2

# O en httpd.conf, descomenta:
# LoadModule rewrite_module modules/mod_rewrite.so
```

#### Nginx (Alternativa)

Si usas Nginx, crea una configuración como esta:

```nginx
server {
    listen 80;
    server_name localhost;
    root /ruta/a/CrudPHP/public;
    
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php7.4-fpm.sock;
    }
}
```

### Paso 5: Acceder a la aplicación

Una vez configurado todo, accede a:

```
http://localhost/CrudPHP/public/login.php
```

## 🔑 Credenciales de prueba

Después de ejecutar el SQL, puedes iniciar sesión con:

**Administrador:**
- Email: `admin@example.com`
- Contraseña: `password123`

**Usuario Demo:**
- Email: `usuario@example.com`
- Contraseña: `password123`

> ⚠️ **Recomendación:** Cambia estas credenciales después de la primera sesión

## 📁 Estructura del proyecto

```
CrudPHP/
│
├── app/
│   ├── config/
│   │   ├── database.php          # Configuración de BD
│   │   └── constants.php         # Constantes globales
│   │
│   ├── controllers/
│   │   ├── EstudianteController.php
│   │   └── AuthController.php
│   │
│   ├── models/
│   │   ├── Estudiante.php
│   │   └── Usuario.php
│   │
│   ├── middleware/
│   │   └── auth.php              # Autenticación
│   │
│   ├── utilities/
│   │   ├── Validator.php         # Validaciones
│   │   ├── PDFExport.php         # Exportación PDF
│   │   └── ExcelExport.php       # Exportación CSV/Excel
│   │
│   └── views/
│       ├── layout/
│       │   ├── header.php
│       │   └── footer.php
│       ├── estudiantes/
│       │   ├── index.php
│       │   ├── create.php
│       │   ├── edit.php
│       │   └── show.php
│       └── auth/
│           ├── login.php
│           └── register.php
│
├── public/
│   ├── index.php                 # Punto de entrada
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── store.php                 # Guardar estudiante
│   ├── update.php                # Actualizar estudiante
│   ├── delete.php                # Eliminar estudiante
│   ├── import.php                # Importar CSV
│   ├── export_pdf.php            # Exportar a PDF
│   ├── export_excel.php          # Exportar a Excel
│   ├── assets/
│   │   ├── css/
│   │   │   └── styles.css        # Estilos personalizados
│   │   └── js/
│   │       └── main.js           # JavaScript principal
│   └── .htaccess                 # Reescritura de URLs
│
├── database/
│   └── crud_estudiantes.sql      # Script de BD
│
├── .gitignore
├── README.md                     # Este archivo
└── .htaccess                     # Configuración Apache

```

## 🎯 Uso de la aplicación

### Acciones principales

#### 1. **Listar Estudiantes**
```
GET /public/index.php
```
- Ver todos los estudiantes con paginación
- Buscar por nombre, apellido o correo
- Ordenar por cualquier columna
- Ver estadísticas (Total, edad promedio, etc.)

#### 2. **Crear Estudiante**
```
GET /public/index.php?action=create
POST /public/store.php
```
- Formulario para nuevo estudiante
- Validación de datos
- Prevención de correos duplicados

#### 3. **Editar Estudiante**
```
GET /public/index.php?action=edit&id=1
POST /public/update.php
```
- Modificar datos del estudiante
- Validaciones avanzadas
- Confirmación de cambios

#### 4. **Eliminar Estudiante**
```
GET /public/delete.php?id=1
```
- Eliminar registro con confirmación
- Mensaje de éxito/error

#### 5. **Exportar Datos**
```
GET /public/export_pdf.php?search=
GET /public/export_excel.php?search=
```
- Exportar a PDF
- Exportar a CSV (compatible con Excel)
- Filtrar por búsqueda

#### 6. **Importar Datos**
```
POST /public/import.php
```
- Cargar CSV con múltiples estudiantes
- Validar cada fila
- Reportar errores

### Parámetros de URL disponibles

```
?page=1              # Número de página
?search=nombre       # Buscar estudiantes
?orderBy=nombre      # Ordenar por campo
?order=ASC           # ASC o DESC
```

## 🔐 Características de seguridad

### 1. **Autenticación y Autorización**
- Contraseñas encriptadas con bcrypt
- Sesiones seguras con expiración
- Validación de permisos por roles
- Protección contra acceso sin login

### 2. **Prevención de Ataques**
- **SQL Injection:** Prepared Statements en todas las queries
- **XSS:** htmlspecialchars() en salida HTML
- **CSRF:** Sesiones validadas
- **Brute Force:** Limitación de intentos (implementable)

### 3. **Validación de Datos**
- Validación en cliente (JavaScript)
- Validación en servidor (PHP)
- Filtrado de entrada
- Sanitización de datos

### 4. **Acceso a archivos**
- .htaccess protege archivos sensibles
- Solo acceso a carpeta public
- Restricción de extensiones

## 🎨 Personalización

### Cambiar colores del tema

Edita `/public/css/styles.css`:

```css
:root {
    --primary: #6366f1;        /* Color primario */
    --primary-dark: #4f46e5;   /* Color primario oscuro */
    --success: #10b981;        /* Color de éxito */
    --danger: #ef4444;         /* Color de peligro */
    /* ... más colores */
}
```

### Modificar elementos del formulario

En las vistas (`app/views/estudiantes/create.php`), puedes:

1. Agregar nuevos campos
2. Cambiar validaciones
3. Personalizar mensajes
4. Modificar clases CSS

### Agregar nuevas funcionalidades

1. Crear nuevo modelo en `app/models/`
2. Crear controlador en `app/controllers/`
3. Crear vistas en `app/views/`
4. Agregar rutas en `public/index.php`

## 📊 Estadísticas y Reportes

La aplicación muestra automáticamente:

- **Total de estudiantes** registrados
- **Edad promedio** de estudiantes
- **Edad mínima** registrada
- **Edad máxima** registrada

Estos datos se actualizan en tiempo real.

## 🐛 Solución de problemas

### "Error de conexión a la base de datos"

1. Verifica las credenciales en `app/config/database.php`
2. Asegúrate de que MySQL está ejecutándose
3. Verifica el nombre de la base de datos

```bash
# Conectar a MySQL y verificar
mysql -u root -p
SHOW DATABASES;
USE crud_estudiantes;
SHOW TABLES;
```

### "Archivo no encontrado" o "Página no disponible"

1. Verifica que mod_rewrite está habilitado en Apache
2. Asegúrate de que el .htaccess está en la carpeta `public`
3. Revisa los permisos de archivos:

```bash
chmod 755 -R /ruta/a/CrudPHP
chmod 644 .htaccess
```

### "La sesión no se mantiene"

1. Verifica que PHP puede escribir en la carpeta temporal
2. Comprueba `php.ini` - `session.save_path`
3. Limpia las cookies del navegador

### "CSS y JavaScript no se cargan"

1. Verifica las rutas relativas en las vistas
2. Asegúrate de que los archivos existen en `public/css/` y `public/assets/js/`
3. Comprueba los permisos de lectura de los archivos

## 📝 Registro de cambios

### Versión 2.0 (Actual)
- ✨ Sistema de autenticación con roles
- ✨ Paginación y búsqueda avanzada
- ✨ Exportación PDF/Excel
- ✨ Importación desde CSV
- ✨ Tema oscuro/claro
- ✨ Interfaz mejorada con Bootstrap
- ✨ Validaciones avanzadas
- 🔒 Mejoras de seguridad

### Versión 1.0
- CRUD básico de estudiantes
- Interfaz simple

## 📚 Recursos útiles

- [Documentación PHP](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [PDO Tutorial](https://www.php.net/manual/en/book.pdo.php)
- [Bootstrap Documentation](https://getbootstrap.com/docs/)

## 🤝 Contribuciones

Las contribuciones son bienvenidas. Para cambios mayores:

1. Fork el repositorio
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la licencia MIT. Ver el archivo LICENSE para más detalles.

## 👤 Autor

**LoneWolfCode18**
- GitHub: [@LoneWolfCode18](https://github.com/LoneWolfCode18)

## 📞 Soporte

Para reportar problemas o sugerencias, abre un [Issue](https://github.com/LoneWolfCode18/CrudPHP/issues).

## 🙏 Agradecimientos

- Bootstrap y comunidad de desarrollo web
- MySQL y PHP por sus excelentes herramientas
- Todos los contribuidores y usuarios de este proyecto

---

**Última actualización:** 2026  
**Mantenedor:** LoneWolfCode18  
**Estado:** Activo ✅
