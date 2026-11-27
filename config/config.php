<?php
/**
 * ASOCIACIÓN HAVEN - CONFIGURACIÓN GLOBAL
 * Lema: "Abrimos caminos donde los sueños buscan una oportunidad."
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuración general
define('SITE_NAME', 'Asociación Haven');
define('SITE_TAGLINE', 'Abrimos caminos donde los sueños buscan una oportunidad.');
define('SITE_EMAIL', 'asociacionhaven@gmail.com');
define('SITE_PHONE', '+57 (311) 789-4455');
define('SITE_LOCATION', 'Quibdó, Chocó — Colombia');

// Colores Institucionales Oficiales (Extraídos del Logo)
define('COLOR_PURPLE', '#5B2383');    // Púrpura Inspiración Haven
define('COLOR_PURPLE_LIGHT', '#7B35A8');
define('COLOR_TEAL', '#00A89D');      // Turquesa Conexión y Futuro
define('COLOR_TEAL_LIGHT', '#00C4B4');
define('COLOR_CORAL', '#E84E38');     // Coral Juventud y Energía
define('COLOR_CORAL_LIGHT', '#FF634D');
define('COLOR_YELLOW', '#F6B22B');    // Sol / Amarillo Oportunidad
define('COLOR_YELLOW_LIGHT', '#FFC84A');

// Detección dinámica de BASE_URL para compatibilidad con XAMPP, Render y servidores locales
$is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
    || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

$protocol = $is_https ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$script_name = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));

// Ajustar si estamos en un subdirectorio o dentro de /admin o /api
$base_dir = preg_replace('/(\/admin|\/api|\/config|\/includes)$/', '', $script_name);
$base_url = rtrim($protocol . $host . $base_dir, '/') . '/';

define('BASE_URL', $base_url);
define('ASSETS_URL', BASE_URL . 'assets/');

// Zona horaria
date_default_timezone_set('America/Bogota');
?>
