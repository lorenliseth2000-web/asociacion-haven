<?php
/**
 * ASOCIACIÓN HAVEN - GESTIÓN TOTAL DE PÁGINAS DE LA PLATAFORMA
 * Permite a la administradora/directora editar los textos, métricas,
 * portafolio de programas y fotos de kits de todas las páginas del sitio.
 */
$admin_page_title = 'Editar Páginas del Sitio Web';
$admin_active_tab = 'paginas';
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

                // Nosotros
                'nosotros_tag' => 'Nosotros - Tag',
                'nosotros_titulo' => 'Nosotros - Título',
                'nosotros_mision_tag' => 'Nosotros - Misión Tag',
                'nosotros_mision_titulo' => 'Nosotros - Misión Título',
                'nosotros_mision_p1' => 'Nosotros - Misión Párrafo 1',
                'nosotros_mision_p2' => 'Nosotros - Misión Párrafo 2',

                // Campamento
                'campamento_badge' => 'Campamento - Badge',
                'campamento_titulo' => 'Campamento - Título',
                'campamento_desc' => 'Campamento - Descripción',

                // Programas Página
                'programas_page_tag' => 'Programas Página - Tag',
                'programas_page_titulo' => 'Programas Página - Título',
                'programas_page_desc' => 'Programas Página - Descripción',

                // Voluntariado Página
                'voluntarios_page_tag' => 'Voluntariado Página - Tag',
                'voluntarios_page_titulo' => 'Voluntariado Página - Título',
                'voluntarios_page_desc' => 'Voluntariado Página - Descripción',

                // Convocatorias Página
                'oportunidades_page_tag' => 'Convocatorias Página - Tag',
                'oportunidades_page_titulo' => 'Convocatorias Página - Título',
                'oportunidades_page_desc' => 'Convocatorias Página - Descripción',

                // Contacto Página
                'contacto_page_tag' => 'Contacto Página - Tag',
                'contacto_page_titulo' => 'Contacto Página - Título',
                'contacto_page_desc' => 'Contacto Página - Descripción',

                // Donaciones Patrocinio
                'donacion_patrocinio_titulo' => 'Donación Patrocinio - Título',
                'donacion_patrocinio_desc' => 'Donación Patrocinio - Descripción',

                // Generales
                'departamento_sede' => 'Territorio base del proyecto',
                'lema_principal' => 'Lema institucional'
            ];

            // Subida de imágenes para Kits
            $upload_dir = __DIR__ . '/../assets/uploads/kits/';
            if (!is_dir($upload_dir)) {
                @mkdir($upload_dir, 0777, true);
            }
            $kit_photos = [
                'kit_termo_foto_file' => 'kit_termo_foto',
                'kit_libreta_foto_file' => 'kit_libreta_foto',
                'kit_morral_foto_file' => 'kit_morral_foto',
                'kit_completo_foto_file' => 'kit_completo_foto'
            ];
            foreach ($kit_photos as $file_field => $config_key) {
                if (isset($_FILES[$file_field]) && $_FILES[$file_field]['error'] === UPLOAD_ERR_OK) {
                    $tmp_name = $_FILES[$file_field]['tmp_name'];
                    $orig_name = basename($_FILES[$file_field]['name']);
                    $ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
                    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
                    if (in_array($ext, $allowed)) {
                        $new_filename = $config_key . '_' . time() . '.' . $ext;
                        $destination = $upload_dir . $new_filename;
                        if (move_uploaded_file($tmp_name, $destination)) {
                            $xampp_upload = "C:/xampp/htdocs/asociacion-haven/assets/uploads/kits/" . $new_filename;
                            @copy($destination, $xampp_upload);
                            $stmt->execute([$config_key, $new_filename, 'Foto actualizada de kit']);
                        }
                    }
                }
            }

            foreach ($campos as $clave => $desc) {
                if (isset($_POST[$clave])) {
                    $valor = trim($_POST[$clave]);
                    $stmt->execute([$clave, $valor, $desc]);
                }
            }

            $pdo->commit();
            $mensaje_exito = '¡Los cambios se han guardado con éxito y ya están visibles en vivo en el sitio web!';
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
$pagina_activa = $_POST['pagina_actual'] ?? ($_GET['page'] ?? 'index');
if (!in_array($pagina_activa, ['index', 'kits', 'nosotros', 'campamento', 'programas', 'voluntariado', 'oportunidades', 'contacto'])) {
    $pagina_activa = 'index';
}

$paginas_catalogo = [
    'index' => [
        'nombre' => 'Página Principal (Inicio)',
        'icono' => 'layout',
        'archivo' => 'index.php',
        'desc' => 'Hero slider, métricas de impacto y portafolio destacado'
    ],
    'kits' => [
        'nombre' => 'Kits & Donaciones',
        'icono' => 'shopping-bag',
        'archivo' => 'donaciones.php',
        'desc' => 'Actualizar fotos de los kits, nombres y descripciones sin precios'
    ],
    'campamento' => [
        'nombre' => 'Campamento Haven',
        'icono' => 'compass',
        'archivo' => 'campamento.php',
        'desc' => 'Programa insignia de 12 meses y metodología'
    ],
    'nosotros' => [
        'nombre' => 'Nosotros (Identidad)',
        'icono' => 'globe',
        'archivo' => 'nosotros.php',
        'desc' => 'Misión, visión territorial y principios'
    ],
    'programas' => [
        'nombre' => 'Portafolio de Programas',
        'icono' => 'layers',
        'archivo' => 'programas.php',
        'desc' => 'Haven Tech Rural, Semillas de Bienestar y Puente SENA'
    ],
    'voluntariado' => [
        'nombre' => 'Voluntarios & Mentores',
        'icono' => 'users',
        'archivo' => 'voluntariado.php',
        'desc' => 'Convocatorias abiertas, beneficios y garantías en campo'
    ],
    'oportunidades' => [
        'nombre' => 'Convocatorias & Oportunidades',
        'icono' => 'award',
        'archivo' => 'oportunidades.php',
        'desc' => 'Encabezado de becas universitarias y alianzas del SENA'
    ],
    'contacto' => [
        'nombre' => 'Contacto & Alianzas',
        'icono' => 'mail',
        'archivo' => 'contacto.php',
        'desc' => 'Canales directos, WhatsApp, postulación de escuelas rurales'
    ]
];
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
        <h2 style="font-size: 1.8rem; font-weight: 900; color: var(--haven-dark); margin: 0 0 0.35rem 0;">
            Editor de Páginas de la Plataforma Haven
        </h2>
        <p style="font-size: 0.95rem; color: var(--haven-gray-text); margin: 0;">
            Selecciona la página que deseas personalizar con los botones interactivos a continuación:
        </p>
    </div>
    <div style="display: flex; gap: 0.75rem;">
        <a href="<?= BASE_URL ?><?= htmlspecialchars($paginas_catalogo[$pagina_activa]['archivo']) ?>" target="_blank" class="btn btn-outline-purple btn-sm">
            <?= haven_icon('globe', '', 16) ?>
            <span>Previsualizar Página</span>
        </a>
        <button type="submit" form="formPaginaPrincipal" class="btn btn-primary btn-sm">
            <?= haven_icon('check', '', 16) ?>
            <span>Guardar Cambios</span>
        </button>
    </div>
</div>

<!-- ========================================================================
     SELECTOR DE TODAS LAS PÁGINAS DE LA PLATAFORMA (BOTONES INTERACTIVOS)
     ======================================================================== -->
<div style="margin-bottom: 2.5rem;">
    <div style="font-size: 0.85rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: var(--haven-purple); margin-bottom: 0.85rem; display: flex; align-items: center; gap: 0.5rem;">
        <?= haven_icon('layers', '', 16) ?>
        <span>Páginas Disponibles en la Plataforma (Haz Clic en Cualquier Página para Editarla):</span>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
        <?php foreach ($paginas_catalogo as $key => $p): 
            $isActive = ($key === $pagina_activa);
        ?>
            <a href="?page=<?= $key ?>" style="display: flex; align-items: center; gap: 0.85rem; padding: 1.1rem 1.25rem; background: <?= $isActive ? 'linear-gradient(135deg, var(--haven-purple) 0%, #2D1254 100%)' : '#FFFFFF' ?>; color: <?= $isActive ? '#FFFFFF' : 'var(--haven-dark)' ?>; border: 1.5px solid <?= $isActive ? 'var(--haven-purple)' : 'var(--haven-border)' ?>; border-radius: 16px; text-decoration: none; box-shadow: <?= $isActive ? '0 8px 25px rgba(67, 34, 120, 0.25)' : 'var(--shadow-sm)' ?>; transition: all 0.2s ease;">
                <div style="width: 40px; height: 40px; border-radius: 12px; background: <?= $isActive ? 'rgba(255, 255, 255, 0.2)' : 'var(--haven-bg-alt)' ?>; color: <?= $isActive ? '#FFFFFF' : 'var(--haven-purple)' ?>; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <?= haven_icon($p['icono'], '', 20) ?>
                </div>
                <div style="overflow: hidden;">
                    <strong style="display: block; font-size: 0.95rem; line-height: 1.2; margin-bottom: 0.2rem;"><?= htmlspecialchars($p['nombre']) ?></strong>
                    <span style="display: block; font-size: 0.76rem; color: <?= $isActive ? 'rgba(255,255,255,0.8)' : 'var(--haven-gray-text)' ?>; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= htmlspecialchars($p['archivo']) ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<form method="POST" action="" id="formPaginaPrincipal" enctype="multipart/form-data">
    <input type="hidden" name="guardar_pagina_principal" value="1">
    <input type="hidden" name="pagina_actual" value="<?= htmlspecialchars($pagina_activa) ?>">

    <?php if ($pagina_activa === 'index'): ?>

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

    <!-- Botón de Guardar Inferior (Inicio) -->
    <div style="text-align: right; margin-bottom: 3rem;">
        <button type="submit" class="btn btn-primary btn-lg" style="box-shadow: 0 10px 25px rgba(67, 34, 120, 0.3);">
            <?= haven_icon('check', '', 20) ?>
            <span>Guardar Todos los Cambios de Página de Inicio</span>
        </button>
    </div>

    <?php elseif ($pagina_activa === 'kits'): ?>
    <!-- ========================================================================
         EDITOR DE KITS & DONACIONES (donaciones.php y showcase index.php)
         Actualización de fotos de kits, nombres y descripciones (sin precios)
         ======================================================================== -->
    <div class="admin-card" style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; border-bottom: 1.5px solid var(--haven-border); padding-bottom: 1rem;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-teal-subtle); color: var(--haven-teal); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('shopping-bag', '', 20) ?>
            </div>
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--haven-dark); margin: 0;">
                    Catálogo de Kits Solidarios (Fotos, Nombres y Descripciones)
                </h3>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);">
                    Sube y actualiza las fotos oficiales de cada kit sin precios visibles (donación solidaria y voluntaria).
                </span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem;">
            <!-- Kit 1: Termo -->
            <div style="background: var(--haven-bg-alt); padding: 1.5rem; border-radius: 16px; border: 1.5px solid var(--haven-border);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                    <strong style="color: var(--haven-teal); font-size: 1rem;">Kit 1: Termo Reutilizable</strong>
                    <span class="badge badge-teal" style="font-size: 0.72rem;">Kit Escolar</span>
                </div>
                <div style="text-align: center; margin-bottom: 1.2rem; background: #FFFFFF; padding: 1rem; border-radius: 12px; border: 1px dashed var(--haven-border);">
                    <img src="<?= get_kit_image_url('kit_termo_foto', 'images/kit-botellas.png') ?>" alt="Termo Actual" style="max-height: 100px; max-width: 100%; object-fit: contain; margin-bottom: 0.5rem; display: block; margin-left: auto; margin-right: auto;">
                    <span style="font-size: 0.75rem; color: var(--haven-gray-text);">Foto actual en vivo</span>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Actualizar Foto del Termo (PNG, JPG, WEBP):</label>
                    <input type="file" name="kit_termo_foto_file" accept="image/*" class="form-input" style="width: 100%; padding: 0.5rem; font-size: 0.82rem; background: #FFF;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Nombre Oficial del Kit:</label>
                    <input type="text" name="kit_termo_titulo" value="<?= htmlspecialchars($cfg['kit_termo_titulo'] ?? 'Termo Reutilizable') ?>" class="form-input" style="width: 100%; padding: 0.6rem 0.85rem; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Descripción:</label>
                    <textarea name="kit_termo_desc" rows="2" class="form-input" style="width: 100%; padding: 0.6rem 0.85rem; border-radius: 8px; font-family: inherit; font-size: 0.85rem;"><?= htmlspecialchars($cfg['kit_termo_desc'] ?? 'Hidratación ecológica para caminatas a la escuela.') ?></textarea>
                </div>
            </div>

            <!-- Kit 2: Libreta -->
            <div style="background: var(--haven-bg-alt); padding: 1.5rem; border-radius: 16px; border: 1.5px solid var(--haven-border);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                    <strong style="color: var(--haven-purple); font-size: 1rem;">Kit 2: Libreta de Metas</strong>
                    <span class="badge badge-purple" style="font-size: 0.72rem;">Kit Escolar</span>
                </div>
                <div style="text-align: center; margin-bottom: 1.2rem; background: #FFFFFF; padding: 1rem; border-radius: 12px; border: 1px dashed var(--haven-border);">
                    <img src="<?= get_kit_image_url('kit_libreta_foto', 'images/kit-libretas.png') ?>" alt="Libreta Actual" style="max-height: 100px; max-width: 100%; object-fit: contain; margin-bottom: 0.5rem; display: block; margin-left: auto; margin-right: auto;">
                    <span style="font-size: 0.75rem; color: var(--haven-gray-text);">Foto actual en vivo</span>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Actualizar Foto de Libreta (PNG, JPG, WEBP):</label>
                    <input type="file" name="kit_libreta_foto_file" accept="image/*" class="form-input" style="width: 100%; padding: 0.5rem; font-size: 0.82rem; background: #FFF;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Nombre Oficial del Kit:</label>
                    <input type="text" name="kit_libreta_titulo" value="<?= htmlspecialchars($cfg['kit_libreta_titulo'] ?? 'Libreta de Metas') ?>" class="form-input" style="width: 100%; padding: 0.6rem 0.85rem; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Descripción:</label>
                    <textarea name="kit_libreta_desc" rows="2" class="form-input" style="width: 100%; padding: 0.6rem 0.85rem; border-radius: 8px; font-family: inherit; font-size: 0.85rem;"><?= htmlspecialchars($cfg['kit_libreta_desc'] ?? 'Bitácora de proyecto de vida y ejercicios de inglés.') ?></textarea>
                </div>
            </div>

            <!-- Kit 3: Morral -->
            <div style="background: var(--haven-bg-alt); padding: 1.5rem; border-radius: 16px; border: 1.5px solid var(--haven-border);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                    <strong style="color: #1E40AF; font-size: 1rem;">Kit 3: Morral Escolar Haven</strong>
                    <span class="badge" style="font-size: 0.72rem; background: #DBEAFE; color: #1E40AF;">Dotación Oficial</span>
                </div>
                <div style="text-align: center; margin-bottom: 1.2rem; background: #FFFFFF; padding: 1rem; border-radius: 12px; border: 1px dashed var(--haven-border);">
                    <img src="<?= get_kit_image_url('kit_morral_foto', 'images/morral-haven-negro.jpg') ?>" alt="Morral Actual" style="max-height: 100px; max-width: 100%; object-fit: contain; margin-bottom: 0.5rem; display: block; margin-left: auto; margin-right: auto;">
                    <span style="font-size: 0.75rem; color: var(--haven-gray-text);">Foto actual en vivo</span>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Actualizar Foto del Morral (PNG, JPG, WEBP):</label>
                    <input type="file" name="kit_morral_foto_file" accept="image/*" class="form-input" style="width: 100%; padding: 0.5rem; font-size: 0.82rem; background: #FFF;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Nombre Oficial del Kit:</label>
                    <input type="text" name="kit_morral_titulo" value="<?= htmlspecialchars($cfg['kit_morral_titulo'] ?? 'Morral Escolar Haven') ?>" class="form-input" style="width: 100%; padding: 0.6rem 0.85rem; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Descripción:</label>
                    <textarea name="kit_morral_desc" rows="2" class="form-input" style="width: 100%; padding: 0.6rem 0.85rem; border-radius: 8px; font-family: inherit; font-size: 0.85rem;"><?= htmlspecialchars($cfg['kit_morral_desc'] ?? 'Mochila reforzada ergonómica con paleta oficial.') ?></textarea>
                </div>
            </div>

            <!-- Kit 4: Kit Completo -->
            <div style="background: var(--haven-bg-alt); padding: 1.5rem; border-radius: 16px; border: 1.5px solid var(--haven-border);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                    <strong style="color: var(--haven-coral); font-size: 1rem;">Kit 4: Kit Haven Completo</strong>
                    <span class="badge badge-coral" style="font-size: 0.72rem;">Impacto Integral</span>
                </div>
                <div style="text-align: center; margin-bottom: 1.2rem; background: #FFFFFF; padding: 1rem; border-radius: 12px; border: 1px dashed var(--haven-border);">
                    <img src="<?= get_kit_image_url('kit_completo_foto', 'images/morral-haven-beige.jpg') ?>" alt="Kit Completo Actual" style="max-height: 100px; max-width: 100%; object-fit: contain; margin-bottom: 0.5rem; display: block; margin-left: auto; margin-right: auto;">
                    <span style="font-size: 0.75rem; color: var(--haven-gray-text);">Foto actual en vivo</span>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Actualizar Foto Kit Completo (PNG, JPG, WEBP):</label>
                    <input type="file" name="kit_completo_foto_file" accept="image/*" class="form-input" style="width: 100%; padding: 0.5rem; font-size: 0.82rem; background: #FFF;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Nombre Oficial del Kit:</label>
                    <input type="text" name="kit_completo_titulo" value="<?= htmlspecialchars($cfg['kit_completo_titulo'] ?? 'Kit Haven Completo + Morral') ?>" class="form-input" style="width: 100%; padding: 0.6rem 0.85rem; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Descripción:</label>
                    <textarea name="kit_completo_desc" rows="2" class="form-input" style="width: 100%; padding: 0.6rem 0.85rem; border-radius: 8px; font-family: inherit; font-size: 0.85rem;"><?= htmlspecialchars($cfg['kit_completo_desc'] ?? 'Morral + termo + libreta + útiles escolares + suéter.') ?></textarea>
                </div>
            </div>
        </div>

        <!-- Patrocinio Anual 12 Meses -->
        <div style="background: var(--haven-bg-alt); padding: 1.5rem; border-radius: 16px; border: 1.5px solid var(--haven-border); margin-top: 1.5rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(255, 187, 54, 0.2); color: #B7791F; display: flex; align-items: center; justify-content: center;">
                    <?= haven_icon('award', '', 18) ?>
                </div>
                <div>
                    <strong style="color: var(--haven-dark); font-size: 1rem;">Modalidad: Patrocinio Anual de Estudiante (12 Meses)</strong>
                    <span style="display: block; font-size: 0.75rem; color: var(--haven-gray-text);">Tarjeta destacada de apadrinamiento integral.</span>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Título del Patrocinio:</label>
                    <input type="text" name="donacion_patrocinio_titulo" value="<?= htmlspecialchars($cfg['donacion_patrocinio_titulo'] ?? 'Patrocinio Joven por 1 Año') ?>" class="form-input" style="width: 100%; padding: 0.6rem 0.85rem; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Descripción:</label>
                    <input type="text" name="donacion_patrocinio_desc" value="<?= htmlspecialchars($cfg['donacion_patrocinio_desc'] ?? 'Acompañamiento pedagógico anual completo en Campamento Haven, dotación de todos los kits y certificación.') ?>" class="form-input" style="width: 100%; padding: 0.6rem 0.85rem; border-radius: 8px;">
                </div>
            </div>
        </div>
    </div>

    <!-- Botón de Guardar Kits -->
    <div style="text-align: right; margin-bottom: 3rem;">
        <button type="submit" class="btn btn-teal btn-lg" style="box-shadow: 0 10px 25px rgba(0, 168, 157, 0.3);">
            <?= haven_icon('check', '', 20) ?>
            <span>Guardar Fotos y Textos de Kits</span>
        </button>
    </div>

    <?php elseif ($pagina_activa === 'campamento'): ?>
    <!-- ========================================================================
         EDITOR DE CAMPAMENTO HAVEN (campamento.php)
         ======================================================================== -->
    <div class="admin-card" style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; border-bottom: 1.5px solid var(--haven-border); padding-bottom: 1rem;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-purple-subtle); color: var(--haven-purple); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('compass', '', 20) ?>
            </div>
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--haven-dark); margin: 0;">
                    Página Campamento Haven (Hero Principal)
                </h3>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);">Programa insignia móvil de 12 meses de formación en Chocó.</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr; gap: 1.25rem;">
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Etiqueta Superior (Badge):</label>
                <input type="text" name="campamento_badge" value="<?= htmlspecialchars($cfg['campamento_badge'] ?? 'Programa Piloto Insignia • 12 Meses') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px;">
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Título Principal:</label>
                <input type="text" name="campamento_titulo" value="<?= htmlspecialchars($cfg['campamento_titulo'] ?? 'CAMPAMENTO HAVEN') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px;">
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Descripción de la Metodología:</label>
                <textarea name="campamento_desc" rows="3" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; font-family: inherit;"><?= htmlspecialchars($cfg['campamento_desc'] ?? 'Una experiencia educativa dinámica, contextualizada y multidisciplinaria que llega directamente a las instituciones rurales del Chocó para transformar proyectos de vida.') ?></textarea>
            </div>
        </div>
    </div>

    <!-- Botón de Guardar Campamento -->
    <div style="text-align: right; margin-bottom: 3rem;">
        <button type="submit" class="btn btn-primary btn-lg">
            <?= haven_icon('check', '', 20) ?>
            <span>Guardar Cambios en Campamento</span>
        </button>
    </div>

    <?php elseif ($pagina_activa === 'nosotros'): ?>
    <!-- ========================================================================
         EDITOR DE NOSOTROS (nosotros.php)
         ======================================================================== -->
    <div class="admin-card" style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; border-bottom: 1.5px solid var(--haven-border); padding-bottom: 1rem;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-purple-subtle); color: var(--haven-purple); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('globe', '', 20) ?>
            </div>
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--haven-dark); margin: 0;">
                    Página Nosotros (Identidad & Misión Territorial)
                </h3>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);">Textos centrales de la identidad institucional de Asociación Haven.</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr; gap: 1.25rem;">
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Etiqueta de Sección:</label>
                <input type="text" name="nosotros_tag" value="<?= htmlspecialchars($cfg['nosotros_tag'] ?? 'Identidad Institucional') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px;">
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Título Principal de Nosotros (Admite HTML):</label>
                <input type="text" name="nosotros_titulo" value="<?= htmlspecialchars($cfg['nosotros_titulo'] ?? 'Quiénes Somos en <span style="color: var(--haven-purple);">Asociación Haven</span>') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px;">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Etiqueta Misión:</label>
                    <input type="text" name="nosotros_mision_tag" value="<?= htmlspecialchars($cfg['nosotros_mision_tag'] ?? 'Nuestra Misión') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Título de Misión:</label>
                    <input type="text" name="nosotros_mision_titulo" value="<?= htmlspecialchars($cfg['nosotros_mision_titulo'] ?? 'Ampliando horizontes en comunidades con barreras geográficas y de conectividad') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px;">
                </div>
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Misión - Párrafo 1:</label>
                <textarea name="nosotros_mision_p1" rows="3" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; font-family: inherit;"><?= htmlspecialchars($cfg['nosotros_mision_p1'] ?? '<strong>Asociación Haven</strong> es una organización social orientada a ampliar el acceso a educación, desarrollo personal y oportunidades para niños, adolescentes y jóvenes, especialmente en comunidades rurales del departamento del Chocó y regiones colombianas con acceso limitado a herramientas de crecimiento.') ?></textarea>
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Misión - Párrafo 2:</label>
                <textarea name="nosotros_mision_p2" rows="3" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; font-family: inherit;"><?= htmlspecialchars($cfg['nosotros_mision_p2'] ?? 'En muchas comunidades, la distancia, la baja conectividad y la escasez de referentes profesionales reducen las opciones que los jóvenes perciben para soñar y planear su futuro. <strong>Haven no pretende decirle al estudiante qué debe hacer con su vida</strong>, sino permitirle conocer más caminos y desarrollar capacidades para elegirlos con autonomía.') ?></textarea>
            </div>
        </div>
    </div>

    <!-- Botón de Guardar Nosotros -->
    <div style="text-align: right; margin-bottom: 3rem;">
        <button type="submit" class="btn btn-primary btn-lg">
            <?= haven_icon('check', '', 20) ?>
            <span>Guardar Cambios en Nosotros</span>
        </button>
    </div>

    <?php elseif ($pagina_activa === 'programas'): ?>
    <!-- ========================================================================
         EDITOR DE PROGRAMAS (programas.php)
         ======================================================================== -->
    <div class="admin-card" style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; border-bottom: 1.5px solid var(--haven-border); padding-bottom: 1rem;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-purple-subtle); color: var(--haven-purple); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('layers', '', 20) ?>
            </div>
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--haven-dark); margin: 0;">
                    Página Portafolio de Programas
                </h3>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);">Cabecera de la página completa de programas y líneas pedagógicas.</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr; gap: 1.25rem;">
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Etiqueta Superior:</label>
                <input type="text" name="programas_page_tag" value="<?= htmlspecialchars($cfg['programas_page_tag'] ?? 'Líneas de Acción Estratégica') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px;">
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Título de la Cabecera (Admite HTML):</label>
                <input type="text" name="programas_page_titulo" value="<?= htmlspecialchars($cfg['programas_page_titulo'] ?? 'Programas de la <span style="color: var(--haven-purple);">Asociación Haven</span>') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px;">
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Descripción:</label>
                <textarea name="programas_page_desc" rows="3" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; font-family: inherit;"><?= htmlspecialchars($cfg['programas_page_desc'] ?? 'Diseñamos e implementamos programas multidisciplinarios para derribar barreras geográficas y de conectividad en el Chocó y el territorio rural colombiano.') ?></textarea>
            </div>
        </div>
    </div>

    <!-- Botón de Guardar Programas -->
    <div style="text-align: right; margin-bottom: 3rem;">
        <button type="submit" class="btn btn-primary btn-lg">
            <?= haven_icon('check', '', 20) ?>
            <span>Guardar Cambios en Programas</span>
        </button>
    </div>

    <?php elseif ($pagina_activa === 'voluntariado'): ?>
    <!-- ========================================================================
         EDITOR DE VOLUNTARIADO (voluntariado.php)
         ======================================================================== -->
    <div class="admin-card" style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; border-bottom: 1.5px solid var(--haven-border); padding-bottom: 1rem;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-purple-subtle); color: var(--haven-purple); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('users', '', 20) ?>
            </div>
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--haven-dark); margin: 0;">
                    Página Voluntarios & Mentores
                </h3>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);">Cabecera de la convocatoria y postulación de voluntarios y mentores.</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr; gap: 1.25rem;">
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Etiqueta Superior:</label>
                <input type="text" name="voluntarios_page_tag" value="<?= htmlspecialchars($cfg['voluntarios_page_tag'] ?? 'Convocatoria Abierta de Talento Social') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px;">
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Título de la Cabecera (Admite HTML):</label>
                <input type="text" name="voluntarios_page_titulo" value="<?= htmlspecialchars($cfg['voluntarios_page_titulo'] ?? 'Sé Parte de la Red de <span style="color: var(--haven-purple);">Voluntarios & Mentores</span>') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px;">
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Descripción:</label>
                <textarea name="voluntarios_page_desc" rows="3" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; font-family: inherit;"><?= htmlspecialchars($cfg['voluntarios_page_desc'] ?? 'Tu conocimiento y experiencia profesional tienen el poder de transformar el horizonte vocacional de niños y jóvenes rurales en Chocó. Contamos con modalidades presenciales en territorio y virtuales.') ?></textarea>
            </div>
        </div>
    </div>

    <!-- Botón de Guardar Voluntariado -->
    <div style="text-align: right; margin-bottom: 3rem;">
        <button type="submit" class="btn btn-primary btn-lg">
            <?= haven_icon('check', '', 20) ?>
            <span>Guardar Cambios en Voluntariado</span>
        </button>
    </div>

    <?php elseif ($pagina_activa === 'oportunidades'): ?>
    <!-- ========================================================================
         EDITOR DE CONVOCATORIAS & OPORTUNIDADES (oportunidades.php)
         ======================================================================== -->
    <div class="admin-card" style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; border-bottom: 1.5px solid var(--haven-border); padding-bottom: 1rem;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-teal-subtle); color: var(--haven-teal); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('award', '', 20) ?>
            </div>
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--haven-dark); margin: 0;">
                    Página Convocatorias & Oportunidades
                </h3>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);">Cabecera de la cartelera oficial de convocatorias, becas y voluntariado.</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr; gap: 1.25rem;">
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Etiqueta Superior:</label>
                <input type="text" name="oportunidades_page_tag" value="<?= htmlspecialchars($cfg['oportunidades_page_tag'] ?? 'Convocatorias Abiertas') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px;">
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Título de la Cabecera (Admite HTML):</label>
                <input type="text" name="oportunidades_page_titulo" value="<?= htmlspecialchars($cfg['oportunidades_page_titulo'] ?? 'Convocatorias & Oportunidades de Futuro') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px;">
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Descripción:</label>
                <textarea name="oportunidades_page_desc" rows="3" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; font-family: inherit;"><?= htmlspecialchars($cfg['oportunidades_page_desc'] ?? 'Postúlate a nuestras vacantes de voluntariado y mentoría comunitaria, o accede a becas universitarias y rutas de formación técnica SENA con Asociación Haven.') ?></textarea>
            </div>
        </div>
    </div>

    <!-- Botón de Guardar Convocatorias -->
    <div style="text-align: right; margin-bottom: 3rem;">
        <button type="submit" class="btn btn-teal btn-lg">
            <?= haven_icon('check', '', 20) ?>
            <span>Guardar Cambios en Convocatorias</span>
        </button>
    </div>

    <?php elseif ($pagina_activa === 'contacto'): ?>
    <!-- ========================================================================
         EDITOR DE CONTACTO (contacto.php)
         ======================================================================== -->
    <div class="admin-card" style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; border-bottom: 1.5px solid var(--haven-border); padding-bottom: 1rem;">
            <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--haven-purple-subtle); color: var(--haven-purple); display: flex; align-items: center; justify-content: center;">
                <?= haven_icon('mail', '', 20) ?>
            </div>
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--haven-dark); margin: 0;">
                    Página Contacto & Alianzas
                </h3>
                <span style="font-size: 0.8rem; color: var(--haven-gray-text);">Cabecera de los canales de comunicación y postulación de escuelas.</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr; gap: 1.25rem;">
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Etiqueta Superior:</label>
                <input type="text" name="contacto_page_tag" value="<?= htmlspecialchars($cfg['contacto_page_tag'] ?? 'Canal Institucional Directo') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px;">
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Título de la Cabecera:</label>
                <input type="text" name="contacto_page_titulo" value="<?= htmlspecialchars($cfg['contacto_page_titulo'] ?? 'Hablemos y Construyamos Juntos') ?>" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px;">
            </div>
            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: var(--haven-dark); margin-bottom: 0.35rem;">Descripción:</label>
                <textarea name="contacto_page_desc" rows="3" class="form-input" style="width: 100%; padding: 0.65rem 1rem; border-radius: 10px; font-family: inherit;"><?= htmlspecialchars($cfg['contacto_page_desc'] ?? '¿Tienes dudas, deseas postular una escuela rural de tu municipio o consolidar una alianza estratégica? Escríbenos.') ?></textarea>
            </div>
        </div>
    </div>

    <!-- Botón de Guardar Contacto -->
    <div style="text-align: right; margin-bottom: 3rem;">
        <button type="submit" class="btn btn-primary btn-lg">
            <?= haven_icon('check', '', 20) ?>
            <span>Guardar Cambios en Contacto</span>
        </button>
    </div>

    <?php endif; ?>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
