<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? APP_NAME; ?></title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../middleware/auth.php';
    ?>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <a href="index.php" class="navbar-brand">🎓 GestionEstudiantes</a>
                
                <ul class="navbar-nav">
                    <?php if (isLoggedIn()): ?>
                        <li><a href="index.php" class="navbar-link">Inicio</a></li>
                        <?php if (isAdmin()): ?>
                            <li><a href="create.php" class="navbar-link">+ Nuevo Estudiante</a></li>
                        <?php endif; ?>

                        <li style="display: flex; gap: 1rem; align-items: center;">
                            <span class="navbar-link">Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span>
                            <button id="themeToggle" class="theme-toggle">🌙</button>
                            <a href="logout.php" class="navbar-link">Logout</a>
                        </li>
                    <?php else: ?>
                        <li><a href="login.php" class="navbar-link">Login</a></li>
                        <li><a href="register.php" class="navbar-link">Registro</a></li>
                        <li><button id="themeToggle" class="theme-toggle">🌙</button></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <main class="container" style="padding: 2rem 0;">
        <?php
        // Mostrar alertas
        if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <div style="flex: 1;">
                    <strong>✓ Éxito:</strong> <?php echo htmlspecialchars($_SESSION['success']); ?>
                </div>
                <button class="alert-close">×</button>
            </div>
            <?php unset($_SESSION['success']);
        endif;

        if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <div style="flex: 1;">
                    <strong>✗ Error:</strong> <?php echo htmlspecialchars($_SESSION['error']); ?>
                </div>
                <button class="alert-close">×</button>
            </div>
            <?php unset($_SESSION['error']);
        endif;

        if (isset($_SESSION['warning'])): ?>
            <div class="alert alert-warning">
                <div style="flex: 1;">
                    <strong>⚠ Advertencia:</strong> <?php echo htmlspecialchars($_SESSION['warning']); ?>
                </div>
                <button class="alert-close">×</button>
            </div>
            <?php unset($_SESSION['warning']);
        endif;

        if (isset($_SESSION['errors']) && is_array($_SESSION['errors'])): ?>
            <div class="alert alert-danger">
                <div style="flex: 1;">
                    <strong>✗ Errores de validación:</strong>
                    <ul style="margin-top: 0.5rem; margin-left: 1rem;">
                        <?php foreach ($_SESSION['errors'] as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <button class="alert-close">×</button>
            </div>
            <?php unset($_SESSION['errors']);
        endif;

        if (isset($_SESSION['warnings']) && is_array($_SESSION['warnings'])): ?>
            <div class="alert alert-warning">
                <div style="flex: 1;">
                    <strong>⚠ Advertencias:</strong>
                    <ul style="margin-top: 0.5rem; margin-left: 1rem;">
                        <?php foreach ($_SESSION['warnings'] as $warning): ?>
                            <li><?php echo htmlspecialchars($warning); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <button class="alert-close">×</button>
            </div>
            <?php unset($_SESSION['warnings']);
        endif;
        ?>
