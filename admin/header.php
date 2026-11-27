<?php
/**
 * ASOCIACIÓN HAVEN - PLANTILLA SUPERIOR DEL PANEL ADMINISTRATIVO
 */
require_once __DIR__ . '/auth_check.php';
check_admin_auth();

$current_admin = get_current_admin();
$active_tab = $admin_active_tab ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($admin_page_title ?? 'Panel de Control') ?> | Admin <?= SITE_NAME ?></title>
    <link rel="icon" type="image/png" href="<?= ASSETS_URL ?>images/logo-haven.png">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/style.css?v=<?= time() ?>">
    <style>
        .admin-layout {
            display: flex;
            min-height: 100vh;
            background: #F8FAFC;
        }
        .admin-sidebar {
            width: 270px;
            background: #FFFFFF;
            border-right: 1.5px solid var(--haven-border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .admin-brand {
            padding: 1.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            border-bottom: 1px solid var(--haven-border);
        }
        .admin-brand-logo {
            width: 44px;
            height: 44px;
            object-fit: contain;
        }
        .admin-nav {
            padding: 1.25rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            flex: 1;
            overflow-y: auto;
        }
        .admin-nav-item {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            color: var(--haven-dark-light);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .admin-nav-item:hover {
            background: var(--haven-purple-subtle);
            color: var(--haven-purple);
        }
        .admin-nav-item.active {
            background: linear-gradient(135deg, var(--haven-purple) 0%, #2D1550 100%);
            color: #FFFFFF;
            box-shadow: 0 4px 14px rgba(67, 34, 120, 0.25);
        }
        .admin-user-footer {
            padding: 1.25rem 1.5rem;
            border-top: 1px solid var(--haven-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #FFFFFF;
        }
        .admin-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }
        .admin-topbar {
            background: #FFFFFF;
            border-bottom: 1.5px solid var(--haven-border);
            padding: 1.2rem 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .admin-content {
            padding: 2.5rem;
            flex: 1;
        }
        .admin-card {
            background: #FFFFFF;
            border: 1.5px solid var(--haven-border);
            border-radius: 20px;
            padding: 1.8rem;
            box-shadow: var(--shadow-xs);
        }
        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.75rem;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
        }
        .admin-badge-active { background: #DCFCE7; color: #166534; }
        .admin-badge-closed { background: #FEE2E2; color: #991B1B; }
        .admin-badge-pending { background: #FEF3C7; color: #92400E; }

        /* Toolbar para selección múltiple, eliminación y buscador */
        .admin-table-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.85rem;
            margin-bottom: 1.25rem;
            padding: 0.85rem 1.15rem;
            background: #FAF9FD;
            border: 1.5px solid var(--haven-border);
            border-radius: 14px;
        }
        .admin-toolbar-actions {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-wrap: wrap;
        }
        .btn-select-toggle {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.84rem;
            font-weight: 600;
            padding: 0.45rem 0.95rem;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-bulk-delete {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.84rem;
            font-weight: 700;
            padding: 0.45rem 1rem;
            border-radius: 10px;
            border: 1.5px solid #FECACA;
            background: #FEE2E2;
            color: #DC2626;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-bulk-delete:disabled {
            opacity: 0.45;
            cursor: not-allowed;
            filter: grayscale(0.5);
            box-shadow: none !important;
        }
        .btn-bulk-delete:not(:disabled) {
            background: var(--haven-coral);
            border-color: var(--haven-coral);
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(235, 73, 50, 0.25);
        }
        .btn-bulk-delete:not(:disabled):hover {
            background: var(--haven-coral-hover);
            transform: translateY(-1px);
        }
        .bulk-count-badge {
            background: rgba(255, 255, 255, 0.28);
            color: #FFFFFF;
            font-size: 0.75rem;
            padding: 0.15rem 0.5rem;
            border-radius: 9999px;
            font-weight: 800;
            margin-left: 2px;
        }
        .admin-search-box {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            background: #FFFFFF;
            border: 1.5px solid var(--haven-border);
            border-radius: 10px;
            padding: 0.42rem 0.85rem;
            min-width: 260px;
            max-width: 100%;
            transition: all 0.2s ease;
        }
        .admin-search-box:focus-within {
            border-color: var(--haven-purple);
            box-shadow: 0 0 0 3px rgba(67, 34, 120, 0.1);
        }
        .admin-search-input {
            border: none;
            outline: none;
            background: transparent;
            font-family: var(--font-body);
            font-size: 0.85rem;
            color: var(--haven-dark);
            width: 100%;
        }
        .admin-search-clear {
            border: none;
            background: none;
            color: var(--haven-gray-light);
            font-size: 1.15rem;
            line-height: 1;
            cursor: pointer;
            padding: 0 2px;
            display: none;
        }
        .admin-search-clear:hover {
            color: var(--haven-dark);
        }
        .col-check {
            width: 44px;
            text-align: center !important;
            vertical-align: middle !important;
            padding-left: 0.75rem !important;
            padding-right: 0.75rem !important;
        }
        .haven-row-check, .haven-check-all {
            width: 17px;
            height: 17px;
            cursor: pointer;
            accent-color: var(--haven-purple);
            vertical-align: middle;
        }
        .haven-table tr.is-selected td {
            background-color: rgba(67, 34, 120, 0.06) !important;
        }
    </style>
</head>
<body>

<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="admin-brand">
            <img src="<?= ASSETS_URL ?>images/logo-haven-transparent.png" alt="Logo Haven" class="admin-brand-logo">
            <div>
                <strong style="font-size: 1.15rem; color: var(--haven-purple); display: block; line-height: 1.2;">Haven Admin</strong>
                <span style="font-size: 0.78rem; color: var(--haven-teal); font-weight: 700;">Gestión de Contenidos</span>
            </div>
        </div>

        <nav class="admin-nav">
            <a href="<?= BASE_URL ?>admin/index.php" class="admin-nav-item <?= $active_tab === 'dashboard' ? 'active' : '' ?>">
                <?= haven_icon('grid', '', 18) ?>
                <span>Resumen General</span>
            </a>
            <a href="<?= BASE_URL ?>admin/paginas.php" class="admin-nav-item <?= in_array($active_tab, ['paginas', 'pagina_principal']) ? 'active' : '' ?>">
                <?= haven_icon('layout', '', 18) ?>
                <span>Editar Páginas</span>
            </a>
            <a href="<?= BASE_URL ?>admin/oportunidades.php" class="admin-nav-item <?= $active_tab === 'oportunidades' ? 'active' : '' ?> notranslate" translate="no">
                <?= haven_icon('award', '', 18) ?>
                <span>Convocatorias (Becas & Mentores)</span>
            </a>
            <a href="<?= BASE_URL ?>admin/voluntarios.php" class="admin-nav-item <?= $active_tab === 'voluntarios' ? 'active' : '' ?>">
                <?= haven_icon('users', '', 18) ?>
                <span>Postulaciones a Convocatoria</span>
            </a>
            <a href="<?= BASE_URL ?>admin/participantes.php" class="admin-nav-item <?= $active_tab === 'participantes' ? 'active' : '' ?>">
                <?= haven_icon('book-open', '', 18) ?>
                <span>Estudiantes Campamento</span>
            </a>
            <a href="<?= BASE_URL ?>admin/donaciones.php" class="admin-nav-item <?= $active_tab === 'donaciones' ? 'active' : '' ?>">
                <?= haven_icon('heart', '', 18) ?>
                <span>Donaciones & Kits</span>
            </a>
            <a href="<?= BASE_URL ?>admin/mensajes.php" class="admin-nav-item <?= $active_tab === 'mensajes' ? 'active' : '' ?>">
                <?= haven_icon('mail', '', 18) ?>
                <span>Mensajes Recibidos</span>
            </a>
        </nav>

        <div class="admin-user-footer">
            <div>
                <strong style="font-size: 0.88rem; color: var(--haven-dark); display: block;">
                    <?= htmlspecialchars($current_admin['nombre']) ?>
                </strong>
                <span style="font-size: 0.75rem; color: var(--haven-gray-text);">Directora / Admin</span>
            </div>
            <a href="<?= BASE_URL ?>admin/logout.php" title="Cerrar Sesión" style="color: #EF4444; padding: 6px; border-radius: 8px;">
                <?= haven_icon('log-out', '', 18) ?>
            </a>
        </div>
    </aside>

    <!-- Área Principal -->
    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <h2 style="font-size: 1.45rem; font-weight: 800; color: var(--haven-dark); margin: 0;">
                    <?= htmlspecialchars($admin_page_title ?? 'Panel de Control') ?>
                </h2>
                <p style="font-size: 0.85rem; color: var(--haven-gray-text); margin: 0.2rem 0 0 0;">
                    Gestión y actualización en tiempo real de la plataforma pública Haven.
                </p>
            </div>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <a href="<?= BASE_URL ?>index.php" target="_blank" class="btn btn-outline-purple btn-sm" style="font-size: 0.82rem;">
                    <?= haven_icon('globe', '', 14) ?>
                    <span>Ver Sitio Web en Vivo</span>
                </a>
            </div>
        </header>

        <div class="admin-content">
