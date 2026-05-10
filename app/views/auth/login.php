<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

$page_title = 'Iniciar Sesión';
require_once __DIR__ . '/../layout/header.php';
?>

<div class="header">
    <h1>🔐 Iniciar Sesión</h1>
    <p>Accede a tu cuenta</p>
</div>

<div class="card" style="max-width: 500px; margin: 0 auto;">
    <div class="card-body">
        <form method="POST" action="login_process.php" id="loginForm">
            <div class="form-group">
                <label for="correo" class="form-label">Correo Electrónico *</label>
                <input 
                    type="email" 
                    id="correo" 
                    name="correo" 
                    class="form-control" 
                    placeholder="tu@email.com"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Contraseña *</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="••••••••"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="margin-bottom: 1rem;">Iniciar Sesión</button>
        </form>

        <hr style="border: none; border-top: 1px solid var(--gray-300); margin: 1.5rem 0;">

        <p style="text-align: center; margin-bottom: 1rem; color: var(--gray-500);">
            ¿No tienes cuenta?
            <a href="register.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">Regístrate aquí</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
