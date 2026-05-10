<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

$page_title = 'Registrarse';
require_once __DIR__ . '/../layout/header.php';

$old_data = $_SESSION['old_data'] ?? [];
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['old_data'], $_SESSION['errors']);
?>

<div class="header">
    <h1>📝 Crear Cuenta</h1>
    <p>Únete a nuestro sistema</p>
</div>

<div class="card" style="max-width: 500px; margin: 0 auto;">
    <div class="card-body">
        <form method="POST" action="register_process.php" id="registerForm">
            <div class="form-group">
                <label for="nombre" class="form-label">Nombre Completo *</label>
                <input 
                    type="text" 
                    id="nombre" 
                    name="nombre" 
                    class="form-control" 
                    value="<?php echo htmlspecialchars($old_data['nombre'] ?? ''); ?>"
                    placeholder="Tu nombre"
                    required
                >
                <?php if (isset($errors['nombre'])): ?>
                    <div class="form-error">✗ <?php echo $errors['nombre']; ?></div>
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
                    placeholder="tu@email.com"
                    required
                >
                <?php if (isset($errors['correo'])): ?>
                    <div class="form-error">✗ <?php echo $errors['correo']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Contraseña *</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="Mínimo 6 caracteres"
                    required
                >
                <?php if (isset($errors['password'])): ?>
                    <div class="form-error">✗ <?php echo $errors['password']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password_confirm" class="form-label">Confirmar Contraseña *</label>
                <input 
                    type="password" 
                    id="password_confirm" 
                    name="password_confirm" 
                    class="form-control" 
                    placeholder="Repite tu contraseña"
                    required
                >
                <?php if (isset($errors['password_confirm'])): ?>
                    <div class="form-error">✗ <?php echo $errors['password_confirm']; ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-success btn-block" style="margin-bottom: 1rem;">Crear Cuenta</button>
        </form>

        <hr style="border: none; border-top: 1px solid var(--gray-300); margin: 1.5rem 0;">

        <p style="text-align: center; color: var(--gray-500);">
            ¿Ya tienes cuenta?
            <a href="login.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">Inicia sesión aquí</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
