<?php
/**
 * ASOCIACIÓN HAVEN - DASHBOARD PRINCIPAL
 */
$admin_page_title = 'Resumen General';
$admin_active_tab = 'dashboard';
require_once __DIR__ . '/header.php';

// Cargar métricas clave desde BD
$total_oportunidades = 0;
$oportunidades_activas = 0;
$total_voluntarios = 0;
$voluntarios_pendientes = 0;
$total_participantes = 0;
$total_donaciones = 0;
$monto_donado = 0;
$mensajes_nuevos = 0;

if ($db_connected && $pdo) {
    try {
        $total_oportunidades = $pdo->query("SELECT COUNT(*) FROM oportunidades")->fetchColumn();
        $oportunidades_activas = $pdo->query("SELECT COUNT(*) FROM oportunidades WHERE estado = 'Activa'")->fetchColumn();
        $total_voluntarios = $pdo->query("SELECT COUNT(*) FROM voluntarios")->fetchColumn();
        $voluntarios_pendientes = $pdo->query("SELECT COUNT(*) FROM voluntarios WHERE estado = 'Pendiente'")->fetchColumn();
        $total_participantes = $pdo->query("SELECT COUNT(*) FROM participantes")->fetchColumn();
        $total_donaciones = $pdo->query("SELECT COUNT(*) FROM donaciones")->fetchColumn();
        $monto_donado = $pdo->query("SELECT COALESCE(SUM(monto), 0) FROM donaciones WHERE estado = 'Completada'")->fetchColumn();
        $mensajes_nuevos = $pdo->query("SELECT COUNT(*) FROM mensajes_contacto WHERE leido = 0")->fetchColumn();
    } catch (Exception $e) {}
}
?>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
    <!-- Tarjeta 1: Convocatorias -->
    <div class="admin-card" style="border-left: 5px solid var(--haven-teal);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
            <span style="font-size: 0.82rem; font-weight: 700; color: var(--haven-gray-text); text-transform: uppercase;">Convocatorias & Becas</span>
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-teal-subtle); color: var(--haven-teal); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('award', '', 20) ?>
            </div>
        </div>
        <div style="font-size: 2.2rem; font-weight: 800; color: var(--haven-dark); line-height: 1.1;">
            <?= $oportunidades_activas ?> <small style="font-size: 0.95rem; font-weight: 600; color: var(--haven-gray-text);">activas</small>
        </div>
        <div style="font-size: 0.8rem; color: var(--haven-teal); font-weight: 700; margin-top: 0.5rem;">
            <?= $total_oportunidades ?> publicaciones registradas
        </div>
    </div>

    <!-- Tarjeta 2: Voluntarios -->
    <div class="admin-card" style="border-left: 5px solid var(--haven-yellow);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
            <span style="font-size: 0.82rem; font-weight: 700; color: var(--haven-gray-text); text-transform: uppercase;">Postulaciones Voluntariado</span>
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-yellow-subtle); color: #B7791F; display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('users', '', 20) ?>
            </div>
        </div>
        <div style="font-size: 2.2rem; font-weight: 800; color: var(--haven-dark); line-height: 1.1;">
            <?= $voluntarios_pendientes ?> <small style="font-size: 0.95rem; font-weight: 600; color: #D97706;">por revisar</small>
        </div>
        <div style="font-size: 0.8rem; color: var(--haven-gray-text); font-weight: 600; margin-top: 0.5rem;">
            <?= $total_voluntarios ?> mentores en total
        </div>
    </div>

    <!-- Tarjeta 3: Estudiantes -->
    <div class="admin-card" style="border-left: 5px solid var(--haven-purple);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
            <span style="font-size: 0.82rem; font-weight: 700; color: var(--haven-gray-text); text-transform: uppercase;">Estudiantes Campamento</span>
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-purple-subtle); color: var(--haven-purple); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('book-open', '', 20) ?>
            </div>
        </div>
        <div style="font-size: 2.2rem; font-weight: 800; color: var(--haven-dark); line-height: 1.1;">
            <?= $total_participantes ?> <small style="font-size: 0.95rem; font-weight: 600; color: var(--haven-purple);">Piloto Activo</small>
        </div>
        <div style="font-size: 0.8rem; color: var(--haven-gray-text); font-weight: 600; margin-top: 0.5rem;">
            30 cupos oficiales asignados
        </div>
    </div>

    <!-- Tarjeta 4: Donaciones Recaudadas -->
    <div class="admin-card" style="border-left: 5px solid var(--haven-coral);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
            <span style="font-size: 0.82rem; font-weight: 700; color: var(--haven-gray-text); text-transform: uppercase;">Aportes & Donaciones</span>
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-coral-subtle); color: var(--haven-coral); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('heart', '', 20) ?>
            </div>
        </div>
        <div style="font-size: 2.2rem; font-weight: 800; color: var(--haven-dark); line-height: 1.1;">
            <?= format_cop($monto_donado) ?>
        </div>
        <div style="font-size: 0.8rem; color: var(--haven-coral); font-weight: 700; margin-top: 0.5rem;">
            <?= $total_donaciones ?> transacciones verificadas
        </div>
    </div>
</div>

<!-- Accesos Directos de Administración -->
<div class="admin-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--haven-dark); margin: 0 0 0.25rem 0;">
                Acciones Rápidas de la Directora
            </h3>
            <p style="font-size: 0.85rem; color: var(--haven-gray-text); margin: 0;">
                Publica convocatorias o actualiza fechas límites con un solo clic.
            </p>
        </div>
        <a href="<?= BASE_URL ?>admin/oportunidades.php?action=create" class="btn btn-primary btn-sm">
            <?= haven_icon('award', '', 16) ?>
            <span>Nueva Convocatoria o Beca</span>
        </a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem;">
        <a href="<?= BASE_URL ?>admin/paginas.php" style="display: flex; align-items: center; gap: 1rem; padding: 1.2rem; background: linear-gradient(135deg, rgba(67, 34, 120, 0.08) 0%, rgba(20, 190, 189, 0.08) 100%); border: 1.5px solid var(--haven-purple); border-radius: 14px; text-decoration: none; color: inherit;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: var(--haven-purple); color: #FFFFFF; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(67, 34, 120, 0.25);">
                <?= haven_icon('layout', '', 20) ?>
            </div>
            <div>
                <strong style="display: block; font-size: 0.95rem; color: var(--haven-purple);">Editar Páginas</strong>
                <span style="font-size: 0.8rem; color: var(--haven-dark-light);">Inicio, Kits & Donaciones, Nosotros, Programas, etc.</span>
            </div>
        </a>

        <a href="<?= BASE_URL ?>admin/oportunidades.php" style="display: flex; align-items: center; gap: 1rem; padding: 1.2rem; background: var(--haven-bg-alt); border: 1px solid var(--haven-border); border-radius: 14px; text-decoration: none; color: inherit;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: #FFFFFF; border: 1.5px solid var(--haven-border); display: flex; align-items: center; justify-content: center; color: var(--haven-purple);">
                <?= haven_icon('calendar', '', 20) ?>
            </div>
            <div>
                <strong style="display: block; font-size: 0.95rem; color: var(--haven-dark);">Gestionar Fechas Límites</strong>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);">Extender plazos o cerrar cupos</span>
            </div>
        </a>

        <a href="<?= BASE_URL ?>admin/voluntarios.php" style="display: flex; align-items: center; gap: 1rem; padding: 1.2rem; background: var(--haven-bg-alt); border: 1px solid var(--haven-border); border-radius: 14px; text-decoration: none; color: inherit;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: #FFFFFF; border: 1.5px solid var(--haven-border); display: flex; align-items: center; justify-content: center; color: var(--haven-teal);">
                <?= haven_icon('users', '', 20) ?>
            </div>
            <div>
                <strong style="display: block; font-size: 0.95rem; color: var(--haven-dark);">Revisar Nuevos Voluntarios</strong>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);"><?= $voluntarios_pendientes ?> pendientes por contactar</span>
            </div>
        </a>

        <a href="<?= BASE_URL ?>admin/mensajes.php" style="display: flex; align-items: center; gap: 1rem; padding: 1.2rem; background: var(--haven-bg-alt); border: 1px solid var(--haven-border); border-radius: 14px; text-decoration: none; color: inherit;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: #FFFFFF; border: 1.5px solid var(--haven-border); display: flex; align-items: center; justify-content: center; color: var(--haven-coral);">
                <?= haven_icon('mail', '', 20) ?>
            </div>
            <div>
                <strong style="display: block; font-size: 0.95rem; color: var(--haven-dark);">Buzón de Solicitudes</strong>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);"><?= $mensajes_nuevos ?> mensajes sin leer</span>
            </div>
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
