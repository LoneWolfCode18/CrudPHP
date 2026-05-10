<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

requireLogin();
$page_title = 'Editar Estudiante';
require_once __DIR__ . '/../layout/header.php';

$old_data = $_SESSION['old_data'] ?? [];
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['old_data'], $_SESSION['errors']);
?>

<div class="header">
    <h1>✏️ Editar Estudiante</h1>
    <p>Actualiza la información del estudiante</p>
</div>

<?php if ($estudiante): ?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-body">
        <form method="POST" action="update.php" id="editForm" onsubmit="return validateForm('editForm')">
            <input type="hidden" name="id" value="<?php echo $estudiante['id']; ?>">

            <div class="form-group">
                <label for="nombre" class="form-label">Nombre *</label>
                <input 
                    type="text" 
                    id="nombre" 
                    name="nombre" 
                    class="form-control" 
                    value="<?php echo htmlspecialchars($old_data['nombre'] ?? $estudiante['nombre']); ?>"
                    required
                >
                <?php if (isset($errors['nombre'])): ?>
                    <div class="form-error">✗ <?php echo $errors['nombre']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="apellido" class="form-label">Apellido *</label>
                <input 
                    type="text" 
                    id="apellido" 
                    name="apellido" 
                    class="form-control" 
                    value="<?php echo htmlspecialchars($old_data['apellido'] ?? $estudiante['apellido']); ?>"
                    required
                >
                <?php if (isset($errors['apellido'])): ?>
                    <div class="form-error">✗ <?php echo $errors['apellido']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="correo" class="form-label">Correo Electrónico *</label>
                <input 
                    type="email" 
                    id="correo" 
                    name="correo" 
                    class="form-control" 
                    value="<?php echo htmlspecialchars($old_data['correo'] ?? $estudiante['correo']); ?>"
                    required
                >
                <?php if (isset($errors['correo'])): ?>
                    <div class="form-error">✗ <?php echo $errors['correo']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="edad" class="form-label">Edad *</label>
                <input 
                    type="number" 
                    id="edad" 
                    name="edad" 
                    class="form-control" 
                    value="<?php echo htmlspecialchars($old_data['edad'] ?? $estudiante['edad']); ?>"
                    min="1"
                    max="120"
                    required
                >
                <?php if (isset($errors['edad'])): ?>
                    <div class="form-error">✗ <?php echo $errors['edad']; ?></div>
                <?php endif; ?>
            </div>

            <div class="btn-group" style="justify-content: center;">
                <button type="submit" class="btn btn-success">✓ Actualizar</button>
                <a href="index.php" class="btn btn-secondary">← Cancelar</a>
            </div>
        </form>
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

