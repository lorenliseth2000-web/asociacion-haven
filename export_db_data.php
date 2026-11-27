<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';

if ($db_connected && $pdo) {
    $tables = ['configuracion_sitio', 'voluntarios', 'oportunidades', 'usuarios_admin', 'participantes', 'donaciones', 'mensajes_contacto'];
    $data = [];
    foreach ($tables as $t) {
        try {
            $stmt = $pdo->query("SELECT * FROM `$t`");
            $data[$t] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $data[$t] = [];
        }
    }
    file_put_contents(__DIR__ . '/includes/default_data.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo "Exported default_data.json successfully with " . count($data['configuracion_sitio']) . " configs and " . count($data['oportunidades']) . " oportunidades.\n";
} else {
    echo "DB not connected locally\n";
}
