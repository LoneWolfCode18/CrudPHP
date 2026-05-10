# Contribuyendo a CrudPHP

¡Gracias por tu interés en contribuir a este proyecto! Las contribuciones de la comunidad ayudan a mejorar este proyecto para todos.

## 📋 Código de Conducta

Por favor, sé respetuoso y profesional en todas las interacciones. Valoramos a todos los contribuidores.

## 🐛 Reportar Bugs

### Antes de reportar
- Verifica si el bug ya ha sido reportado
- Prueba con la última versión del código
- Lee la documentación y el archivo de [Solución de Problemas](INSTALLATION.md#solución-de-problemas)

### Cómo reportar
1. Usa el título descriptivo y claro
2. Describe los pasos exactos para reproducir
3. Proporciona ejemplos específicos
4. Incluye capturas de pantalla si es posible
5. Menciona tu sistema operativo y versión de PHP

**Ejemplo:**
```
Título: Login falla con caracteres especiales en contraseña

Descripción:
- Crear cuenta con contraseña: "p@ssw0rd!"
- Intentar iniciar sesión
- Error: "Correo o contraseña incorrectos"

Sistema: Ubuntu 20.04, PHP 7.4, MySQL 5.7
```

## ✨ Sugerir Mejoras

Puedes sugerir mejoras, nuevas características o cambios al proyecto:

1. Usa un título descriptivo
2. Proporciona una descripción detallada
3. Explica por qué sería útil
4. Lista ejemplos de proyectos similares si es relevante

## 🔧 Proceso de Contribución

### 1. Fork el repositorio
```bash
# En GitHub, haz click en "Fork"
git clone https://github.com/TU_USUARIO/CrudPHP.git
cd CrudPHP
```

### 2. Crear una rama de feature
```bash
git checkout -b feature/mi-nueva-feature
# O para bugs:
git checkout -b bugfix/descripcion-del-bug
```

### 3. Hacer cambios
- Sigue el estilo de código existente
- Agrega comentarios en el código complejo
- Actualiza la documentación si es necesario

### 4. Commit de cambios
```bash
git add .
git commit -m "feat: agregar nueva funcionalidad X"
# O para bugs:
git commit -m "fix: resolver problema Y"
```

**Formato de commit:**
- `feat:` para nuevas características
- `fix:` para corrección de bugs
- `docs:` para cambios de documentación
- `style:` para cambios de formato
- `refactor:` para refactorización de código

### 5. Push a tu fork
```bash
git push origin feature/mi-nueva-feature
```

### 6. Crear un Pull Request
- Ve a tu fork en GitHub
- Haz click en "Pull Request"
- Proporciona descripción detallada
- Vincula a issues relacionados

## 📝 Guías de Estilo

### PHP
```php
<?php

/**
 * Documentación clara de funciones
 * @param type $param Descripción
 * @return type Descripción
 */
public function miFunction($param)
{
    // Usar camelCase para nombres de variables
    $miVariable = 'valor';
    
    // Indentación de 4 espacios
    if ($condition) {
        // Código
    }
    
    return $result;
}
```

### HTML/CSS
```html
<!-- Usar indentación consistente -->
<div class="container">
    <button class="btn btn-primary">Botón</button>
</div>
```

```css
/* Comentarios descriptivos */
.btn-primary {
    background-color: var(--primary);
    transition: var(--transition);
}
```

## ✅ Checklist antes de PR

- [ ] El código sigue el estilo del proyecto
- [ ] Se han agregado pruebas si es aplicable
- [ ] La documentación está actualizada
- [ ] Los commits están bien descriptos
- [ ] No hay código de depuración (console.log, var_dump, etc.)
- [ ] La solución no introduce conflictos

## 📚 Estructura de carpetas a seguir

```
app/
├── config/              # Configuración
├── controllers/         # Lógica de negocio
├── models/              # Acceso a datos
├── middleware/          # Intermediarios
├── utilities/           # Funciones auxiliares
└── views/               # Presentación

public/                  # Carpeta pública
├── assets/
│   ├── css/
│   └── js/
└── index.php            # Punto de entrada
```

## 🧪 Pruebas

Aunque no es obligatorio, es recomendable:

1. Probar la funcionalidad manualmente
2. Verificar que no rompe funcionalidades existentes
3. Probar en diferentes navegadores
4. Validar con diferentes dispositivos

## 📞 Preguntas?

- Lee el [README.md](README.md)
- Consulta la [Documentación](INSTALLATION.md)
- Abre un [Discussion](https://github.com/LoneWolfCode18/CrudPHP/discussions)

## 🙏 Licencia

Al contribuir, aceptas que tus contribuciones estén bajo la misma licencia MIT del proyecto.

---

**¡Gracias por contribuir a hacer CrudPHP mejor! 🚀**
