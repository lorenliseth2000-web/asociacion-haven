<?php
/**
 * API ENDPOINT: MENSAJES DE CONTACTO Y ESCUELAS (JSON)
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

$tipo = clean_input($input['tipo'] ?? 'Contacto General');
$nombre = clean_input($input['nombre'] ?? '');
$email = clean_input($input['email'] ?? '');
$telefono = clean_input($input['telefono'] ?? '');
$institucion = clean_input($input['institucion_empresa'] ?? '');
$municipio = clean_input($input['municipio_comunidad'] ?? '');
$asunto = clean_input($input['asunto'] ?? 'Mensaje desde la web');
$mensaje = clean_input($input['mensaje'] ?? '');

if (empty($nombre) || empty($email) || empty($mensaje)) {
    echo json_encode(['success' => false, 'error' => 'Por favor completa los campos requeridos']);
    exit;
}

if ($db_connected && $pdo) {
    try {
        $stmt = $pdo->prepare("INSERT INTO mensajes_contacto (tipo, nombre, email, telefono, institucion_empresa, municipio_comunidad, asunto, mensaje, leido) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)");
        $stmt->execute([$tipo, $nombre, $email, $telefono, $institucion, $municipio, $asunto, $mensaje]);
        echo json_encode([
            'success' => true,
            'message' => '¡Mensaje recibido con éxito en Asociación Haven!'
        ]);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        exit;
    }
}

echo json_encode([
    'success' => true,
    'message' => '¡Mensaje recibido en modo demostración!'
]);
?>
