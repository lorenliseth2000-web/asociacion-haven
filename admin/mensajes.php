<?php
/**
 * ASOCIACIÓN HAVEN - GESTIÓN DE MENSAJES DE CONTACTO
 */
$admin_page_title = 'Buzón de Mensajes & Solicitudes';
$admin_active_tab = 'mensajes';
require_once __DIR__ . '/header.php';

$mensaje_exito = null;
$mensaje_error = null;

// Eliminar múltiples mensajes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_seleccionados']) && !empty($_POST['selected_ids']) && $db_connected && $pdo) {
    try {
        $ids = array_filter(array_map('intval', (array)$_POST['selected_ids']));
        if (!empty($ids)) {
            $in_clause = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $pdo->prepare("DELETE FROM mensajes_contacto WHERE id IN ($in_clause)");
            $stmt->execute($ids);
            $count = count($ids);
            $mensaje_exito = "Se eliminaron {$count} mensaje(s) del buzón exitosamente.";
        }
    } catch (Exception $e) {
        $mensaje_error = "Error al eliminar mensajes: " . $e->getMessage();
    }
}

// Marcar como leído
if (isset($_GET['marcar_leido']) && isset($_GET['id']) && $db_connected && $pdo) {
    try {
        $stmt = $pdo->prepare("UPDATE mensajes_contacto SET leido = 1 WHERE id = ?");
        $stmt->execute([(int)$_GET['id']]);
        $mensaje_exito = "Mensaje marcado como leído.";
    } catch (Exception $e) {}
}

// Eliminar mensaje individual
if (isset($_GET['eliminar']) && isset($_GET['id']) && $db_connected && $pdo) {
    try {
        $stmt = $pdo->prepare("DELETE FROM mensajes_contacto WHERE id = ?");
        $stmt->execute([(int)$_GET['id']]);
        $mensaje_exito = "El mensaje ha sido eliminado del buzón.";
    } catch (Exception $e) {}
}

$mensajes = [];
if ($db_connected && $pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM mensajes_contacto ORDER BY id DESC");
        $mensajes = $stmt->fetchAll();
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
            Mensajes Recibidos desde la Web
        </h3>
        <p style="font-size: 0.85rem; color: var(--haven-gray-text); margin: 0;">
            Solicitudes de postulación de escuelas rurales, alianzas corporativas y consultas ciudadanas.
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
                <input type="text" class="admin-search-input" placeholder="Buscar mensajes (remitente, asunto, entidad, etc)..." aria-label="Buscar en esta tabla">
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
                        <th>Remitente & Contacto</th>
                        <th>Tipo / Asunto</th>
                        <th>Institución & Municipio</th>
                        <th>Mensaje</th>
                        <th>Fecha</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($mensajes)): ?>
                        <tr class="empty-initial-row">
                            <td colspan="7" style="text-align: center; padding: 2.5rem; color: var(--haven-gray-text);">
                                No hay mensajes en el buzón actualmente.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($mensajes as $msg): ?>
                            <tr style="<?= !$msg['leido'] ? 'background-color: rgba(67, 34, 120, 0.04); font-weight: 600;' : '' ?>">
                                <td class="col-check">
                                    <input type="checkbox" name="selected_ids[]" value="<?= $msg['id'] ?>" class="haven-row-check" aria-label="Seleccionar mensaje">
                                </td>
                                <td>
                                    <strong style="color: var(--haven-dark); display: block;">
                                        <?= htmlspecialchars($msg['nombre']) ?>
                                    </strong>
                                    <span style="font-size: 0.78rem; color: var(--haven-gray-text);">
                                        <?= htmlspecialchars($msg['email']) ?>
                                    </span>
                                    <?php if ($msg['telefono']): ?>
                                        <div style="font-size: 0.78rem; color: var(--haven-teal);">
                                            <?= htmlspecialchars($msg['telefono']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-purple" style="font-size: 0.72rem; margin-bottom: 3px;">
                                        <?= htmlspecialchars($msg['tipo']) ?>
                                    </span>
                                    <div style="color: var(--haven-dark); font-size: 0.85rem;">
                                        <?= htmlspecialchars($msg['asunto']) ?>
                                    </div>
                                </td>
                                <td>
                                    <div><?= htmlspecialchars($msg['institucion_empresa'] ?? 'Particular') ?></div>
                                    <small style="color: var(--haven-gray-text);"><?= htmlspecialchars($msg['municipio_comunidad'] ?? 'N/A') ?></small>
                                </td>
                                <td style="max-width: 280px; font-size: 0.82rem; line-height: 1.45; color: var(--haven-dark-light);">
                                    <?= nl2br(htmlspecialchars($msg['mensaje'])) ?>
                                </td>
                                <td>
                                    <?= format_date_es($msg['created_at']) ?>
                                </td>
                                <td style="text-align: right; white-space: nowrap;">
                                    <div style="display: flex; gap: 4px; justify-content: flex-end; align-items: center;">
                                        <?php if (!$msg['leido']): ?>
                                            <a href="<?= BASE_URL ?>admin/mensajes.php?marcar_leido=1&id=<?= $msg['id'] ?>" class="btn btn-outline-purple btn-sm" style="padding: 0.35rem 0.65rem;">
                                                Marcar leído
                                            </a>
                                        <?php else: ?>
                                            <span style="font-size: 0.75rem; color: var(--haven-gray-text); margin-right: 4px;">Leído</span>
                                        <?php endif; ?>
                                        <a href="<?= BASE_URL ?>admin/mensajes.php?eliminar=1&id=<?= $msg['id'] ?>" class="btn btn-sm" style="padding: 0.35rem 0.65rem; background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA;" title="Eliminar Mensaje" onclick="return confirm('¿Deseas eliminar permanentemente este mensaje de <?= htmlspecialchars($msg['nombre']) ?>?');">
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
