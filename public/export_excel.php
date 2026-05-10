<?php
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/middleware/auth.php';
require_once __DIR__ . '/../app/controllers/EstudianteController.php';

requireLogin();

$controller = new EstudianteController();
$controller->exportExcel();
