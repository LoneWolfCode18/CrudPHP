<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

requireLogin();
$page_title = 'Detalles del Estudiante';
require_once __DIR__ . '/../layout/header.php';
?>

<div class="header">
    <h1>👁️ Detalles del Estudiante</h1>
</div>

<?php if ($estudiante): ?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <h3><?php echo htmlspecialchars($estudiante['nombre'] . ' ' . $estudiante['apellido']); ?></h3>
    </div>
    <div class="card-body">
        <div style="display: grid; gap: 1.5rem;">
            <div>
                <label class="form-label" style="color: var(--gray-500); font-size: 0.85rem; text-transform: uppercase;">ID</label>
                <p style="font-size: 1.1rem; font-weight: 500;">#<?php echo $estudiante['id']; ?></p>
            </div>

            <div>
                <label class="form-label" style="color: var(--gray-500); font-size: 0.85rem; text-transform: uppercase;">Nombre Completo</label>
                <p style="font-size: 1.1rem; font-weight: 500;"><?php echo htmlspecialchars($estudiante['nombre'] . ' ' . $estudiante['apellido']); ?></p>
            </div>

            <div>
                <label class="form-label" style="color: var(--gray-500); font-size: 0.85rem; text-transform: uppercase;">Correo Electrónico</label>
                <p style="font-size: 1.1rem; font-weight: 500;"><a href="mailto:<?php echo htmlspecialchars($estudiante['correo']); ?>" style="color: var(--primary); text-decoration: none;"><?php echo htmlspecialchars($estudiante['correo']); ?></a></p>
            </div>

            <div>
                <label class="form-label" style="color: var(--gray-500); font-size: 0.85rem; text-transform: uppercase;">Edad</label>
                <p style="font-size: 1.1rem; font-weight: 500;"><?php echo $estudiante['edad']; ?> años</p>
            </div>

            <div>
                <label class="form-label" style="color: var(--gray-500); font-size: 0.85rem; text-transform: uppercase;">Fecha de Registro</label>
                <p style="font-size: 1.1rem; font-weight: 500;"><?php echo date('d/m/Y H:i', strtotime($estudiante['created_at'])); ?></p>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <div class="btn-group">
            <a href="edit.php?id=<?php echo $estudiante['id']; ?>" class="btn btn-warning">✏️ Editar</a>
            <a href="delete.php?id=<?php echo $estudiante['id']; ?>" class="btn btn-danger" onclick="return confirmDelete();">🗑️ Eliminar</a>
            <a href="index.php" class="btn btn-secondary">← Volver</a>
        </div>
    </div>
</div>

<?php else: ?>
<div class="card">
    <div class="card-body text-center">
        <div class="alert alert-danger">
            <strong>✗ Error:</strong> Estudiante no encontrado
        </div>
        <a href="index.php" class="btn btn-primary">← Volver a Estudiantes</a>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
