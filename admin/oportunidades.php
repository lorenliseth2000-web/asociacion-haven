<?php
/**
 * ASOCIACIÓN HAVEN - GESTIÓN DE CONVOCATORIAS & OPORTUNIDADES
 * Permite a la dueña/directora crear, editar, archivar, cambiar fechas límites y requisitos.
 */
$admin_page_title = 'Gestión de Convocatorias & Becas';
$admin_active_tab = 'oportunidades';
require_once __DIR__ . '/header.php';

$mensaje_exito = null;
$mensaje_error = null;
$action = $_GET['action'] ?? 'list';
$edit_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// PROCESAR GUARDADO (CREAR O EDITAR)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_oportunidad'])) {
    $titulo = trim($_POST['titulo'] ?? '');
    $tipo = trim($_POST['tipo'] ?? 'Beca');
    $entidad_aliada = trim($_POST['entidad_aliada'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $requisitos = trim($_POST['requisitos'] ?? '');
    $enlace_postulacion = trim($_POST['enlace_postulacion'] ?? '');
    $fecha_limite = !empty($_POST['fecha_limite']) ? $_POST['fecha_limite'] : null;
    $cupos = !empty($_POST['cupos']) ? (int)$_POST['cupos'] : 10;
    $destacada = isset($_POST['destacada']) ? 1 : 0;
    $estado = trim($_POST['estado'] ?? 'Activa');
    $post_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if (empty($titulo) || empty($entidad_aliada) || empty($descripcion)) {
        $mensaje_error = 'El título, la entidad aliada y la descripción son obligatorios.';
    } else {
        if ($db_connected && $pdo) {
            try {
                if ($post_id > 0) {
                    // Actualizar existente
                    $stmt = $pdo->prepare("UPDATE oportunidades SET titulo = ?, tipo = ?, entidad_aliada = ?, descripcion = ?, requisitos = ?, enlace_postulacion = ?, fecha_limite = ?, cupos = ?, destacada = ?, estado = ? WHERE id = ?");
                    $stmt->execute([$titulo, $tipo, $entidad_aliada, $descripcion, $requisitos, $enlace_postulacion, $fecha_limite, $cupos, $destacada, $estado, $post_id]);
                    $mensaje_exito = "¡La convocatoria '{$titulo}' ha sido actualizada con éxito!";
                } else {
                    // Crear nueva
                    $stmt = $pdo->prepare("INSERT INTO oportunidades (titulo, tipo, entidad_aliada, descripcion, requisitos, enlace_postulacion, fecha_limite, cupos, destacada, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$titulo, $tipo, $entidad_aliada, $descripcion, $requisitos, $enlace_postulacion, $fecha_limite, $cupos, $destacada, $estado]);
                    $mensaje_exito = "¡Nueva convocatoria publicada con éxito en la plataforma!";
                }
                $action = 'list';
            } catch (Exception $e) {
                $mensaje_error = "Error al guardar: " . $e->getMessage();
            }
        }
    }
}

// PROCESAR CAMBIO RÁPIDO DE ESTADO (CERRAR / ACTIVAR)
if (isset($_GET['cambiar_estado']) && isset($_GET['id'])) {
    $nuevo_estado = $_GET['cambiar_estado'] === 'Cerrada' ? 'Cerrada' : 'Activa';
    $target_id = (int)$_GET['id'];
    if ($db_connected && $pdo) {
        try {
            $stmt = $pdo->prepare("UPDATE oportunidades SET estado = ? WHERE id = ?");
            $stmt->execute([$nuevo_estado, $target_id]);
            $mensaje_exito = "Estado de la convocatoria actualizado a '{$nuevo_estado}'.";
        } catch (Exception $e) {}
    }
}

// PROCESAR ELIMINACIÓN MASIVA
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_seleccionados']) && !empty($_POST['selected_ids']) && $db_connected && $pdo) {
    try {
        $ids = array_filter(array_map('intval', (array)$_POST['selected_ids']));
        if (!empty($ids)) {
            $in_clause = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $pdo->prepare("DELETE FROM oportunidades WHERE id IN ($in_clause)");
            $stmt->execute($ids);
            $count = count($ids);
            $mensaje_exito = "Se eliminaron {$count} convocatoria(s) exitosamente.";
        }
    } catch (Exception $e) {
        $mensaje_error = "Error al eliminar convocatorias: " . $e->getMessage();
    }
}

// PROCESAR ELIMINACIÓN INDIVIDUAL
if (isset($_GET['eliminar']) && isset($_GET['id'])) {
    $target_id = (int)$_GET['id'];
    if ($db_connected && $pdo) {
        try {
            $stmt = $pdo->prepare("DELETE FROM oportunidades WHERE id = ?");
            $stmt->execute([$target_id]);
            $mensaje_exito = "Convocatoria eliminada del sistema.";
        } catch (Exception $e) {}
    }
}

// Si es modo edición, cargar datos
$oportunidad_editar = null;
if ($action === 'edit' && $edit_id > 0 && $db_connected && $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM oportunidades WHERE id = ?");
    $stmt->execute([$edit_id]);
    $oportunidad_editar = $stmt->fetch();
}

// Listar todas las oportunidades
$lista_oportunidades = [];
if ($db_connected && $pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM oportunidades ORDER BY id DESC");
        $lista_oportunidades = $stmt->fetchAll();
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

<?php if ($action === 'create' || $action === 'edit'): ?>
    <!-- FORMULARIO DE CREACIÓN / EDICIÓN -->
    <div class="admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.8rem; padding-bottom: 1rem; border-bottom: 1px solid var(--haven-border);">
            <div>
                <h3 style="font-size: 1.35rem; font-weight: 800; color: var(--haven-dark); margin: 0 0 0.25rem 0;">
                    <?= $action === 'edit' ? 'Editar Convocatoria / Beca' : 'Publicar Nueva Convocatoria' ?>
                </h3>
                <p style="font-size: 0.85rem; color: var(--haven-gray-text); margin: 0;">
                    Configura las fechas límites, requisitos y enlaces para que los jóvenes puedan postularse.
                </p>
            </div>
            <a href="<?= BASE_URL ?>admin/oportunidades.php" class="btn btn-outline-purple btn-sm">
                &larr; Volver a la lista
            </a>
        </div>

        <form method="POST" action="">
            <input type="hidden" name="id" value="<?= htmlspecialchars($oportunidad_editar['id'] ?? '0') ?>">
            <input type="hidden" name="guardar_oportunidad" value="1">

            <div class="form-row">
                <div class="form-group" style="flex: 2;">
                    <label class="form-label">Título de la Convocatoria o Beca *</label>
                    <input type="text" name="titulo" required class="form-control" placeholder="Ej. Becas de Excelencia Territorial Chocó 2026" value="<?= htmlspecialchars($oportunidad_editar['titulo'] ?? '') ?>">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label">Tipo de Oportunidad *</label>
                    <select name="tipo" class="form-control">
                        <?php 
                        $tipos = ['Voluntariado & Mentoría', 'Beca', 'Convenio SENA', 'Educación Superior', 'Formación Técnica', 'Empleo Joven', 'Liderazgo Comunitario', 'Convocatoria'];
                        $tipo_actual = $oportunidad_editar['tipo'] ?? 'Voluntariado & Mentoría';
                        foreach ($tipos as $t): ?>
                            <option value="<?= $t ?>" <?= $tipo_actual === $t ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Entidad o Institución Aliada *</label>
                    <input type="text" name="entidad_aliada" required class="form-control" placeholder="Ej. Ministerio de Educación & Alianza Haven" value="<?= htmlspecialchars($oportunidad_editar['entidad_aliada'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Fecha Límite de Postulación (Cierre) *</label>
                    <input type="date" name="fecha_limite" required class="form-control" value="<?= htmlspecialchars($oportunidad_editar['fecha_limite'] ?? date('Y-m-d', strtotime('+30 days'))) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Número de Cupos Disponibles</label>
                    <input type="number" name="cupos" min="1" class="form-control" value="<?= htmlspecialchars($oportunidad_editar['cupos'] ?? '10') ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Descripción de la Convocatoria *</label>
                <textarea name="descripcion" required class="form-control" rows="3" placeholder="Detalla qué incluye la beca o convenio, coberturas y beneficio directo..."><?= htmlspecialchars($oportunidad_editar['descripcion'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Requisitos para Postularse *</label>
                <textarea name="requisitos" required class="form-control" rows="3" placeholder="Requisitos académicos, grado escolar, promedio mínimo o documentación requerida..."><?= htmlspecialchars($oportunidad_editar['requisitos'] ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 2;">
                    <label class="form-label">Enlace Oficial de Postulación / Formulario Externo</label>
                    <input type="url" name="enlace_postulacion" class="form-control" placeholder="https://..." value="<?= htmlspecialchars($oportunidad_editar['enlace_postulacion'] ?? '') ?>">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label">Estado de la Convocatoria</label>
                    <select name="estado" class="form-control">
                        <option value="Activa" <?= ($oportunidad_editar['estado'] ?? '') === 'Activa' ? 'selected' : '' ?>>Activa (Visible al público)</option>
                        <option value="En Proceso" <?= ($oportunidad_editar['estado'] ?? '') === 'En Proceso' ? 'selected' : '' ?>>En Proceso de Selección</option>
                        <option value="Cerrada" <?= ($oportunidad_editar['estado'] ?? '') === 'Cerrada' ? 'selected' : '' ?>>Cerrada (Convocatoria vencida)</option>
                    </select>
                </div>
            </div>

            <div style="background: var(--haven-bg-alt); padding: 1rem 1.25rem; border-radius: 12px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <input type="checkbox" name="destacada" id="destacada" value="1" <?= !empty($oportunidad_editar['destacada']) ? 'checked' : '' ?> style="width: 18px; height: 18px;">
                <label for="destacada" style="font-size: 0.92rem; font-weight: 700; color: var(--haven-dark); cursor: pointer; margin: 0;">
                    Destacar en la página de inicio (Carrusel y portal principal)
                </label>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary btn-lg" style="flex: 1; justify-content: center;">
                    <?= haven_icon('check-circle', '', 18) ?>
                    <span><?= $action === 'edit' ? 'Guardar Cambios de la Convocatoria' : 'Publicar Convocatoria Ahora' ?></span>
                </button>
                <a href="<?= BASE_URL ?>admin/oportunidades.php" class="btn btn-outline-purple btn-lg">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

<?php else: ?>

    <!-- LISTADO DE CONVOCATORIAS -->
    <div class="admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3 style="font-size: 1.35rem; font-weight: 800; color: var(--haven-dark); margin: 0 0 0.25rem 0;">
                    Convocatorias y Becas Registradas
                </h3>
                <p style="font-size: 0.85rem; color: var(--haven-gray-text); margin: 0;">
                    Modifica plazos, cupos o crea nuevas publicaciones visibles para los jóvenes del Chocó.
                </p>
            </div>
            <a href="<?= BASE_URL ?>admin/oportunidades.php?action=create" class="btn btn-primary btn-sm">
                <?= haven_icon('plus', '', 16) ?>
                <span>Publicar Nueva Convocatoria</span>
            </a>
        </div>

        <form method="POST" action="" class="admin-table-form">
            <div class="admin-table-toolbar">
                <div class="admin-toolbar-actions">
                    <button type="button" class="btn btn-outline-purple btn-sm btn-select-toggle" title="Seleccionar varios o todos">
                        <?= haven_icon('check-square', '', 15) ?>
                        <span class="select-text">Seleccionar todos</span>
                    </button>
                    <button type="submit" name="eliminar_seleccionados" value="1" class="btn btn-bulk-delete" disabled title="Eliminar convocatorias seleccionadas">
                        <?= haven_icon('trash', '', 15) ?>
                        <span>Eliminar</span>
                        <span class="bulk-count-badge" style="display: none;">0</span>
                    </button>
                </div>
                <div class="admin-search-box">
                    <?= haven_icon('search', '', 15) ?>
                    <input type="text" class="admin-search-input" placeholder="Buscar convocatorias (título, tipo, entidad)..." aria-label="Buscar en esta tabla">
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
                            <th>Título & Tipo</th>
                            <th>Entidad Aliada</th>
                            <th>Fecha Límite</th>
                            <th>Cupos</th>
                            <th>Estado</th>
                            <th style="text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($lista_oportunidades)): ?>
                            <tr class="empty-initial-row">
                                <td colspan="7" style="text-align: center; padding: 2.5rem; color: var(--haven-gray-text);">
                                    No hay convocatorias registradas actualmente. Haz clic en "Publicar Nueva Convocatoria" para crear la primera.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($lista_oportunidades as $op): 
                                $es_vencida = $op['fecha_limite'] && strtotime($op['fecha_limite']) < time();
                                $dias_restantes = $op['fecha_limite'] ? ceil((strtotime($op['fecha_limite']) - time()) / 86400) : null;
                            ?>
                                <tr>
                                    <td class="col-check">
                                        <input type="checkbox" name="selected_ids[]" value="<?= $op['id'] ?>" class="haven-row-check" aria-label="Seleccionar convocatoria">
                                    </td>
                                    <td>
                                        <div style="font-weight: 800; color: var(--haven-dark); margin-bottom: 0.2rem;">
                                            <?= htmlspecialchars($op['titulo']) ?>
                                        </div>
                                        <span class="badge badge-purple" style="font-size: 0.72rem;">
                                            <?= htmlspecialchars($op['tipo']) ?>
                                        </span>
                                        <?php if ($op['destacada']): ?>
                                            <span class="badge badge-yellow" style="font-size: 0.72rem; margin-left: 4px;">
                                                Destacada
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($op['entidad_aliada']) ?>
                                    </td>
                                    <td>
                                        <strong style="color: <?= $es_vencida ? '#DC2626' : 'var(--haven-dark)' ?>;">
                                            <?= format_date_es($op['fecha_limite']) ?>
                                        </strong>
                                        <?php if (!$es_vencida && $dias_restantes !== null): ?>
                                            <div style="font-size: 0.75rem; color: #059669; font-weight: 600;">
                                                (Quedan <?= $dias_restantes ?> días)
                                            </div>
                                        <?php elseif ($es_vencida): ?>
                                            <div style="font-size: 0.75rem; color: #DC2626; font-weight: 600;">
                                                (Plazo vencido)
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($op['cupos']) ?> cupos
                                    </td>
                                    <td>
                                        <?php if ($op['estado'] === 'Activa'): ?>
                                            <span class="admin-badge admin-badge-active">Activa</span>
                                        <?php elseif ($op['estado'] === 'En Proceso'): ?>
                                            <span class="admin-badge admin-badge-pending">En Proceso</span>
                                        <?php else: ?>
                                            <span class="admin-badge admin-badge-closed">Cerrada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: right; white-space: nowrap;">
                                        <div style="display: flex; gap: 4px; justify-content: flex-end; align-items: center;">
                                            <a href="<?= BASE_URL ?>admin/oportunidades.php?action=edit&id=<?= $op['id'] ?>" class="btn btn-outline-purple btn-sm" style="padding: 0.35rem 0.65rem;" title="Editar">
                                                <?= haven_icon('edit', '', 14) ?>
                                                <span>Editar</span>
                                            </a>
                                            <?php if ($op['estado'] === 'Activa'): ?>
                                                <a href="<?= BASE_URL ?>admin/oportunidades.php?cambiar_estado=Cerrada&id=<?= $op['id'] ?>" class="btn btn-outline-coral btn-sm" style="padding: 0.35rem 0.65rem;" title="Cerrar Convocatoria" onclick="return confirm('¿Deseas cerrar esta convocatoria?');">
                                                    Cerrar
                                                </a>
                                            <?php else: ?>
                                                <a href="<?= BASE_URL ?>admin/oportunidades.php?cambiar_estado=Activa&id=<?= $op['id'] ?>" class="btn btn-teal btn-sm" style="padding: 0.35rem 0.65rem;" title="Reabrir">
                                                    Activar
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?= BASE_URL ?>admin/oportunidades.php?eliminar=1&id=<?= $op['id'] ?>" class="btn btn-sm" style="padding: 0.35rem 0.65rem; background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA;" title="Eliminar Convocatoria" onclick="return confirm('¿Estás seguro de que deseas eliminar permanentemente esta convocatoria? Esta acción no se puede deshacer.');">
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

<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
