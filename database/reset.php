<?php
/**
 * Script para resetear la base de datos
 * ⚠️ CUIDADO: Elimina todos los datos
 * 
 * Uso: php database/reset.php
 */

echo "🔄 Iniciando reseteo de base de datos...\n\n";

require_once __DIR__ . '/../app/config/database.php';

try {
    // Eliminar tablas
    $pdo->exec('DROP TABLE IF EXISTS estudiantes');
    $pdo->exec('DROP TABLE IF EXISTS usuarios');
    echo "✓ Tablas eliminadas\n";

    // Leer el archivo SQL
    $sql = file_get_contents(__DIR__ . '/crud_estudiantes.sql');
    
    // Dividir por ; y ejecutar cada sentencia
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        fn($s) => !empty($s) && !str_starts_with($s, '--')
    );

    foreach ($statements as $statement) {
        $pdo->exec($statement);
    }

    echo "✓ Base de datos recreada exitosamente\n";
    echo "✓ Tablas creadas con datos de prueba\n\n";
    echo "✅ ¡Reseteo completado!\n";
    echo "\nCredenciales de prueba:\n";
    echo "  Admin: admin@example.com / password123\n";
    echo "  Usuario: usuario@example.com / password123\n";

} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
