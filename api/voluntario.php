<?php
/**
 * API ENDPOINT: POSTULACIÓN VOLUNTARIO (JSON)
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

$nombre = clean_input($input['nombre_completo'] ?? '');
$email = clean_input($input['email'] ?? '');
$telefono = clean_input($input['telefono'] ?? '');
$ciudad = clean_input($input['ciudad'] ?? '');
$profesion = clean_input($input['profesion'] ?? '');
$area = clean_input($input['area_interes'] ?? 'Inglés funcional');
$modalidad = clean_input($input['modalidad'] ?? 'Híbrida');
$disponibilidad = clean_input($input['disponibilidad_horas'] ?? '4 horas/semana');
$motivacion = clean_input($input['motivacion'] ?? '');

if (empty($nombre) || empty($email) || empty($telefono)) {
    echo json_encode(['success' => false, 'error' => 'Por favor completa los campos obligatorios']);
    exit;
}

if ($db_connected && $pdo) {
    try {
        $stmt = $pdo->prepare("INSERT INTO voluntarios (nombre_completo, email, telefono, ciudad, profesion, area_interes, modalidad, disponibilidad_horas, motivacion, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pendiente')");
        $stmt->execute([$nombre, $email, $telefono, $ciudad, $profesion, $area, $modalidad, $disponibilidad, $motivacion]);
        echo json_encode([
            'success' => true,
            'message' => '¡Postulación recibida! Nuestro equipo te contactará pronto.'
        ]);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        exit;
    }
}

echo json_encode([
    'success' => true,
    'message' => '¡Postulación recibida en modo demostración!'
]);
?>
