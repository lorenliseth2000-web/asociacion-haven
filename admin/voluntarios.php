<?php
/**
 * ASOCIACIÓN HAVEN - GESTIÓN DE VOLUNTARIOS Y MENTORES
 */
$admin_page_title = 'Postulaciones de Voluntarios';
$admin_active_tab = 'voluntarios';
require_once __DIR__ . '/header.php';

$mensaje_exito = null;
$mensaje_error = null;

// Eliminar múltiples postulaciones de voluntarios
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_seleccionados']) && !empty($_POST['selected_ids']) && $db_connected && $pdo) {
    try {
        $ids = array_filter(array_map('intval', (array)$_POST['selected_ids']));
        if (!empty($ids)) {
            $in_clause = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $pdo->prepare("DELETE FROM voluntarios WHERE id IN ($in_clause)");
            $stmt->execute($ids);
            $count = count($ids);
            $mensaje_exito = "Se eliminaron {$count} postulación(es) de voluntarios del sistema.";
        }
    } catch (Exception $e) {
        $mensaje_error = "Error al eliminar registros: " . $e->getMessage();
    }
}

// Cambiar estado del voluntario
if (isset($_GET['cambiar_estado']) && isset($_GET['id'])) {
    $nuevo_estado = $_GET['cambiar_estado'];
    $target_id = (int)$_GET['id'];
    $validos = ['Pendiente', 'Aprobado', 'Contactado', 'Rechazado'];
    if (in_array($nuevo_estado, $validos) && $db_connected && $pdo) {
        try {
            $stmt = $pdo->prepare("UPDATE voluntarios SET estado = ? WHERE id = ?");
            $stmt->execute([$nuevo_estado, $target_id]);
            $mensaje_exito = "Estado del voluntario actualizado a '{$nuevo_estado}'.";
        } catch (Exception $e) {}
    }
}

// Eliminar postulación individual de voluntario
if (isset($_GET['eliminar']) && isset($_GET['id']) && $db_connected && $pdo) {
    try {
        $stmt = $pdo->prepare("DELETE FROM voluntarios WHERE id = ?");
        $stmt->execute([(int)$_GET['id']]);
        $mensaje_exito = "La postulación del voluntario ha sido eliminada del sistema.";
    } catch (Exception $e) {}
}

// Cargar lista de voluntarios
$voluntarios = [];
if ($db_connected && $pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM voluntarios ORDER BY id DESC");
        $voluntarios = $stmt->fetchAll();
    } catch (Exception $e) {}
}
?>

<?php if ($mensaje_exito): ?>
    <div style="background: #DCFCE7; color: #166534; padding: 1rem 1.25rem; border-radius: 12px; border: 1px solid #BBF7D0; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.6rem; font-weight: 600;">
        <?= haven_icon('check-circle', '', 20) ?>
        <div><?= htmlspecialchars($mensaje_exito) ?></div>
    </div>
<?php endif; ?>

<?php if ($mensaje_error): ?>
    <div style="background: #FEE2E2; color: #991B1B; padding: 1rem 1.25rem; border-radius: 12px; border: 1px solid #FECACA; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.6rem; font-weight: 600;">
        <?= haven_icon('alert-triangle', '', 20) ?>
        <div><?= htmlspecialchars($mensaje_error) ?></div>
    </div>
<?php endif; ?>

<div class="admin-card">
    <div style="margin-bottom: 1.5rem;">
        <h3 style="font-size: 1.35rem; font-weight: 800; color: var(--haven-dark); margin: 0 0 0.25rem 0;">
            Red de Voluntarios y Mentores Postulados
        </h3>
        <p style="font-size: 0.85rem; color: var(--haven-gray-text); margin: 0;">
            Revisa los perfiles profesionales, teléfonos de WhatsApp y disponibilidad para asignar comisiones de campo.
        </p>
    </div>

    <form method="POST" action="" class="admin-table-form">
        <div class="admin-table-toolbar">
            <div class="admin-toolbar-actions">
                <button type="button" class="btn btn-outline-purple btn-sm btn-select-toggle" title="Seleccionar varios o todos">
                    <?= haven_icon('check-square', '', 15) ?>
                    <span class="select-text">Seleccionar todos</span>
                </button>
                <button type="submit" name="eliminar_seleccionados" value="1" class="btn btn-bulk-delete" disabled title="Eliminar registros seleccionados">
                    <?= haven_icon('trash', '', 15) ?>
                    <span>Eliminar</span>
                    <span class="bulk-count-badge" style="display: none;">0</span>
                </button>
            </div>
            <div class="admin-search-box">
                <?= haven_icon('search', '', 15) ?>
                <input type="text" class="admin-search-input" placeholder="Buscar voluntarios (nombre, teléfono, área, etc)..." aria-label="Buscar en esta tabla">
                <button type="button" class="admin-search-clear" title="Limpiar búsqueda">&times;</button>
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table class="haven-table" style="font-size: 0.88rem;">
                <thead>
                    <tr>
                        <th class="col-check">
                            <input type="checkbox" class="haven-check-all" title="Seleccionar todos">
                        </th>
                        <th>Nombre & Contacto</th>
                    <th>Profesión & Ciudad</th>
                    <th>Área de Interés</th>
                    <th>Modalidad & Horas</th>
                    <th>Motivación</th>
                    <th>Estado</th>
                    <th style="text-align: right;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($voluntarios)): ?>
                    <tr class="empty-initial-row">
                        <td colspan="8" style="text-align: center; padding: 2.5rem; color: var(--haven-gray-text);">
                            No hay voluntarios registrados aún.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($voluntarios as $vol): ?>
                        <tr>
                            <td class="col-check">
                                <input type="checkbox" name="selected_ids[]" value="<?= $vol['id'] ?>" class="haven-row-check" aria-label="Seleccionar voluntario">
                            </td>
                            <td>
                                <strong style="color: var(--haven-dark); display: block;">
                                    <?= htmlspecialchars($vol['nombre_completo']) ?>
                                </strong>
                                <span style="font-size: 0.78rem; color: var(--haven-gray-text);">
                                    <?= htmlspecialchars($vol['email']) ?>
                                </span>
                                <div style="font-size: 0.78rem; color: var(--haven-teal); font-weight: 700;">
                                    <?= htmlspecialchars($vol['telefono']) ?>
                                </div>
                            </td>
                            <td>
                                <div><?= htmlspecialchars($vol['profesion']) ?></div>
                                <small style="color: var(--haven-gray-text);"><?= htmlspecialchars($vol['ciudad']) ?></small>
                            </td>
                            <td>
                                <span class="badge badge-purple" style="font-size: 0.75rem;">
                                    <?= htmlspecialchars($vol['area_interes']) ?>
                                </span>
                            </td>
                            <td>
                                <div><?= htmlspecialchars($vol['modalidad']) ?></div>
                                <small style="color: var(--haven-gray-text);"><?= htmlspecialchars($vol['disponibilidad_horas']) ?></small>
                            </td>
                            <td style="max-width: 250px;">
                                <div style="font-size: 0.8rem; color: var(--haven-gray-text); line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" title="<?= htmlspecialchars($vol['motivacion']) ?>">
                                    <?= htmlspecialchars($vol['motivacion']) ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($vol['estado'] === 'Aprobado'): ?>
                                    <span class="admin-badge admin-badge-active">Aprobado</span>
                                <?php elseif ($vol['estado'] === 'Contactado'): ?>
                                    <span class="admin-badge" style="background: #E0E7FF; color: #3730A3;">Contactado</span>
                                <?php elseif ($vol['estado'] === 'Rechazado'): ?>
                                    <span class="admin-badge admin-badge-closed">Rechazado</span>
                                <?php else: ?>
                                    <span class="admin-badge admin-badge-pending">Pendiente</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <div style="display: flex; gap: 4px; justify-content: flex-end; align-items: center;">
                                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $vol['telefono']) ?>" target="_blank" class="btn btn-teal btn-sm" style="padding: 0.35rem 0.65rem;" title="Contactar por WhatsApp">
                                        WhatsApp
                                    </a>
                                    <a href="<?= BASE_URL ?>admin/voluntarios.php?cambiar_estado=Aprobado&id=<?= $vol['id'] ?>" class="btn btn-primary btn-sm" style="padding: 0.35rem 0.65rem;" title="Aprobar">
                                        Aprobar
                                    </a>
                                    <a href="<?= BASE_URL ?>admin/voluntarios.php?eliminar=1&id=<?= $vol['id'] ?>" class="btn btn-sm" style="padding: 0.35rem 0.65rem; background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA;" title="Eliminar Postulación" onclick="return confirm('¿Deseas eliminar permanentemente la postulación de <?= htmlspecialchars($vol['nombre_completo']) ?>?');">
                                        <?= haven_icon('trash', '', 14) ?>
                                        <span>Eliminar</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    </form>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
