<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

requireLogin();
$page_title = 'Crear Estudiante';
require_once __DIR__ . '/../layout/header.php';

$old_data = $_SESSION['old_data'] ?? [];
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['old_data'], $_SESSION['errors']);
?>

<div class="header">
    <h1>➕ Crear Nuevo Estudiante</h1>
    <p>Completa el formulario para registrar un nuevo estudiante</p>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-body">
        <form method="POST" action="store.php" id="createForm" onsubmit="return validateForm('createForm')">
            <div class="form-group">
                <label for="nombre" class="form-label">Nombre *</label>
                <input 
                    type="text" 
                    id="nombre" 
                    name="nombre" 
                    class="form-control" 
                    value="<?php echo htmlspecialchars($old_data['nombre'] ?? ''); ?>"
                    placeholder="Ej: Juan"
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
                    value="<?php echo htmlspecialchars($old_data['apellido'] ?? ''); ?>"
                    placeholder="Ej: García"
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
                    value="<?php echo htmlspecialchars($old_data['correo'] ?? ''); ?>"
                    placeholder="Ej: juan@example.com"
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
                    value="<?php echo htmlspecialchars($old_data['edad'] ?? ''); ?>"
                    min="1"
                    max="120"
                    placeholder="Ej: 20"
                    required
                >
                <?php if (isset($errors['edad'])): ?>
                    <div class="form-error">✗ <?php echo $errors['edad']; ?></div>
                <?php endif; ?>
            </div>

            <div class="btn-group" style="justify-content: center;">
                <button type="submit" class="btn btn-success">✓ Guardar Estudiante</button>
                <a href="index.php" class="btn btn-secondary">← Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

