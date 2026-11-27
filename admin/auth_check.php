<?php
/**
 * ASOCIACIÓN HAVEN - CONTROL DE AUTENTICACIÓN ADMINISTRATIVA
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/icons.php';

function check_admin_auth() {
    if (empty($_SESSION['admin_user'])) {
        header("Location: " . BASE_URL . "admin/login.php");
        exit;
    }
}

function get_current_admin() {
    return $_SESSION['admin_user'] ?? null;
}
