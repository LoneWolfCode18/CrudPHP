<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../middleware/auth.php';

requireLogin();
$page_title = 'Gestión de Estudiantes';
require_once __DIR__ . '/../layout/header.php';
?>

<div class="header">
    <h1>📚 Gestión de Estudiantes</h1>
    <p>Administra el registro de estudiantes de forma eficiente</p>
</div>

<!-- Estadísticas -->
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-label">Total de Estudiantes</div>
        <div class="stat-number"><?php echo $stats['total'] ?? 0; ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Edad Promedio</div>
        <div class="stat-number"><?php echo round($stats['edad_promedio'] ?? 0, 1); ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Edad Mínima</div>
        <div class="stat-number"><?php echo $stats['edad_minima'] ?? '-'; ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Edad Máxima</div>
        <div class="stat-number"><?php echo $stats['edad_maxima'] ?? '-'; ?></div>
    </div>
</div>
<?php endif; ?>

<!-- Búsqueda y filtros -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="index.php" class="search-box">
            <input 
                type="text" 
                name="search" 
                class="form-control search-input" 
                placeholder="Buscar por nombre, apellido o correo..."
                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
            >
            <button type="submit" class="btn btn-primary">🔍 Buscar</button>
            <a href="index.php" class="btn btn-secondary">Limpiar</a>
        </form>

            <div class="btn-group" style="justify-content: flex-end;">
            <?php if (isAdmin()): ?>
                <a href="create.php" class="btn btn-success">+ Nuevo Estudiante</a>
            <?php endif; ?>

            <button onclick="showImportModal()" class="btn btn-info">📤 Importar CSV</button>
            <button onclick="exportData('pdf')" class="btn btn-warning">📄 Exportar PDF</button>
            <button onclick="exportData('excel')" class="btn btn-info">📊 Exportar Excel</button>
        </div>
    </div>
</div>

<!-- Tabla de estudiantes -->
<?php if (!empty($resultado['data'])): ?>
<div class="card">
    <div class="card-body">
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th onclick="sortTable('id')" style="cursor: pointer;">ID ↕️</th>
                        <th onclick="sortTable('nombre')" style="cursor: pointer;">Nombre ↕️</th>
                        <th onclick="sortTable('apellido')" style="cursor: pointer;">Apellido ↕️</th>
                        <th onclick="sortTable('correo')" style="cursor: pointer;">Correo ↕️</th>
                        <th onclick="sortTable('edad')" style="cursor: pointer;">Edad ↕️</th>
                        <th onclick="sortTable('created_at')" style="cursor: pointer;">Fecha de Registro ↕️</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultado['data'] as $estudiante): ?>
                        <tr>
                            <td><strong>#<?php echo $estudiante['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($estudiante['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($estudiante['apellido']); ?></td>
                            <td><?php echo htmlspecialchars($estudiante['correo']); ?></td>
                            <td><?php echo $estudiante['edad']; ?> años</td>
                            <td><?php echo date('d/m/Y', strtotime($estudiante['created_at'])); ?></td>
                            <td>
                                <div class="btn-group" style="gap: 0.25rem;">
                                    <a href="show.php?id=<?php echo $estudiante['id']; ?>" class="btn btn-sm btn-info">👁️ Ver</a>
                                    <?php if (isAdmin()): ?>
                                        <a href="edit.php?id=<?php echo $estudiante['id']; ?>" class="btn btn-sm btn-warning">✏️ Editar</a>
                                        <a href="delete.php?id=<?php echo $estudiante['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete();">🗑️ Eliminar</a>
                                    <?php endif; ?>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Paginación -->
<?php if ($resultado['total_pages'] > 1): ?>
<div style="text-align: center; margin-top: 2rem;">
    <ul class="pagination">
        <?php if ($resultado['page'] > 1): ?>
            <li><a href="?page=1<?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" class="pagination-link">« Primera</a></li>
            <li><a href="?page=<?php echo $resultado['page'] - 1; ?><?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" class="pagination-link">‹ Anterior</a></li>
        <?php endif; ?>

        <?php
        $start = max(1, $resultado['page'] - 2);
        $end = min($resultado['total_pages'], $resultado['page'] + 2);

        for ($i = $start; $i <= $end; $i++):
        ?>
            <li>
                <a href="?page=<?php echo $i; ?><?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" 
                   class="pagination-link <?php echo $i === $resultado['page'] ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            </li>
        <?php endfor; ?>

        <?php if ($resultado['page'] < $resultado['total_pages']): ?>
            <li><a href="?page=<?php echo $resultado['page'] + 1; ?><?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" class="pagination-link">Siguiente ›</a></li>
            <li><a href="?page=<?php echo $resultado['total_pages']; ?><?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" class="pagination-link">Última »</a></li>
        <?php endif; ?>
    </ul>
    <p class="text-muted">Página <?php echo $resultado['page']; ?> de <?php echo $resultado['total_pages']; ?> | Total: <?php echo $resultado['total']; ?> estudiantes</p>
</div>
<?php endif; ?>

<?php else: ?>
<div class="card">
    <div class="card-body text-center">
        <p style="font-size: 1.5rem; color: var(--gray-500);">📭 No hay estudiantes registrados</p>
        <p class="text-muted"><?php echo isAdmin() ? 'Comienza agregando el primer estudiante.' : 'Contacta a un administrador para agregar registros.'; ?></p>
        <?php if (isAdmin()): ?>
            <a href="create.php" class="btn btn-primary mt-3">+ Crear Primer Estudiante</a>
        <?php endif; ?>

    </div>
</div>
<?php endif; ?>

<!-- Modal de Importación -->
<div id="importModal" class="modal">
    <div class="modal-content">
        <div class="card">
            <div class="card-header">
                <h3>📤 Importar Estudiantes desde CSV</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="import.php" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">Seleccionar archivo CSV:</label>
                        <input type="file" name="file" class="form-control" accept=".csv,.txt" required>
                        <small class="form-text">
                            El archivo debe contener las columnas: nombre, apellido, correo, edad
                        </small>
                    </div>
                    <div class="btn-group">
                        <button type="submit" class="btn btn-success btn-block">Importar</button>
                        <button type="button" class="btn btn-secondary btn-block" onclick="closeImportModal()">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

