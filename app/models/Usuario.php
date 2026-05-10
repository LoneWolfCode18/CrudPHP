<?php
/**
 * Modelo de Usuario
 * Gestiona la autenticación y datos de usuarios
 */

require_once __DIR__ . '/../config/database.php';

class Usuario
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    /**
     * Registrar un nuevo usuario
     */
    public function register($nombre, $correo, $password, $rol = 'usuario')
    {
        try {
            // Verificar si el correo ya existe
            $query = "SELECT id FROM usuarios WHERE correo = ?";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([$correo]);
            
            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'El correo ya está registrado'];
            }

            // Registrar usuario
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
            $query = "INSERT INTO usuarios (nombre, correo, password, rol, estado) VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($query);
            
            if ($stmt->execute([$nombre, $correo, $password_hash, $rol, 'activo'])) {
                return ['success' => true, 'message' => 'Usuario registrado exitosamente'];
            }
            
            return ['success' => false, 'message' => 'Error al registrar el usuario'];
        } catch (Exception $e) {
            error_log("Error en registro: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error en el servidor'];
        }
    }

    /**
     * Iniciar sesión
     */
    public function login($correo, $password)
    {
        try {
            $query = "SELECT id, nombre, correo, rol, estado FROM usuarios WHERE correo = ?";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([$correo]);
            
            if ($stmt->rowCount() === 0) {
                return ['success' => false, 'message' => 'Correo o contraseña incorrectos'];
            }

            $usuario = $stmt->fetch();

            if ($usuario['estado'] !== 'activo') {
                return ['success' => false, 'message' => 'Usuario desactivado'];
            }

            // Verificar contraseña
            $query_pwd = "SELECT password FROM usuarios WHERE id = ?";
            $stmt_pwd = $this->pdo->prepare($query_pwd);
            $stmt_pwd->execute([$usuario['id']]);
            $pwd_data = $stmt_pwd->fetch();

            if (!password_verify($password, $pwd_data['password'])) {
                return ['success' => false, 'message' => 'Correo o contraseña incorrectos'];
            }

            // Crear sesión
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_correo'] = $usuario['correo'];
            $_SESSION['usuario_rol'] = $usuario['rol'];
            $_SESSION['login_time'] = time();

            return ['success' => true, 'message' => 'Sesión iniciada correctamente'];
        } catch (Exception $e) {
            error_log("Error en login: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error en el servidor'];
        }
    }

    /**
     * Cerrar sesión
     */
    public function logout()
    {
        session_destroy();
        return true;
    }

    /**
     * Obtener usuario por ID
     */
    public function getById($id)
    {
        $query = "SELECT id, nombre, correo, rol, estado, created_at FROM usuarios WHERE id = ?";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Obtener todos los usuarios (solo admin)
     */
    public function getAll($page = 1, $search = '')
    {
        $items_per_page = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $items_per_page;

        $query = "SELECT * FROM usuarios";
        $count_query = "SELECT COUNT(*) as total FROM usuarios";

        if (!empty($search)) {
            $search_term = "%{$search}%";
            $query .= " WHERE nombre LIKE ? OR correo LIKE ?";
            $count_query .= " WHERE nombre LIKE ? OR correo LIKE ?";
        }

        $query .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";

        $stmt = $this->pdo->prepare($query);
        $count_stmt = $this->pdo->prepare($count_query);

        if (!empty($search)) {
            $stmt->execute([$search_term, $search_term, $items_per_page, $offset]);
            $count_stmt->execute([$search_term, $search_term]);
        } else {
            $stmt->execute([$items_per_page, $offset]);
            $count_stmt->execute();
        }

        $usuarios = $stmt->fetchAll();
        $total = $count_stmt->fetch()['total'];

        return [
            'data' => $usuarios,
            'total' => $total,
            'page' => $page,
            'total_pages' => ceil($total / $items_per_page)
        ];
    }

    /**
     * Cambiar contraseña
     */
    public function changePassword($id, $old_password, $new_password)
    {
        try {
            $query = "SELECT password FROM usuarios WHERE id = ?";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([$id]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($old_password, $user['password'])) {
                return ['success' => false, 'message' => 'Contraseña actual incorrecta'];
            }

            $password_hash = password_hash($new_password, PASSWORD_BCRYPT);
            $query = "UPDATE usuarios SET password = ? WHERE id = ?";
            $stmt = $this->pdo->prepare($query);

            if ($stmt->execute([$password_hash, $id])) {
                return ['success' => true, 'message' => 'Contraseña actualizada'];
            }

            return ['success' => false, 'message' => 'Error al actualizar'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
}
