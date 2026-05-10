# 🛠️ Guía de Instalación Detallada

Este documento proporciona instrucciones paso a paso para instalar y configurar el CRUD PHP en diferentes sistemas operativos.

## Table of Contents
1. [Windows con XAMPP](#windows-con-xampp)
2. [Linux (Ubuntu/Debian)](#linux-ubuntdebian)
3. [macOS](#macos)
4. [Docker (Alternativa)](#docker)
5. [Solución de Problemas](#solución-de-problemas)

---

## Windows con XAMPP

### Requisitos
- XAMPP 7.4+ descargado de [https://www.apachefriends.org](https://www.apachefriends.org)
- Git Bash (opcional, recomendado)

### Pasos

#### 1. Instalar XAMPP
```bash
# Descargar e instalar XAMPP desde el sitio web
# Instalar en: C:\xampp\
```

#### 2. Iniciar XAMPP Control Panel
```bash
# Ejecutar como Administrador
# Iniciar Apache y MySQL
```

#### 3. Clonar el repositorio
```bash
cd C:\xampp\htdocs
git clone https://github.com/LoneWolfCode18/CrudPHP.git
cd CrudPHP
```

#### 4. Crear la base de datos

Opción A - Usando línea de comandos:
```bash
# Abrir CMD como Administrador
cd C:\xampp\mysql\bin
mysql -u root -p < "C:\xampp\htdocs\CrudPHP\database\crud_estudiantes.sql"
# (Presionar Enter si pide contraseña)
```

Opción B - Usando phpMyAdmin:
```
1. Ir a http://localhost/phpmyadmin
2. Crear nueva BD: "crud_estudiantes"
3. Ir a pestaña "Importar"
4. Seleccionar "database/crud_estudiantes.sql"
5. Hacer clic en "Importar"
```

#### 5. Acceder a la aplicación
```
http://localhost/CrudPHP/public/login.php
```

---

## Linux (Ubuntu/Debian)

### Requisitos
```bash
# Instalar dependencias
sudo apt update
sudo apt install -y php apache2 mysql-server php-mysql git curl

# Habilitar módulos necesarios
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### Pasos

#### 1. Clonar el repositorio
```bash
cd /var/www/html
sudo git clone https://github.com/LoneWolfCode18/CrudPHP.git
sudo chown -R $USER:$USER CrudPHP
cd CrudPHP
```

#### 2. Establecer permisos
```bash
chmod 755 -R /var/www/html/CrudPHP
chmod 644 .htaccess
sudo usermod -a -G www-data $USER
```

#### 3. Crear la base de datos
```bash
# Iniciar MySQL (si no está corriendo)
sudo systemctl start mysql

# Conectar a MySQL
mysql -u root -p

# En el prompt de MySQL ejecutar:
source /var/www/html/CrudPHP/database/crud_estudiantes.sql;
EXIT;
```

O directamente:
```bash
mysql -u root -p < /var/www/html/CrudPHP/database/crud_estudiantes.sql
```

#### 4. Configurar PHP
```bash
# Editar php.ini si es necesario
sudo nano /etc/php/7.4/apache2/php.ini

# Asegurar que estas líneas están sin comentar:
# display_errors = Off
# log_errors = On
# error_log = /var/log/php_errors.log

sudo systemctl restart apache2
```

#### 5. Acceder a la aplicación
```
http://localhost/CrudPHP/public/login.php
```

---

## macOS

### Requisitos
```bash
# Instalar Homebrew si no lo tienes
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Instalar dependencias
brew install php apache2 mysql git
```

### Pasos

#### 1. Instalar Apache y PHP
```bash
# Apache ya viene con macOS, pero podemos usar Homebrew
brew install httpd

# Editar configuración de Apache
nano /usr/local/etc/httpd/httpd.conf

# Buscar y descomentar esta línea:
# LoadModule rewrite_module lib/httpd/modules/mod_rewrite.so

# Iniciar Apache
brew services start httpd
```

#### 2. Clonar el repositorio
```bash
cd /Library/WebServer/Documents
git clone https://github.com/LoneWolfCode18/CrudPHP.git
cd CrudPHP
```

#### 3. Iniciar MySQL
```bash
brew services start mysql
```

#### 4. Crear base de datos
```bash
mysql -u root -p < database/crud_estudiantes.sql
```

#### 5. Acceder a la aplicación
```
http://localhost/CrudPHP/public/login.php
```

---

## Docker

### Requisitos
- Docker Desktop instalado

### Pasos

#### 1. Crear docker-compose.yml
```yaml
version: '3.8'

services:
  mysql:
    image: mysql:5.7
    environment:
      MYSQL_ROOT_PASSWORD: root
      MYSQL_DATABASE: crud_estudiantes
    ports:
      - "3306:3306"
    volumes:
      - ./database/crud_estudiantes.sql:/docker-entrypoint-initdb.d/crud_estudiantes.sql

  php:
    image: php:7.4-apache
    ports:
      - "80:80"
    volumes:
      - .:/var/www/html
    depends_on:
      - mysql
    environment:
      MYSQL_HOST: mysql
      MYSQL_USER: root
      MYSQL_PASSWORD: root
      MYSQL_DB: crud_estudiantes
```

#### 2. Ejecutar containers
```bash
docker-compose up -d
```

#### 3. Acceder a la aplicación
```
http://localhost/CrudPHP/public/login.php
```

#### 4. Detener containers
```bash
docker-compose down
```

---

## Solución de Problemas

### Error: "404 Not Found"
```bash
# Asegurar que mod_rewrite está habilitado
# En Apache httpd.conf o a2enmod en Linux
# Verificar que .htaccess existe en /public/
```

### Error: "Cannot connect to database"
```bash
# Verificar que MySQL está corriendo
sudo systemctl status mysql  # Linux
brew services list | grep mysql  # macOS

# Verificar credenciales en app/config/database.php
# Asegurar que la BD existe:
mysql -u root -p -e "SHOW DATABASES;"
```

### Error: "Connection refused"
```bash
# Verificar que Apache está escuchando en puerto 80
sudo lsof -i :80  # Linux/macOS
netstat -ano | findstr :80  # Windows

# Reiniciar Apache
sudo systemctl restart apache2  # Linux
brew services restart httpd  # macOS
```

### Error: "Permission denied"
```bash
# Cambiar permisos de carpeta
chmod 755 -R /path/to/CrudPHP
chmod 644 /path/to/CrudPHP/.htaccess

# Cambiar propietario (si es necesario)
chown -R www-data:www-data /path/to/CrudPHP  # Linux
```

### Las sesiones no se guardan
```bash
# Verificar que PHP puede escribir en /tmp
php -r "echo sys_get_temp_dir();"

# Verificar configuración de sesión en php.ini
php -i | grep "session.save_path"

# Crear directorio de sesiones si es necesario
mkdir -p /tmp/php_sessions
chmod 1777 /tmp/php_sessions
```

---

## Verificar la instalación

```bash
# Verificar PHP versión
php -v

# Verificar extensión MySQL
php -m | grep mysql

# Verificar Apache
apache2ctl -v  # Linux
apachectl -v  # macOS
httpd -v  # Windows

# Verificar MySQL
mysql --version
```

## Próximos pasos

Una vez instalado, puedes:

1. **Cambiar contraseñas** de usuarios de prueba
2. **Personalizar colores** en `public/css/styles.css`
3. **Agregar más campos** a la tabla estudiantes
4. **Implementar** funcionalidades adicionales

Para más ayuda, consulta el [README.md](README.md) principal.
