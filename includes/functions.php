<?php
/**
 * ASOCIACIÓN HAVEN - FUNCIONES AUXILIARES GLOBALES
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

/**
 * Sanitizar entradas del usuario
 */
function clean_input($data) {
    if (is_array($data)) {
        return array_map('clean_input', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Establecer mensaje Flash en sesión
 */
function set_flash_message($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type, // 'success', 'danger', 'warning', 'info'
        'message' => $message
    ];
}

/**
 * Obtener y limpiar mensaje Flash
 */
function get_flash_message() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Formatear moneda colombiana (COP)
 */
function format_cop($amount) {
    return '$ ' . number_format($amount, 0, ',', '.');
}

/**
 * Formatear fecha legible en español
 */
function format_date_es($dateStr) {
    if (!$dateStr) return 'N/A';
    $timestamp = strtotime($dateStr);
    $meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
    $dia = date('d', $timestamp);
    $mes = $meses[(int)date('m', $timestamp) - 1];
    $anio = date('Y', $timestamp);
    return "{$dia} {$mes}, {$anio}";
}

/**
 * Verificar página activa para clases de menú
 */
function is_active($page_name) {
    $current = basename($_SERVER['PHP_SELF'], '.php');
    return ($current === $page_name) ? 'active' : '';
}

/**
 * Obtener estadísticas globales de impacto
 */
function get_impact_stats() {
    global $pdo, $db_connected;

    // Valores por defecto basados en el proyecto oficial
    $stats = [
        'participantes' => 30,
        'comunidades' => 4,
        'horas' => 320,
        'voluntarios' => 18,
        'kits' => 30,
        'oportunidades' => 4
    ];

    if ($db_connected && $pdo) {
        try {
            $p_count = $pdo->query("SELECT COUNT(*) FROM participantes WHERE estado = 'Activo'")->fetchColumn();
            if ($p_count > 0) $stats['participantes'] = (int)$p_count;

            $v_count = $pdo->query("SELECT COUNT(*) FROM voluntarios WHERE estado = 'Aprobado'")->fetchColumn();
            if ($v_count > 0) $stats['voluntarios'] = (int)$v_count;

            $o_count = $pdo->query("SELECT COUNT(*) FROM oportunidades WHERE estado = 'Activa'")->fetchColumn();
            if ($o_count > 0) $stats['oportunidades'] = (int)$o_count;

            $d_sum = $pdo->query("SELECT SUM(monto) FROM donaciones WHERE estado = 'Completada'")->fetchColumn();
            $stats['donaciones_monto'] = $d_sum ? (float)$d_sum : 6950000;

            $d_count = $pdo->query("SELECT COUNT(*) FROM donaciones WHERE estado = 'Completada'")->fetchColumn();
            $stats['donaciones_count'] = $d_count ? (int)$d_count : 14;
        } catch (Exception $e) {
            // Silencioso, retiene los valores del proyecto
        }
    }

    return $stats;
}

/**
 * Generador de folio único para certificados
 */
function generate_certificate_code() {
    $year = date('Y');
    $rand = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6));
    return "HAVEN-{$year}-CERT-{$rand}";
}

/**
 * Obtener todas las configuraciones del sitio como array clave => valor
 */
function get_site_config_all() {
    global $pdo, $db_connected;
    static $config_cache = null;

    if ($config_cache !== null) {
        return $config_cache;
    }

    $config_cache = [];
    if ($db_connected && $pdo) {
        try {
            $stmt = $pdo->query("SELECT clave, valor FROM configuracion_sitio");
            while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
                $config_cache[$row[0]] = $row[1];
            }
        } catch (Exception $e) {
            // Silencioso
        }
    }

    // Si la BD no está conectada o está vacía (como en la nube sin MySQL externo),
    // cargar valores exactos exportados de la base de datos local
    if (empty($config_cache)) {
        $json_file = __DIR__ . '/default_data.json';
        if (file_exists($json_file)) {
            $data = json_decode(file_get_contents($json_file), true);
            if (!empty($data['configuracion_sitio'])) {
                foreach ($data['configuracion_sitio'] as $item) {
                    if (isset($item['clave']) && isset($item['valor'])) {
                        $config_cache[$item['clave']] = $item['valor'];
                    }
                }
            }
        }
    }
    return $config_cache;
}

/**
 * Obtener un valor específico de la configuración del sitio
 */
function get_site_config($clave, $default = '') {
    $configs = get_site_config_all();
    return $configs[$clave] ?? $default;
}

/**
 * Resolver URL de imagen para Kits (sea subida personalizada o assets predeterminado)
 */
function get_kit_image_url($key, $default_rel_path) {
    $custom = get_site_config($key, '');
    if (!empty($custom)) {
        if (strpos($custom, 'http') === 0 || strpos($custom, '/') === 0) {
            return $custom;
        }
        return ASSETS_URL . 'uploads/kits/' . $custom;
    }
    return ASSETS_URL . $default_rel_path;
}
