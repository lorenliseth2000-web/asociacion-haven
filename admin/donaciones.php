<?php
/**
 * ASOCIACIÓN HAVEN - GESTIÓN DE DONACIONES Y KITS
 */
$admin_page_title = 'Aportes & Donaciones de Kits';
$admin_active_tab = 'donaciones';
require_once __DIR__ . '/header.php';

$mensaje_exito = null;
$mensaje_error = null;

// Eliminar múltiples registros de donación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_seleccionados']) && !empty($_POST['selected_ids']) && $db_connected && $pdo) {
    try {
        $ids = array_filter(array_map('intval', (array)$_POST['selected_ids']));
        if (!empty($ids)) {
            $in_clause = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $pdo->prepare("DELETE FROM donaciones WHERE id IN ($in_clause)");
            $stmt->execute($ids);
            $count = count($ids);
            $mensaje_exito = "Se eliminaron {$count} registro(s) de donación del sistema.";
        }
    } catch (Exception $e) {
        $mensaje_error = "Error al eliminar registros: " . $e->getMessage();
    }
}

// Eliminar registro individual de donación
if (isset($_GET['eliminar']) && isset($_GET['id']) && $db_connected && $pdo) {
    try {
        $stmt = $pdo->prepare("DELETE FROM donaciones WHERE id = ?");
        $stmt->execute([(int)$_GET['id']]);
        $mensaje_exito = "El registro de donación ha sido eliminado del sistema.";
    } catch (Exception $e) {}
}

$donaciones = [];
if ($db_connected && $pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM donaciones ORDER BY id DESC");
        $donaciones = $stmt->fetchAll();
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
            Historial de Donaciones y Kits Apadrinados
        </h3>
        <p style="font-size: 0.85rem; color: var(--haven-gray-text); margin: 0;">
            Transacciones registradas con referencia de comprobante, tipo de aporte y estado de verificación.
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
                <input type="text" class="admin-search-input" placeholder="Buscar donaciones (donante, monto, método, ref)..." aria-label="Buscar en esta tabla">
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
                        <th>Donante</th>
                        <th>Tipo de Aporte</th>
                        <th>Monto</th>
                        <th>Método / Referencia</th>
                        <th>Mensaje</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($donaciones)): ?>
                        <tr class="empty-initial-row">
                            <td colspan="9" style="text-align: center; padding: 2.5rem; color: var(--haven-gray-text);">
                                No hay donaciones registradas aún.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($donaciones as $don): ?>
                            <tr>
                                <td class="col-check">
                                    <input type="checkbox" name="selected_ids[]" value="<?= $don['id'] ?>" class="haven-row-check" aria-label="Seleccionar donación">
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($don['donante_nombre']) ?></strong>
                                    <div style="font-size: 0.78rem; color: var(--haven-gray-text);"><?= htmlspecialchars($don['donante_email']) ?></div>
                                </td>
                                <td>
                                    <span class="badge badge-coral" style="font-size: 0.75rem;">
                                        <?= htmlspecialchars($don['tipo_donacion']) ?>
                                    </span>
                                </td>
                                <td>
                                    <strong style="color: var(--haven-purple); font-size: 1rem;">
                                        <?= format_cop($don['monto']) ?>
                                    </strong>
                                </td>
                                <td>
                                    <div><?= htmlspecialchars($don['metodo_pago']) ?></div>
                                    <code style="font-size: 0.75rem; color: var(--haven-teal);"><?= htmlspecialchars($don['comprobante_ref']) ?></code>
                                </td>
                                <td style="max-width: 220px; font-size: 0.8rem; color: var(--haven-gray-text);">
                                    <?= htmlspecialchars($don['mensaje'] ?? 'Sin mensaje adicional') ?>
                                </td>
                                <td>
                                    <?= format_date_es($don['created_at']) ?>
                                </td>
                                <td>
                                    <span class="admin-badge admin-badge-active"><?= htmlspecialchars($don['estado']) ?></span>
                                </td>
                                <td style="text-align: right; white-space: nowrap;">
                                    <a href="<?= BASE_URL ?>admin/donaciones.php?eliminar=1&id=<?= $don['id'] ?>" class="btn btn-sm" style="padding: 0.35rem 0.65rem; background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA;" title="Eliminar Registro de Donación" onclick="return confirm('¿Deseas eliminar permanentemente este registro de donación de <?= htmlspecialchars($don['donante_nombre']) ?>?');">
                                        <?= haven_icon('trash', '', 14) ?>
                                        <span>Eliminar</span>
                                    </a>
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
