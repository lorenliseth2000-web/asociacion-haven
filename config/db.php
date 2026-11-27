<?php
/**
 * ASOCIACIÓN HAVEN - CONEXIÓN A BASE DE DATOS (XAMPP / MySQL / MariaDB)
 */

require_once __DIR__ . '/config.php';

$db_host = getenv('DB_HOST') ?: '127.0.0.1';
$db_port = getenv('DB_PORT') ?: '3306';
$db_name = getenv('DB_NAME') ?: 'asociacion_haven';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$db_charset = 'utf8mb4';

$pdo = null;
$db_connected = false;
$db_error = null;

try {
    $dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset={$db_charset}";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
    $db_connected = true;
} catch (PDOException $e) {
    // Si la base de datos no existe o el servidor no está corriendo
    $db_connected = false;
    $db_error = $e->getMessage();
}

/**
 * Función auxiliar para verificar la salud de la BD
 */
function check_db_connection() {
    global $db_connected, $db_error;
    return [
        'connected' => $db_connected,
        'error' => $db_error
    ];
}
?>
