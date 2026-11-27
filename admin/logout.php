<?php
/**
 * ASOCIACIÓN HAVEN - CERRAR SESIÓN ADMINISTRADOR
 */
require_once __DIR__ . '/../config/config.php';

unset($_SESSION['admin_user']);
session_destroy();

header("Location: " . BASE_URL . "admin/login.php?logout=1");
exit;
