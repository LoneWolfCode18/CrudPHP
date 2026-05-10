<?php
/**
 * Modelo de Estudiante
 * Gestiona todas las operaciones CRUD de estudiantes
 */

require_once __DIR__ . '/../config/database.php';

class Estudiante
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    /**
     * Obtener todos los estudiantes con paginación y búsqueda
     */
    public function getAll($page = 1, $search = '', $orderBy = 'nombre', $order = 'ASC')
    {
        $items_per_page = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $items_per_page;

        // Validar parámetros de ordenamiento
        $allowed_fields = ['id', 'nombre', 'apellido', 'correo', 'edad', 'created_at'];
        $orderBy = in_array($orderBy, $allowed_fields) ? $orderBy : 'nombre';
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';

        $query = "SELECT id, nombre, apellido, correo, edad, created_at FROM estudiantes";
        $count_query = "SELECT COUNT(*) as total FROM estudiantes";

        if (!empty($search)) {
            $search_term = "%{$search}%";
            $query .= " WHERE nombre LIKE ? OR apellido LIKE ? OR correo LIKE ?";
            $count_query .= " WHERE nombre LIKE ? OR apellido LIKE ? OR correo LIKE ?";
        }

        $query .= " ORDER BY {$orderBy} {$order} LIMIT ? OFFSET ?";

        $stmt = $this->pdo->prepare($query);
        $count_stmt = $this->pdo->prepare($count_query);

        if (!empty($search)) {
            $stmt->execute([$search_term, $search_term, $search_term, $items_per_page, $offset]);
            $count_stmt->execute([$search_term, $search_term, $search_term]);
        } else {
            $stmt->execute([$items_per_page, $offset]);
            $count_stmt->execute();
        }

        $estudiantes = $stmt->fetchAll();
        $total = $count_stmt->fetch()['total'];

        return [
            'data' => $estudiantes,
            'total' => $total,
            'page' => $page,
            'total_pages' => ceil($total / $items_per_page),
            'items_per_page' => $items_per_page
        ];
    }

    /**
     * Obtener estudiante por ID
     */
    public function getById($id)
    {
        $query = "SELECT * FROM estudiantes WHERE id = ?";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Crear nuevo estudiante
     */
    public function create($nombre, $apellido, $correo, $edad)
    {
        try {
            // Verificar si el correo ya existe
            if ($this->correoExists($correo)) {
                return ['success' => false, 'message' => 'El correo ya está registrado'];
            }

            $query = "INSERT INTO estudiantes (nombre, apellido, correo, edad) VALUES (?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($query);

            if ($stmt->execute([$nombre, $apellido, $correo, $edad])) {
                return ['success' => true, 'message' => 'Estudiante creado exitosamente', 'id' => $this->pdo->lastInsertId()];
            }

            return ['success' => false, 'message' => 'Error al crear el estudiante'];
        } catch (Exception $e) {
            error_log("Error al crear estudiante: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    /**
     * Actualizar estudiante
     */
    public function update($id, $nombre, $apellido, $correo, $edad)
    {
        try {
            // Verificar si el correo ya existe (excepto el del estudiante actual)
            $query_check = "SELECT id FROM estudiantes WHERE correo = ? AND id != ?";
            $stmt_check = $this->pdo->prepare($query_check);
            $stmt_check->execute([$correo, $id]);

            if ($stmt_check->rowCount() > 0) {
                return ['success' => false, 'message' => 'El correo ya está registrado'];
            }

            $query = "UPDATE estudiantes SET nombre = ?, apellido = ?, correo = ?, edad = ? WHERE id = ?";
            $stmt = $this->pdo->prepare($query);

            if ($stmt->execute([$nombre, $apellido, $correo, $edad, $id])) {
                return ['success' => true, 'message' => 'Estudiante actualizado exitosamente'];
            }

            return ['success' => false, 'message' => 'Error al actualizar'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    /**
     * Eliminar estudiante
     */
    public function delete($id)
    {
        try {
            $query = "DELETE FROM estudiantes WHERE id = ?";
            $stmt = $this->pdo->prepare($query);

            if ($stmt->execute([$id])) {
                return ['success' => true, 'message' => 'Estudiante eliminado exitosamente'];
            }

            return ['success' => false, 'message' => 'Error al eliminar'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    /**
     * Verificar si el correo existe
     */
    public function correoExists($correo)
    {
        $query = "SELECT id FROM estudiantes WHERE correo = ?";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$correo]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Obtener todos los estudiantes para exportación (sin paginación)
     */
    public function getAllForExport($search = '')
    {
        $query = "SELECT id, nombre, apellido, correo, edad, created_at FROM estudiantes";

        if (!empty($search)) {
            $search_term = "%{$search}%";
            $query .= " WHERE nombre LIKE ? OR apellido LIKE ? OR correo LIKE ?";
        }

        $query .= " ORDER BY nombre ASC";

        $stmt = $this->pdo->prepare($query);

        if (!empty($search)) {
            $stmt->execute([$search_term, $search_term, $search_term]);
        } else {
            $stmt->execute();
        }

        return $stmt->fetchAll();
    }

    /**
     * Importar estudiantes desde CSV/Excel
     */
    public function importFromCSV($file_path)
    {
        try {
            $file = fopen($file_path, 'r');
            $count = 0;
            $errors = [];

            // Saltar encabezados
            fgetcsv($file);

            while (($row = fgetcsv($file)) !== false) {
                if (count($row) >= 4) {
                    $nombre = trim($row[0]);
                    $apellido = trim($row[1]);
                    $correo = trim($row[2]);
                    $edad = trim($row[3]);

                    if (!empty($nombre) && !empty($apellido) && !empty($correo) && !empty($edad)) {
                        $result = $this->create($nombre, $apellido, $correo, $edad);
                        if ($result['success']) {
                            $count++;
                        } else {
                            $errors[] = "Error en fila: $correo - " . $result['message'];
                        }
                    }
                }
            }

            fclose($file);

            return ['success' => true, 'message' => "Se importaron $count registros", 'count' => $count, 'errors' => $errors];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    /**
     * Obtener estadísticas
     */
    public function getStats()
    {
        $queries = [
            'total' => 'SELECT COUNT(*) as count FROM estudiantes',
            'edad_promedio' => 'SELECT AVG(edad) as promedio FROM estudiantes',
            'edad_minima' => 'SELECT MIN(edad) as minima FROM estudiantes',
            'edad_maxima' => 'SELECT MAX(edad) as maxima FROM estudiantes',
        ];

        $stats = [];
        foreach ($queries as $key => $query) {
            $stmt = $this->pdo->query($query);
            $result = $stmt->fetch();
            $stats[$key] = current($result);
        }

        return $stats;
    }
}
