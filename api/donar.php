<?php
/**
 * API ENDPOINT: REGISTRAR DONACIÓN (JSON)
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

$nombre = clean_input($input['donante_nombre'] ?? '');
$email = clean_input($input['donante_email'] ?? '');
$telefono = clean_input($input['donante_telefono'] ?? '');
$tipo = clean_input($input['tipo_donacion'] ?? 'Kit Haven Completo');
$monto = floatval($input['monto'] ?? 0);
$metodo = clean_input($input['metodo_pago'] ?? 'Nequi');
$mensaje = clean_input($input['mensaje'] ?? '');
$comprobante = 'DON-' . strtoupper(substr(md5(uniqid()), 0, 8));

if (empty($nombre) || empty($email) || $monto <= 0) {
    echo json_encode(['success' => false, 'error' => 'Por favor completa todos los campos requeridos']);
    exit;
}

if ($db_connected && $pdo) {
    try {
        $stmt = $pdo->prepare("INSERT INTO donaciones (donante_nombre, donante_email, donante_telefono, tipo_donacion, monto, metodo_pago, comprobante_ref, mensaje, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Completada')");
        $stmt->execute([$nombre, $email, $telefono, $tipo, $monto, $metodo, $comprobante, $mensaje]);
        echo json_encode([
            'success' => true,
            'comprobante' => $comprobante,
            'message' => '¡Donación registrada con éxito en Asociación Haven!'
        ]);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        exit;
    }
}

// Fallback demo
echo json_encode([
    'success' => true,
    'comprobante' => $comprobante,
    'message' => '¡Donación registrada en modo demostración!'
]);
?>
