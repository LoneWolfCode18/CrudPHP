# 📖 Guía de Desarrollo

Esta guía proporciona información para desarrolladores que deseen entender o extender el proyecto.

## 🏗️ Arquitectura MVC

El proyecto sigue el patrón Model-View-Controller:

### Models (`app/models/`)
Responsables de la lógica de datos y operaciones de base de datos.

**Usuario.php:**
```php
class Usuario {
    public function login($correo, $password)
    public function register($nombre, $correo, $password)
    public function changePassword($id, $oldPassword, $newPassword)
    public function getAll($page, $search)
    public function getById($id)
}
```

**Estudiante.php:**
```php
class Estudiante {
    public function getAll($page, $search, $orderBy, $order)
    public function create($datos)
    public function update($id, $datos)
    public function delete($id)
    public function getById($id)
    public function getAllForExport()
    public function importFromCSV($file)
    public function getStats()
}
```

### Controllers (`app/controllers/`)
Procesan las solicitudes HTTP y coordinan modelos y vistas.

**AuthController.php:**
```php
class AuthController {
    public function showLogin()
    public function login()
    public function showRegister()
    public function register()
    public function logout()
    public function changePassword()
}
```

**EstudianteController.php:**
```php
class EstudianteController {
    public function index()
    public function create()
    public function store()
    public function show($id)
    public function edit($id)
    public function update()
    public function delete($id)
    public function exportPDF()
    public function exportExcel()
    public function import()
}
```

### Views (`app/views/`)
Archivos HTML con contenido dinámico usando PHP.

```
app/views/
├── layout/
│   ├── header.php      # Navbar y estilos
│   └── footer.php      # Cierre y scripts
├── estudiantes/
│   ├── index.php       # Listado
│   ├── create.php      # Formulario crear
│   ├── edit.php        # Formulario editar
│   └── show.php        # Detalle
└── auth/
    ├── login.php       # Inicio de sesión
    └── register.php    # Registro
```

## 🔄 Flujo de una Solicitud

```
1. Usuario accede a http://localhost/CrudPHP/public/index.php?action=create
                                ↓
2. .htaccess reescribe a /public/index.php?url=create
                                ↓
3. public/index.php enruta a EstudianteController->create()
                                ↓
4. Controller llama a view create.php
                                ↓
5. Usuario rellena formulario y envía
                                ↓
6. POST a public/store.php
                                ↓
7. store.php llama a EstudianteController->store()
                                ↓
8. Controller valida y llama a Estudiante->create()
                                ↓
9. Modelo inserta en BD y retorna resultado
                                ↓
10. Controller redirige a index.php con mensaje
```

## 🔐 Sistema de Autenticación

### Flujo de Login

```php
// 1. Usuario envía correo + contraseña
// 2. AuthController->login() valida
// 3. Usuario->login() verifica en BD
// 4. password_verify($input, $bcryptHash) valida contraseña
// 5. Se establece $_SESSION['usuario_id'], $_SESSION['usuario_rol']
// 6. Redirige a index.php
```

### Verificación de Autenticación

```php
// En app/middleware/auth.php
require_login();    // Verifica que está logueado
requireAdmin();     // Verifica que es administrador

// En vistas
<?php if (isLoggedIn()): ?>
    <!-- Contenido protegido -->
<?php endif; ?>
```

## 📝 Agregar Nuevo Campo a Estudiante

### 1. Actualizar Base de Datos
```sql
ALTER TABLE estudiantes ADD COLUMN telefono VARCHAR(20) AFTER correo;
```

### 2. Actualizar Modelo
```php
// app/models/Estudiante.php
public function create($datos) {
    $sql = "INSERT INTO estudiantes (nombre, apellido, correo, edad, telefono) 
            VALUES (?, ?, ?, ?, ?)";
    // ...
}
```

### 3. Actualizar Validador
```php
// app/utilities/Validator.php
public static function validarTelefono($telefono) {
    if (empty($telefono)) return true; // Opcional
    if (strlen($telefono) < 7 || strlen($telefono) > 20) {
        self::addError('El teléfono debe tener entre 7 y 20 caracteres');
        return false;
    }
    return true;
}
```

### 4. Actualizar Vistas
```html
<!-- app/views/estudiantes/create.php -->
<div class="form-group">
    <label for="telefono">Teléfono</label>
    <input type="tel" class="form-control" id="telefono" name="telefono" 
           value="<?= $_SESSION['old_data']['telefono'] ?? '' ?>">
    <?php if (isset($_SESSION['errors']['telefono'])): ?>
        <small class="error"><?= $_SESSION['errors']['telefono'] ?></small>
    <?php endif; ?>
</div>
```

### 5. Actualizar Vistas
```php
// public/index.php - Agregar en la tabla
<td><?= htmlspecialchars($estudiante['telefono']) ?></td>
```

## 🎨 Sistema de Temas

El tema se guarda en `localStorage`:

```javascript
// public/assets/js/main.js
localStorage.setItem('theme', 'dark');
localStorage.getItem('theme'); // 'light' o 'dark'
```

CSS personalizado:

```css
:root {
    --primary: #6366f1;
    --text-color: #333;
}

[data-theme="dark"] {
    --primary: #818cf8;
    --text-color: #f3f4f6;
}
```

## 📊 Estadísticas

Las estadísticas se calculan en el modelo:

```php
public function getStats() {
    $sql = "SELECT 
            COUNT(*) as total,
            AVG(edad) as edad_promedio,
            MIN(edad) as edad_minima,
            MAX(edad) as edad_maxima
        FROM estudiantes";
    // ...
}
```

Se muestran en la vista:

```html
<div class="stats-grid">
    <div class="stat-card">
        <h3><?= $stats['total'] ?></h3>
        <p>Total de Estudiantes</p>
    </div>
    <!-- ... -->
</div>
```

## 🚀 Deployment

### Pre-requisitos
- Servidor con PHP 7.4+
- MySQL 5.7+
- Acceso SSH (recomendado)

### Pasos

1. **Clonar repositorio**
```bash
git clone https://github.com/LoneWolfCode18/CrudPHP.git
```

2. **Configurar permisos**
```bash
chmod 755 -R /path/to/CrudPHP
chmod 644 .htaccess
```

3. **Configurar base de datos**
```bash
mysql -u root -p < database/crud_estudiantes.sql
```

4. **Editar configuración**
```php
// app/config/database.php - Usar credenciales de producción
```

5. **Optimizaciones**
```php
// Desabilitar debug
define('APP_ENV', 'production');

// Configurar logging de errores
ini_set('display_errors', 0);
ini_set('log_errors', 1);
```

## 🧪 Pruebas Manuales

### Checklist básico

- [ ] Crear nuevo estudiante
- [ ] Editar estudiante
- [ ] Eliminar estudiante
- [ ] Buscar estudiante
- [ ] Paginar listado
- [ ] Ordenar columnas
- [ ] Exportar a PDF
- [ ] Exportar a Excel
- [ ] Importar desde CSV
- [ ] Cambiar tema
- [ ] Cambiar contraseña
- [ ] Logout y login

## 📦 Dependencias

Este proyecto NO tiene dependencias externas en producción:

- PHP 7.4+ (PDO, bcrypt incorporados)
- MySQL 5.7+
- Apache (mod_rewrite, mod_deflate, mod_expires)

**Ventajas:**
- Rápido y ligero
- Fácil de desplegar
- Bajo consumo de recursos

## 🔧 Configuración de Desarrollo

### .vscode/settings.json
```json
{
    "php.validate.executablePath": "/usr/bin/php",
    "php.validate.run": "onSave",
    "[php]": {
        "editor.formatOnSave": true,
        "editor.defaultFormatter": "bmewburn.vscode-intelephense-client"
    }
}
```

### Debugging con Xdebug
```php
// php.ini
[XDebug]
zend_extension = xdebug
xdebug.mode = debug
xdebug.start_with_request = yes
```

## 📚 Referencias

- [PHP PDO Documentación](https://www.php.net/manual/es/book.pdo.php)
- [MySQL Documentación](https://dev.mysql.com/doc/)
- [Apache mod_rewrite](https://httpd.apache.org/docs/current/mod/mod_rewrite.html)
- [bcrypt en PHP](https://www.php.net/manual/es/function.password-hash.php)

---

¿Preguntas? Abre un [Issue](https://github.com/LoneWolfCode18/CrudPHP/issues) o revisa el [README.md](README.md).
