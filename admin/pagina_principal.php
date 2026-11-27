<?php
/**
 * ASOCIACIÓN HAVEN - GESTIÓN TOTAL DE LA PÁGINA PRINCIPAL
 * Permite a la administradora/directora editar absolutamente todos los textos,
 * métricas, enlaces y precios que se muestran en index.php
 */
$admin_page_title = 'Editar Página Principal (Inicio)';
$admin_active_tab = 'pagina_principal';
require_once __DIR__ . '/header.php';

$mensaje_exito = null;
$mensaje_error = null;

// PROCESAR GUARDADO DE TODA LA CONFIGURACIÓN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_pagina_principal'])) {
    if ($db_connected && $pdo) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO configuracion_sitio (clave, valor, descripcion) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor)");

            // Recorrer los campos enviados en el formulario
            $campos = [
                // Hero Slide 1
                'hero_s1_pill' => 'Hero Slide 1 - Etiqueta superior',
                'hero_s1_title' => 'Hero Slide 1 - Título principal',
                'hero_s1_desc' => 'Hero Slide 1 - Descripción',
                'hero_s1_btn1_text' => 'Hero Slide 1 - Botón 1 Texto',
                'hero_s1_btn1_url' => 'Hero Slide 1 - Botón 1 Enlace',
                'hero_s1_btn2_text' => 'Hero Slide 1 - Botón 2 Texto',
                'hero_s1_btn2_url' => 'Hero Slide 1 - Botón 2 Enlace',

                // Hero Slide 2
                'hero_s2_pill' => 'Hero Slide 2 - Etiqueta superior',
                'hero_s2_title' => 'Hero Slide 2 - Título principal',
                'hero_s2_desc' => 'Hero Slide 2 - Descripción',
                'hero_s2_btn1_text' => 'Hero Slide 2 - Botón 1 Texto',
                'hero_s2_btn1_url' => 'Hero Slide 2 - Botón 1 Enlace',
                'hero_s2_btn2_text' => 'Hero Slide 2 - Botón 2 Texto',
                'hero_s2_btn2_url' => 'Hero Slide 2 - Botón 2 Enlace',

                // Hero Slide 3
                'hero_s3_pill' => 'Hero Slide 3 - Etiqueta superior',
                'hero_s3_title' => 'Hero Slide 3 - Título principal',
                'hero_s3_desc' => 'Hero Slide 3 - Descripción',
                'hero_s3_btn1_text' => 'Hero Slide 3 - Botón 1 Texto',
                'hero_s3_btn1_url' => 'Hero Slide 3 - Botón 1 Enlace',
                'hero_s3_btn2_text' => 'Hero Slide 3 - Botón 2 Texto',
                'hero_s3_btn2_url' => 'Hero Slide 3 - Botón 2 Enlace',

                // Métricas
                'stat_beneficiarios_num' => 'Barra de Métricas - Beneficiarios Número',
                'stat_beneficiarios_label' => 'Barra de Métricas - Beneficiarios Título',
                'stat_beneficiarios_sub' => 'Barra de Métricas - Beneficiarios Subtexto',

                'stat_kits_num' => 'Barra de Métricas - Kits Número',
                'stat_kits_label' => 'Barra de Métricas - Kits Título',
                'stat_kits_sub' => 'Barra de Métricas - Kits Subtexto',

                'stat_alianzas_num' => 'Barra de Métricas - Alianzas Número',
                'stat_alianzas_label' => 'Barra de Métricas - Alianzas Título',
                'stat_alianzas_sub' => 'Barra de Métricas - Alianzas Subtexto',

                'stat_voluntarios_num' => 'Barra de Métricas - Voluntarios Número',
                'stat_voluntarios_label' => 'Barra de Métricas - Voluntarios Título',
                'stat_voluntarios_sub' => 'Barra de Métricas - Voluntarios Subtexto',

                // Voluntariado Banner
                'voluntarios_banner_tag' => 'Banner Voluntarios - Tag',
                'voluntarios_banner_title' => 'Banner Voluntarios - Título',
                'voluntarios_banner_desc' => 'Banner Voluntarios - Descripción',

                // Kits y Precios
                'kit_termo_titulo' => 'Kit Termo - Nombre',
                'kit_termo_precio' => 'Kit Termo - Precio COP',
                'kit_termo_desc' => 'Kit Termo - Descripción',

                'kit_libreta_titulo' => 'Kit Libreta - Nombre',
                'kit_libreta_precio' => 'Kit Libreta - Precio COP',
                'kit_libreta_desc' => 'Kit Libreta - Descripción',

                'kit_morral_titulo' => 'Kit Morral - Nombre',
                'kit_morral_precio' => 'Kit Morral - Precio COP',
                'kit_morral_desc' => 'Kit Morral - Descripción',

                'kit_completo_titulo' => 'Kit Completo - Nombre',
                'kit_completo_precio' => 'Kit Completo - Precio COP',
                'kit_completo_desc' => 'Kit Completo - Descripción',

                // Portafolio de Programas
                'prog1_badge' => 'Programa 1 - Badge',
                'prog1_status' => 'Programa 1 - Estado',
                'prog1_titulo' => 'Programa 1 - Título',
                'prog1_desc' => 'Programa 1 - Descripción',
                'prog1_url' => 'Programa 1 - Enlace',

                'prog2_badge' => 'Programa 2 - Badge',
                'prog2_status' => 'Programa 2 - Estado',
                'prog2_titulo' => 'Programa 2 - Título',
                'prog2_desc' => 'Programa 2 - Descripción',
                'prog2_url' => 'Programa 2 - Enlace',

                'prog3_badge' => 'Programa 3 - Badge',
                'prog3_status' => 'Programa 3 - Estado',
                'prog3_titulo' => 'Programa 3 - Título',
                'prog3_desc' => 'Programa 3 - Descripción',
                'prog3_url' => 'Programa 3 - Enlace',

                'prog4_badge' => 'Programa 4 - Badge',
                'prog4_status' => 'Programa 4 - Estado',
                'prog4_titulo' => 'Programa 4 - Título',
                'prog4_desc' => 'Programa 4 - Descripción',
                'prog4_url' => 'Programa 4 - Enlace',

                // Generales
                'departamento_sede' => 'Territorio base del proyecto',
                'lema_principal' => 'Lema institucional'
            ];

            foreach ($campos as $clave => $desc) {
                if (isset($_POST[$clave])) {
                    $valor = trim($_POST[$clave]);
                    $stmt->execute([$clave, $valor, $desc]);
                }
            }

            $pdo->commit();
            $mensaje_exito = '¡Los cambios en la Página Principal se han guardado con éxito! Ya están visibles en vivo en el sitio web.';
        } catch (Exception $e) {
            $pdo->rollBack();
            $mensaje_error = 'Error al guardar los cambios: ' . $e->getMessage();
        }
    } else {
        $mensaje_error = 'No hay conexión activa a la base de datos MySQL.';
    }
}

// Cargar valores actuales de la base de datos
$cfg = get_site_config_all();
?>

<!-- Alertas de Estado -->
<?php if ($mensaje_exito): ?>
    <div style="background: #DCFCE7; border-left: 5px solid #16A34A; color: #166534; padding: 1.2rem 1.5rem; border-radius: 12px; margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 0.85rem;">
            <?= haven_icon('check-circle', '', 22) ?>
            <span style="font-weight: 700; font-size: 0.95rem;"><?= htmlspecialchars($mensaje_exito) ?></span>
        </div>
        <a href="<?= BASE_URL ?>index.php" target="_blank" class="btn btn-teal btn-sm" style="font-size: 0.82rem;">
            <?= haven_icon('external-link', '', 14) ?>
            <span>Ver Cambios en Vivo</span>
        </a>
    </div>
<?php endif; ?>

<?php if ($mensaje_error): ?>
    <div style="background: #FEE2E2; border-left: 5px solid #DC2626; color: #991B1B; padding: 1.2rem 1.5rem; border-radius: 12px; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.85rem;">
        <?= haven_icon('alert-circle', '', 22) ?>
        <span style="font-weight: 700;"><?= htmlspecialchars($mensaje_error) ?></span>
    </div>
<?php endif; ?>

<!-- Encabezado con Botón Flotante/Rápido -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="font-size: 1.6rem; font-weight: 800; color: var(--haven-dark); margin: 0 0 0.25rem 0;">
            Editor Integral de la Página de Inicio (index.php)
        </h2>
        <p style="font-size: 0.9rem; color: var(--haven-gray-text); margin: 0;">
            Modifica diapositivas, textos, botones, estadísticas de impacto y valores de kits. Al hacer clic en <strong>Guardar Cambios</strong>, la página principal se actualizará al instante.
        </p>
    </div>
    <div style="display: flex; gap: 0.75rem;">
        <a href="<?= BASE_URL ?>index.php" target="_blank" class="btn btn-outline-purple btn-sm">
            <?= haven_icon('globe', '', 16) ?>
            <span>Previsualizar Inicio</span>
        </a>
        <button type="submit" form="formPaginaPrincipal" class="btn btn-primary btn-sm">
            <?= haven_icon('check', '', 16) ?>
            <span>Guardar Todo Ahora</span>
        </button>
    </div>
</div>

<form method="POST" action="" id="formPaginaPrincipal">
    <input type="hidden" name="guardar_pagina_principal" value="1">

    <!-- SECCIÓN 1: CARRUSEL HERO PRINCIPAL (SLIDES 1, 2 Y 3) -->
    <div class="admin-card" style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; border-bottom: 1.5px solid var(--haven-border); padding-bottom: 1rem;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-purple-subtle); color: var(--haven-purple); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('layout', '', 20) ?>
            </div>
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--haven-dark); margin: 0;">
                    1. Carrusel Hero Principal (3 Diapositivas)
                </h3>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);">Personaliza títulos, subtítulos, llamadas a la acción y enlaces de cada diapositiva.</span>
            </div>
        </div>

        <!-- Diapositiva 1 -->
        <div style="background: var(--haven-bg-alt); padding: 1.5rem; border-radius: 16px; border: 1px solid var(--haven-border); margin-bottom: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <strong style="color: var(--haven-purple); font-size: 1.05rem; display: flex; align-items: center; gap: 0.5rem;">
                    <?= haven_icon('award', '', 16) ?> Diapositiva 1: Visión Matriz Haven
                </strong>
                <span class="badge badge-purple" style="font-size: 0.75rem;">Slide Activo Inicial</span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Etiqueta Superior (Píldora):</label>
                    <input type="text" name="hero_s1_pill" value="<?= htmlspecialchars($cfg['hero_s1_pill'] ?? 'Organización Social & Territorio') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; border: 1.5px solid var(--haven-border);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Título Principal (Admite HTML sutil como &lt;span class="gradient-text"&gt;):</label>
                    <input type="text" name="hero_s1_title" value="<?= htmlspecialchars($cfg['hero_s1_title'] ?? 'Abrimos caminos donde los sueños <span class="gradient-text">buscan una oportunidad</span>.') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; border: 1.5px solid var(--haven-border);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Descripción Detallada:</label>
                    <textarea name="hero_s1_desc" rows="3" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; border: 1.5px solid var(--haven-border); font-family: inherit;"><?= htmlspecialchars($cfg['hero_s1_desc'] ?? '') ?></textarea>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Botón 1 (Texto):</label>
                        <input type="text" name="hero_s1_btn1_text" value="<?= htmlspecialchars($cfg['hero_s1_btn1_text'] ?? 'Conocer Nuestros Programas') ?>" class="form-input" style="width: 100%; padding: 0.55rem 0.85rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Botón 1 (Destino URL):</label>
                        <input type="text" name="hero_s1_btn1_url" value="<?= htmlspecialchars($cfg['hero_s1_btn1_url'] ?? 'programas.php') ?>" class="form-input" style="width: 100%; padding: 0.55rem 0.85rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Botón 2 (Texto):</label>
                        <input type="text" name="hero_s1_btn2_text" value="<?= htmlspecialchars($cfg['hero_s1_btn2_text'] ?? 'Convocatoria de Voluntarios') ?>" class="form-input" style="width: 100%; padding: 0.55rem 0.85rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Botón 2 (Destino URL):</label>
                        <input type="text" name="hero_s1_btn2_url" value="<?= htmlspecialchars($cfg['hero_s1_btn2_url'] ?? 'voluntariado.php') ?>" class="form-input" style="width: 100%; padding: 0.55rem 0.85rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                    </div>
                </div>
            </div>
        </div>

        <!-- Diapositiva 2 -->
        <div style="background: var(--haven-bg-alt); padding: 1.5rem; border-radius: 16px; border: 1px solid var(--haven-border); margin-bottom: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <strong style="color: var(--haven-teal); font-size: 1.05rem; display: flex; align-items: center; gap: 0.5rem;">
                    <?= haven_icon('compass', '', 16) ?> Diapositiva 2: Campamento Haven (Piloto 12 Meses)
                </strong>
                <span class="badge badge-teal" style="font-size: 0.75rem;">Educación Móvil</span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Etiqueta Superior:</label>
                    <input type="text" name="hero_s2_pill" value="<?= htmlspecialchars($cfg['hero_s2_pill'] ?? 'Programa Piloto Insignia • 12 Meses') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; border: 1.5px solid var(--haven-border);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Título:</label>
                    <input type="text" name="hero_s2_title" value="<?= htmlspecialchars($cfg['hero_s2_title'] ?? 'Campamento Haven: <span class="gradient-text">Educación Móvil en Comunidad</span>.') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; border: 1.5px solid var(--haven-border);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Descripción:</label>
                    <textarea name="hero_s2_desc" rows="3" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; border: 1.5px solid var(--haven-border); font-family: inherit;"><?= htmlspecialchars($cfg['hero_s2_desc'] ?? '') ?></textarea>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Botón 1 (Texto):</label>
                        <input type="text" name="hero_s2_btn1_text" value="<?= htmlspecialchars($cfg['hero_s2_btn1_text'] ?? 'Descubrir el Campamento') ?>" class="form-input" style="width: 100%; padding: 0.55rem 0.85rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Botón 1 (Destino URL):</label>
                        <input type="text" name="hero_s2_btn1_url" value="<?= htmlspecialchars($cfg['hero_s2_btn1_url'] ?? 'campamento.php') ?>" class="form-input" style="width: 100%; padding: 0.55rem 0.85rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Botón 2 (Texto):</label>
                        <input type="text" name="hero_s2_btn2_text" value="<?= htmlspecialchars($cfg['hero_s2_btn2_text'] ?? 'Apadrinar Kit Haven') ?>" class="form-input" style="width: 100%; padding: 0.55rem 0.85rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Botón 2 (Destino URL):</label>
                        <input type="text" name="hero_s2_btn2_url" value="<?= htmlspecialchars($cfg['hero_s2_btn2_url'] ?? 'donaciones.php') ?>" class="form-input" style="width: 100%; padding: 0.55rem 0.85rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                    </div>
                </div>
            </div>
        </div>

        <!-- Diapositiva 3 -->
        <div style="background: var(--haven-bg-alt); padding: 1.5rem; border-radius: 16px; border: 1px solid var(--haven-border);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <strong style="color: #B7791F; font-size: 1.05rem; display: flex; align-items: center; gap: 0.5rem;">
                    <?= haven_icon('users', '', 16) ?> Diapositiva 3: Convocatoria de Voluntarios & Mentores
                </strong>
                <span class="badge badge-yellow" style="font-size: 0.75rem;">Red de Mentores</span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Etiqueta Superior:</label>
                    <input type="text" name="hero_s3_pill" value="<?= htmlspecialchars($cfg['hero_s3_pill'] ?? 'Convocatoria de Voluntarios & Mentores') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; border: 1.5px solid var(--haven-border);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Título:</label>
                    <input type="text" name="hero_s3_title" value="<?= htmlspecialchars($cfg['hero_s3_title'] ?? 'Dona tu talento y recibe <span class="gradient-text">respaldo y garantías</span>.') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; border: 1.5px solid var(--haven-border);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Descripción:</label>
                    <textarea name="hero_s3_desc" rows="3" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; border: 1.5px solid var(--haven-border); font-family: inherit;"><?= htmlspecialchars($cfg['hero_s3_desc'] ?? '') ?></textarea>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Botón 1 (Texto):</label>
                        <input type="text" name="hero_s3_btn1_text" value="<?= htmlspecialchars($cfg['hero_s3_btn1_text'] ?? 'Ver Convocatorias & Beneficios') ?>" class="form-input" style="width: 100%; padding: 0.55rem 0.85rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Botón 1 (Destino URL):</label>
                        <input type="text" name="hero_s3_btn1_url" value="<?= htmlspecialchars($cfg['hero_s3_btn1_url'] ?? 'voluntariado.php') ?>" class="form-input" style="width: 100%; padding: 0.55rem 0.85rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Botón 2 (Texto):</label>
                        <input type="text" name="hero_s3_btn2_text" value="<?= htmlspecialchars($cfg['hero_s3_btn2_text'] ?? 'Formulario de Postulación') ?>" class="form-input" style="width: 100%; padding: 0.55rem 0.85rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Botón 2 (Destino URL):</label>
                        <input type="text" name="hero_s3_btn2_url" value="<?= htmlspecialchars($cfg['hero_s3_btn2_url'] ?? 'voluntariado.php#formulario') ?>" class="form-input" style="width: 100%; padding: 0.55rem 0.85rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 2: BARRA DE IMPACTO & CONTADORES (STATS-BAR) -->
    <div class="admin-card" style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; border-bottom: 1.5px solid var(--haven-border); padding-bottom: 1rem;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-teal-subtle); color: var(--haven-teal); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('bar-chart-2', '', 20) ?>
            </div>
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--haven-dark); margin: 0;">
                    2. Barra de Métricas de Impacto
                </h3>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);">Los números se animan automáticamente con efecto contador en pantalla.</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem;">
            <!-- Métrica 1 -->
            <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 14px; border: 1px solid var(--haven-border);">
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-purple); margin-bottom: 0.4rem;">Caja 1: Beneficiarios</label>
                <input type="text" name="stat_beneficiarios_num" value="<?= htmlspecialchars($cfg['stat_beneficiarios_num'] ?? '150+') ?>" placeholder="Ej: 150+" class="form-input" style="width: 100%; margin-bottom: 0.5rem; font-weight: 800; font-size: 1.1rem; padding: 0.45rem 0.75rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                <input type="text" name="stat_beneficiarios_label" value="<?= htmlspecialchars($cfg['stat_beneficiarios_label'] ?? 'Beneficiarios Alcanzados') ?>" placeholder="Título" class="form-input" style="width: 100%; margin-bottom: 0.5rem; font-size: 0.85rem; padding: 0.45rem 0.75rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                <input type="text" name="stat_beneficiarios_sub" value="<?= htmlspecialchars($cfg['stat_beneficiarios_sub'] ?? 'Niñez y jóvenes en zonas rurales') ?>" placeholder="Subtexto" class="form-input" style="width: 100%; font-size: 0.8rem; padding: 0.45rem 0.75rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
            </div>

            <!-- Métrica 2 -->
            <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 14px; border: 1px solid var(--haven-border);">
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-teal); margin-bottom: 0.4rem;">Caja 2: Kits Escolares</label>
                <input type="text" name="stat_kits_num" value="<?= htmlspecialchars($cfg['stat_kits_num'] ?? '30 Kits') ?>" placeholder="Ej: 30 Kits" class="form-input" style="width: 100%; margin-bottom: 0.5rem; font-weight: 800; font-size: 1.1rem; padding: 0.45rem 0.75rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                <input type="text" name="stat_kits_label" value="<?= htmlspecialchars($cfg['stat_kits_label'] ?? 'Kits Escolares Entregados') ?>" placeholder="Título" class="form-input" style="width: 100%; margin-bottom: 0.5rem; font-size: 0.85rem; padding: 0.45rem 0.75rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                <input type="text" name="stat_kits_sub" value="<?= htmlspecialchars($cfg['stat_kits_sub'] ?? 'Dotación completa con termo y libreta') ?>" placeholder="Subtexto" class="form-input" style="width: 100%; font-size: 0.8rem; padding: 0.45rem 0.75rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
            </div>

            <!-- Métrica 3 -->
            <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 14px; border: 1px solid var(--haven-border);">
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #B7791F; margin-bottom: 0.4rem;">Caja 3: Alianzas & Becas</label>
                <input type="text" name="stat_alianzas_num" value="<?= htmlspecialchars($cfg['stat_alianzas_num'] ?? '4 Alianzas') ?>" placeholder="Ej: 4 Alianzas" class="form-input" style="width: 100%; margin-bottom: 0.5rem; font-weight: 800; font-size: 1.1rem; padding: 0.45rem 0.75rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                <input type="text" name="stat_alianzas_label" value="<?= htmlspecialchars($cfg['stat_alianzas_label'] ?? 'Convenios & Becas Activas') ?>" placeholder="Título" class="form-input" style="width: 100%; margin-bottom: 0.5rem; font-size: 0.85rem; padding: 0.45rem 0.75rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                <input type="text" name="stat_alianzas_sub" value="<?= htmlspecialchars($cfg['stat_alianzas_sub'] ?? 'Articulación con SENA, UTCH y ONGs') ?>" placeholder="Subtexto" class="form-input" style="width: 100%; font-size: 0.8rem; padding: 0.45rem 0.75rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
            </div>

            <!-- Métrica 4 -->
            <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 14px; border: 1px solid var(--haven-border);">
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-coral); margin-bottom: 0.4rem;">Caja 4: Voluntarios & Donantes</label>
                <input type="text" name="stat_voluntarios_num" value="<?= htmlspecialchars($cfg['stat_voluntarios_num'] ?? '18+') ?>" placeholder="Ej: 18+" class="form-input" style="width: 100%; margin-bottom: 0.5rem; font-weight: 800; font-size: 1.1rem; padding: 0.45rem 0.75rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                <input type="text" name="stat_voluntarios_label" value="<?= htmlspecialchars($cfg['stat_voluntarios_label'] ?? 'Voluntarios & Donantes') ?>" placeholder="Título" class="form-input" style="width: 100%; margin-bottom: 0.5rem; font-size: 0.85rem; padding: 0.45rem 0.75rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                <input type="text" name="stat_voluntarios_sub" value="<?= htmlspecialchars($cfg['stat_voluntarios_sub'] ?? 'Red solidaria transformando realidades') ?>" placeholder="Subtexto" class="form-input" style="width: 100%; font-size: 0.8rem; padding: 0.45rem 0.75rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
            </div>
        </div>
    </div>

    <!-- SECCIÓN 3: BANNER DE VOLUNTARIADO -->
    <div class="admin-card" style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; border-bottom: 1.5px solid var(--haven-border); padding-bottom: 1rem;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-yellow-subtle); color: #B7791F; display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('users', '', 20) ?>
            </div>
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--haven-dark); margin: 0;">
                    3. Banner de Convocatoria de Voluntarios (Con Carrusel Fotográfico)
                </h3>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);">Edita los títulos llamativos de la sección central.</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Etiqueta Superior:</label>
                <input type="text" name="voluntarios_banner_tag" value="<?= htmlspecialchars($cfg['voluntarios_banner_tag'] ?? 'Convocatoria Abierta de Voluntariado') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; border: 1.5px solid var(--haven-border);">
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Título Principal del Banner:</label>
                <input type="text" name="voluntarios_banner_title" value="<?= htmlspecialchars($cfg['voluntarios_banner_title'] ?? 'Buscamos mentores comprometidos con el <span style="background: linear-gradient(135deg, #FFBB36 0%, #FFA800 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-shadow: none;">desarrollo rural</span>') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; border: 1.5px solid var(--haven-border);">
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Texto Explicativo:</label>
                <textarea name="voluntarios_banner_desc" rows="3" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; border: 1.5px solid var(--haven-border); font-family: inherit;"><?= htmlspecialchars($cfg['voluntarios_banner_desc'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 4: VITRINA DE KITS Y PRECIOS SOLIDARIOS -->
    <div class="admin-card" style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; border-bottom: 1.5px solid var(--haven-border); padding-bottom: 1rem;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-coral-subtle); color: var(--haven-coral); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('shopping-bag', '', 20) ?>
            </div>
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--haven-dark); margin: 0;">
                    4. Vitrina Solidaria: Kits Haven & Precios
                </h3>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);">Los precios se formatean automáticamente en Pesos Colombianos (COP).</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem;">
            <!-- Termo -->
            <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 14px; border: 1px solid var(--haven-border);">
                <span class="badge badge-teal" style="margin-bottom: 0.5rem; display: inline-block;">Termo Haven</span>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Nombre:</label>
                    <input type="text" name="kit_termo_titulo" value="<?= htmlspecialchars($cfg['kit_termo_titulo'] ?? 'Termo Reutilizable Haven') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                </div>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Precio COP:</label>
                    <input type="number" name="kit_termo_precio" value="<?= htmlspecialchars($cfg['kit_termo_precio'] ?? '45000') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; border: 1.5px solid var(--haven-border); font-weight: 700;">
                </div>
                <div>
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Descripción:</label>
                    <textarea name="kit_termo_desc" rows="3" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; border: 1.5px solid var(--haven-border); font-size: 0.82rem; font-family: inherit;"><?= htmlspecialchars($cfg['kit_termo_desc'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Libreta -->
            <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 14px; border: 1px solid var(--haven-border);">
                <span class="badge badge-purple" style="margin-bottom: 0.5rem; display: inline-block;">Libreta Haven</span>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Nombre:</label>
                    <input type="text" name="kit_libreta_titulo" value="<?= htmlspecialchars($cfg['kit_libreta_titulo'] ?? 'Libreta de Sueños & Retos') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                </div>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Precio COP:</label>
                    <input type="number" name="kit_libreta_precio" value="<?= htmlspecialchars($cfg['kit_libreta_precio'] ?? '35000') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; border: 1.5px solid var(--haven-border); font-weight: 700;">
                </div>
                <div>
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Descripción:</label>
                    <textarea name="kit_libreta_desc" rows="3" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; border: 1.5px solid var(--haven-border); font-size: 0.82rem; font-family: inherit;"><?= htmlspecialchars($cfg['kit_libreta_desc'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Morral Negro -->
            <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 14px; border: 1px solid var(--haven-border);">
                <span class="badge badge-blue" style="margin-bottom: 0.5rem; display: inline-block; background: #DBEAFE; color: #1E40AF;">Morral Escolar</span>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Nombre:</label>
                    <input type="text" name="kit_morral_titulo" value="<?= htmlspecialchars($cfg['kit_morral_titulo'] ?? 'Morral Escolar Haven') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                </div>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Precio COP:</label>
                    <input type="number" name="kit_morral_precio" value="<?= htmlspecialchars($cfg['kit_morral_precio'] ?? '75000') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; border: 1.5px solid var(--haven-border); font-weight: 700;">
                </div>
                <div>
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Descripción:</label>
                    <textarea name="kit_morral_desc" rows="3" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; border: 1.5px solid var(--haven-border); font-size: 0.82rem; font-family: inherit;"><?= htmlspecialchars($cfg['kit_morral_desc'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Kit Completo -->
            <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 14px; border: 1px solid var(--haven-border);">
                <span class="badge badge-coral" style="margin-bottom: 0.5rem; display: inline-block;">Kit Completo</span>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Nombre:</label>
                    <input type="text" name="kit_completo_titulo" value="<?= htmlspecialchars($cfg['kit_completo_titulo'] ?? 'Kit Haven Completo + Morral') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; border: 1.5px solid var(--haven-border);">
                </div>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Precio COP:</label>
                    <input type="number" name="kit_completo_precio" value="<?= htmlspecialchars($cfg['kit_completo_precio'] ?? '150000') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; border: 1.5px solid var(--haven-border); font-weight: 700;">
                </div>
                <div>
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Descripción:</label>
                    <textarea name="kit_completo_desc" rows="3" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; border: 1.5px solid var(--haven-border); font-size: 0.82rem; font-family: inherit;"><?= htmlspecialchars($cfg['kit_completo_desc'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 5: PORTAFOLIO DE PROGRAMAS EN INICIO -->
    <div class="admin-card" style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; border-bottom: 1.5px solid var(--haven-border); padding-bottom: 1rem;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-purple-subtle); color: var(--haven-purple); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('layers', '', 20) ?>
            </div>
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--haven-dark); margin: 0;">
                    5. Portafolio de Programas (4 Tarjetas de la Página de Inicio)
                </h3>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);">Edita los títulos, descripciones, insignias y enlaces de cada programa institucional visible en el home.</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
            <!-- Programa 1 -->
            <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 14px; border: 1px solid var(--haven-border); border-top: 4px solid var(--haven-purple);">
                <div style="display: flex; gap: 0.5rem; margin-bottom: 0.6rem;">
                    <input type="text" name="prog1_badge" value="<?= htmlspecialchars($cfg['prog1_badge'] ?? 'Piloto Insignia') ?>" placeholder="Badge" class="form-input" style="flex: 1; padding: 0.4rem 0.6rem; font-size: 0.78rem;">
                    <input type="text" name="prog1_status" value="<?= htmlspecialchars($cfg['prog1_status'] ?? 'Activo (12 Meses)') ?>" placeholder="Estado" class="form-input" style="flex: 1; padding: 0.4rem 0.6rem; font-size: 0.78rem; font-weight: 700;">
                </div>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Título:</label>
                    <input type="text" name="prog1_titulo" value="<?= htmlspecialchars($cfg['prog1_titulo'] ?? 'Campamento Haven') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Descripción:</label>
                    <textarea name="prog1_desc" rows="3" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; font-size: 0.82rem; font-family: inherit;"><?= htmlspecialchars($cfg['prog1_desc'] ?? 'Experiencia educativa móvil que llega a instituciones rurales con 10 ejes formativos, inglés funcional, oratoria y dotación de kit escolar.') ?></textarea>
                </div>
                <div>
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Enlace URL:</label>
                    <input type="text" name="prog1_url" value="<?= htmlspecialchars($cfg['prog1_url'] ?? 'campamento.php') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; font-size: 0.82rem;">
                </div>
            </div>

            <!-- Programa 2 -->
            <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 14px; border: 1px solid var(--haven-border); border-top: 4px solid var(--haven-teal);">
                <div style="display: flex; gap: 0.5rem; margin-bottom: 0.6rem;">
                    <input type="text" name="prog2_badge" value="<?= htmlspecialchars($cfg['prog2_badge'] ?? 'Tecnología Rural') ?>" placeholder="Badge" class="form-input" style="flex: 1; padding: 0.4rem 0.6rem; font-size: 0.78rem;">
                    <input type="text" name="prog2_status" value="<?= htmlspecialchars($cfg['prog2_status'] ?? 'Aulas Móviles') ?>" placeholder="Estado" class="form-input" style="flex: 1; padding: 0.4rem 0.6rem; font-size: 0.78rem; font-weight: 700;">
                </div>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Título:</label>
                    <input type="text" name="prog2_titulo" value="<?= htmlspecialchars($cfg['prog2_titulo'] ?? 'Haven Tech Rural') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Descripción:</label>
                    <textarea name="prog2_desc" rows="3" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; font-size: 0.82rem; font-family: inherit;"><?= htmlspecialchars($cfg['prog2_desc'] ?? 'Aulas digitales offline para superar la brecha de conectividad, formando en pensamiento computacional, programación y ofimática.') ?></textarea>
                </div>
                <div>
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Enlace URL:</label>
                    <input type="text" name="prog2_url" value="<?= htmlspecialchars($cfg['prog2_url'] ?? 'programas.php#tech') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; font-size: 0.82rem;">
                </div>
            </div>

            <!-- Programa 3 -->
            <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 14px; border: 1px solid var(--haven-border); border-top: 4px solid var(--haven-coral);">
                <div style="display: flex; gap: 0.5rem; margin-bottom: 0.6rem;">
                    <input type="text" name="prog3_badge" value="<?= htmlspecialchars($cfg['prog3_badge'] ?? 'Salud Mental') ?>" placeholder="Badge" class="form-input" style="flex: 1; padding: 0.4rem 0.6rem; font-size: 0.78rem;">
                    <input type="text" name="prog3_status" value="<?= htmlspecialchars($cfg['prog3_status'] ?? 'Comunitario') ?>" placeholder="Estado" class="form-input" style="flex: 1; padding: 0.4rem 0.6rem; font-size: 0.78rem; font-weight: 700;">
                </div>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Título:</label>
                    <input type="text" name="prog3_titulo" value="<?= htmlspecialchars($cfg['prog3_titulo'] ?? 'Semillas de Bienestar') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Descripción:</label>
                    <textarea name="prog3_desc" rows="3" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; font-size: 0.82rem; font-family: inherit;"><?= htmlspecialchars($cfg['prog3_desc'] ?? 'Acompañamiento socioemocional, círculos de palabra y espacios seguros de escucha para jóvenes y sus núcleos familiares rurales.') ?></textarea>
                </div>
                <div>
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Enlace URL:</label>
                    <input type="text" name="prog3_url" value="<?= htmlspecialchars($cfg['prog3_url'] ?? 'programas.php#bienestar') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; font-size: 0.82rem;">
                </div>
            </div>

            <!-- Programa 4 -->
            <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 14px; border: 1px solid var(--haven-border); border-top: 4px solid var(--haven-yellow);">
                <div style="display: flex; gap: 0.5rem; margin-bottom: 0.6rem;">
                    <input type="text" name="prog4_badge" value="<?= htmlspecialchars($cfg['prog4_badge'] ?? 'Educación Superior') ?>" placeholder="Badge" class="form-input" style="flex: 1; padding: 0.4rem 0.6rem; font-size: 0.78rem;">
                    <input type="text" name="prog4_status" value="<?= htmlspecialchars($cfg['prog4_status'] ?? 'Alianzas SENA') ?>" placeholder="Estado" class="form-input" style="flex: 1; padding: 0.4rem 0.6rem; font-size: 0.78rem; font-weight: 700;">
                </div>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Título:</label>
                    <input type="text" name="prog4_titulo" value="<?= htmlspecialchars($cfg['prog4_titulo'] ?? 'Puente Superior & Becas') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 0.6rem;">
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Descripción:</label>
                    <textarea name="prog4_desc" rows="3" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; font-size: 0.82rem; font-family: inherit;"><?= htmlspecialchars($cfg['prog4_desc'] ?? 'Conexión directa de bachilleres con convocatorias de becas territoriales, formación técnica del SENA y educación universitaria.') ?></textarea>
                </div>
                <div>
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--haven-dark);">Enlace URL:</label>
                    <input type="text" name="prog4_url" value="<?= htmlspecialchars($cfg['prog4_url'] ?? 'oportunidades.php') ?>" class="form-input" style="width: 100%; padding: 0.45rem 0.65rem; border-radius: 8px; font-size: 0.82rem;">
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN 6: IDENTIDAD Y TERRITORIO -->
    <div class="admin-card" style="margin-bottom: 2.5rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; border-bottom: 1.5px solid var(--haven-border); padding-bottom: 1rem;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-purple-subtle); color: var(--haven-purple); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('map-pin', '', 20) ?>
            </div>
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--haven-dark); margin: 0;">
                    6. Identidad Institucional & Territorio
                </h3>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);">Lema central y ubicación de operaciones.</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Territorio Sede:</label>
                <input type="text" name="departamento_sede" value="<?= htmlspecialchars($cfg['departamento_sede'] ?? 'Chocó, Colombia') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; border: 1.5px solid var(--haven-border);">
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Lema Oficial:</label>
                <input type="text" name="lema_principal" value="<?= htmlspecialchars($cfg['lema_principal'] ?? 'Abrimos caminos donde los sueños buscan una oportunidad.') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; border: 1.5px solid var(--haven-border);">
            </div>
        </div>
    </div>

    <!-- Botón de Guardar Inferior -->
    <div style="text-align: right; margin-bottom: 3rem;">
        <button type="submit" class="btn btn-primary btn-lg" style="box-shadow: 0 10px 25px rgba(67, 34, 120, 0.3);">
            <?= haven_icon('check', '', 20) ?>
            <span>Guardar Absolutamente Todos los Cambios en Inicio</span>
        </button>
    </div>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
