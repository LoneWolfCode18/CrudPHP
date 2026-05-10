# 🚀 Guía de Inicio Rápido

Comienza a usar CrudPHP en 5 minutos.

## ⚡ Inicio Rápido (para XAMPP)

### 1. Clonar el repositorio
```bash
cd C:\xampp\htdocs
git clone https://github.com/LoneWolfCode18/CrudPHP.git
```

### 2. Importar la base de datos
```bash
# Opción 1: Línea de comandos
cd C:\xampp\mysql\bin
mysql -u root -p < "...\CrudPHP\database\crud_estudiantes.sql"

# Opción 2: phpMyAdmin
# http://localhost/phpmyadmin
# → Importar database/crud_estudiantes.sql
```

### 3. Acceder a la aplicación
```
http://localhost/CrudPHP/public/login.php
```

### 4. Iniciar sesión
```
Email:    admin@example.com
Password: password123
```

¡Listo! ✅

---

## 📚 Pasos Siguientes

### Cambiar Contraseñas
```sql
-- En phpMyAdmin o línea de comandos
UPDATE usuarios SET password = PASSWORD('miNuevaContraseña') 
WHERE correo = 'admin@example.com';
```

### Personalizar Colores
Edita `public/css/styles.css`:
```css
:root {
    --primary: #TU_COLOR_AQUI;
    --success: #TU_COLOR_AQUI;
    --danger: #TU_COLOR_AQUI;
}
```

### Agregar Estudiantes
1. Login en la aplicación
2. Click en "Nuevo Estudiante"
3. Rellenar formulario
4. Click en "Guardar"

### Exportar Datos
1. En la lista de estudiantes
2. Click en "Exportar PDF" o "Exportar Excel"

### Importar Estudiantes
1. En la lista de estudiantes
2. Click en "Importar CSV"
3. Cargar archivo (ver formato en `database/ejemplo_importacion.csv`)

---

## ❓ Problemas Comunes

| Problema | Solución |
|----------|----------|
| **Error 404** | Asegurar mod_rewrite habilitado en Apache |
| **No se conecta a BD** | Verificar credenciales en `app/config/database.php` |
| **CSS no se carga** | Verificar rutas relativas, limpiar caché |
| **Sesión no se guarda** | Verificar permisos de carpeta `/tmp` |

Para más ayuda, ver [INSTALLATION.md](INSTALLATION.md#solución-de-problemas).

---

## 📖 Documentación Completa

- 📋 [README.md](README.md) - Características y descripción general
- 🛠️ [INSTALLATION.md](INSTALLATION.md) - Instalación detallada
- 💻 [DEVELOPMENT.md](DEVELOPMENT.md) - Guía para desarrolladores
- 🤝 [CONTRIBUTING.md](CONTRIBUTING.md) - Guía de contribución
- 📝 [CHANGELOG.md](CHANGELOG.md) - Histórico de cambios

---

## 🎓 Características Principales

✅ Autenticación con roles  
✅ CRUD completo  
✅ Paginación y búsqueda  
✅ Exportación PDF/Excel  
✅ Importación CSV  
✅ Tema oscuro/claro  
✅ Interfaz responsiva  
✅ Seguridad avanzada  

---

## 🔐 Credenciales de Prueba

| Rol | Email | Contraseña |
|-----|-------|-----------|
| Administrador | admin@example.com | password123 |
| Usuario | usuario@example.com | password123 |

> ⚠️ Cambiar después de la instalación

---

## 🌐 URLs Útiles

```
Aplicación:     http://localhost/CrudPHP/public/login.php
phpMyAdmin:     http://localhost/phpmyadmin
Apache:         http://localhost
```

---

## 💡 Tips

1. **Tema oscuro**: Click en el ícono de luna en la navbar
2. **Búsqueda**: Escribe en el buscador para filtrar
3. **Exportar**: Puedes exportar resultados filtrados
4. **Importar**: Usar formato CSV del archivo de ejemplo
5. **Seguridad**: Cambiar contraseñas de prueba en producción

---

## 📞 Soporte

- 🐛 [Reportar Bug](https://github.com/LoneWolfCode18/CrudPHP/issues)
- 💬 [Hacer Pregunta](https://github.com/LoneWolfCode18/CrudPHP/discussions)
- 🌟 [Star el Repo](https://github.com/LoneWolfCode18/CrudPHP)

---

**¡Disfruta usando CrudPHP! 🎉**
