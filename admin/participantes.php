<?php
/**
 * ASOCIACIÓN HAVEN - GESTIÓN DE ESTUDIANTES DEL CAMPAMENTO
 */
$admin_page_title = 'Estudiantes & Piloto 12 Meses';
$admin_active_tab = 'participantes';
require_once __DIR__ . '/header.php';

$mensaje_exito = null;
$mensaje_error = null;

// Eliminar múltiples estudiantes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_seleccionados']) && !empty($_POST['selected_ids']) && $db_connected && $pdo) {
    try {
        $ids = array_filter(array_map('intval', (array)$_POST['selected_ids']));
        if (!empty($ids)) {
            $in_clause = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $pdo->prepare("DELETE FROM participantes WHERE id IN ($in_clause)");
            $stmt->execute($ids);
            $count = count($ids);
            $mensaje_exito = "Se eliminaron {$count} estudiante(s) del campamento exitosamente.";
        }
    } catch (Exception $e) {
        $mensaje_error = "Error al eliminar estudiantes: " . $e->getMessage();
    }
}

// Eliminar estudiante del campamento
if (isset($_GET['eliminar']) && isset($_GET['id']) && $db_connected && $pdo) {
    try {
        $stmt = $pdo->prepare("DELETE FROM participantes WHERE id = ?");
        $stmt->execute([(int)$_GET['id']]);
        $mensaje_exito = "El estudiante ha sido eliminado del campamento.";
    } catch (Exception $e) {}
}

$participantes = [];
if ($db_connected && $pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM participantes ORDER BY id ASC");
        $participantes = $stmt->fetchAll();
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
            Directorio Oficial de Estudiantes del Campamento Haven
        </h3>
        <p style="font-size: 0.85rem; color: var(--haven-gray-text); margin: 0;">
            Seguimiento de asistencia, progreso pedagógico y kits entregados a los 30 beneficiarios de primaria y bachillerato.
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
                <input type="text" class="admin-search-input" placeholder="Buscar estudiantes (nombre, documento, grado, etc)..." aria-label="Buscar en esta tabla">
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
                        <th>#</th>
                        <th>Estudiante</th>
                    <th>Nivel / Grado</th>
                    <th>Institución Educativa & Municipio</th>
                    <th>Progreso</th>
                    <th>Asistencia</th>
                    <th>Kit Entregado</th>
                    <th style="text-align: right;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($participantes)): ?>
                    <tr class="empty-initial-row">
                        <td colspan="9" style="text-align: center; padding: 2.5rem; color: var(--haven-gray-text);">
                            No hay estudiantes registrados.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($participantes as $p): ?>
                        <tr>
                            <td class="col-check">
                                <input type="checkbox" name="selected_ids[]" value="<?= $p['id'] ?>" class="haven-row-check" aria-label="Seleccionar estudiante">
                            </td>
                            <td><?= $p['id'] ?></td>
                            <td>
                                <strong style="color: var(--haven-dark);"><?= htmlspecialchars($p['nombre_completo']) ?></strong>
                                <div style="font-size: 0.75rem; color: var(--haven-gray-text);"><?= htmlspecialchars($p['documento'] ?? 'Sin doc') ?> &bull; <?= $p['edad'] ?> años</div>
                            </td>
                            <td>
                                <span class="badge <?= $p['nivel_educativo'] === 'Primaria' ? 'badge-teal' : 'badge-purple' ?>" style="font-size: 0.75rem;">
                                    <?= htmlspecialchars($p['nivel_educativo']) ?>
                                </span>
                                <div style="font-size: 0.78rem; font-weight: 600; margin-top: 2px;"><?= htmlspecialchars($p['grado']) ?></div>
                            </td>
                            <td>
                                <div><?= htmlspecialchars($p['institucion_educativa']) ?></div>
                                <small style="color: var(--haven-teal); font-weight: 700;"><?= htmlspecialchars($p['municipio']) ?>, Chocó</small>
                            </td>
                            <td>
                                <strong><?= $p['progreso_porcentaje'] ?>%</strong>
                            </td>
                            <td>
                                <strong style="color: #059669;"><?= $p['asistencia_porcentaje'] ?>%</strong>
                            </td>
                            <td>
                                <?php if ($p['kit_entregado']): ?>
                                    <span class="admin-badge admin-badge-active">Entregado</span>
                                <?php else: ?>
                                    <span class="admin-badge admin-badge-pending">Pendiente</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="<?= BASE_URL ?>admin/participantes.php?eliminar=1&id=<?= $p['id'] ?>" class="btn btn-sm" style="padding: 0.35rem 0.65rem; background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA;" title="Eliminar Estudiante" onclick="return confirm('¿Deseas eliminar del registro a <?= htmlspecialchars($p['nombre_completo']) ?>?');">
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
