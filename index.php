<?php
$page_title = 'Inicio — Transformación & Oportunidades';
require_once __DIR__ . '/includes/header.php';

$stats = get_impact_stats();

// Oportunidades destacadas desde BD
$oportunidades_destacadas = [];
if ($db_connected && $pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM oportunidades WHERE destacada = 1 AND estado = 'Activa' LIMIT 3");
        $oportunidades_destacadas = $stmt->fetchAll();
    } catch (Exception $e) {}
}

if (empty($oportunidades_destacadas)) {
    $oportunidades_destacadas = [
        [
            'id' => 1,
            'titulo' => 'Becas de Excelencia Territorial Chocó 2026',
            'tipo' => 'Beca Universitaria',
            'entidad_aliada' => 'Ministerio de Educación & Alianza Haven',
            'descripcion' => 'Cobertura del 100% de matrícula y subsidio de sostenimiento mensual para jóvenes destacados del programa.',
            'fecha_limite' => '2026-11-30'
        ],
        [
            'id' => 2,
            'titulo' => 'Técnico en Programación de Software & Bilingüismo',
            'tipo' => 'Convenio SENA',
            'entidad_aliada' => 'SENA Regional Chocó',
            'descripcion' => 'Formación de 18 meses con etapa productiva remunerada, articulada con el plan pedagógico de inglés funcional de Haven.',
            'fecha_limite' => '2026-12-15'
        ],
        [
            'id' => 3,
            'titulo' => 'Programa Jóvenes Líderes del Pacífico & Mentores',
            'tipo' => 'Convocatoria de Liderazgo',
            'entidad_aliada' => 'Fundación Manos Visibles & Haven',
            'descripcion' => 'Acompañamiento vocacional intensivo, mentoría con ejecutivos del sector tecnológico y capital semilla.',
            'fecha_limite' => '2026-10-31'
        ]
    ];
}
?>

<!-- ========================================================================
     HERO SLIDER DINÁMICO & INTERACTIVO
     ======================================================================== -->
<section class="hero-slider-section">
    <div class="slider-container">

        <!-- SLIDE 1: VISIÓN MATRIZ ASOCIACIÓN HAVEN -->
        <div class="slide-item slide-bg-1 active">
            <div class="container">
                <div class="slide-content-grid">
                    <div>
                        <div class="slide-pill">
                            <?= haven_icon('globe', '', 16) ?>
                            <span><?= htmlspecialchars(get_site_config('hero_s1_pill', 'Organización Social & Territorio')) ?></span>
                        </div>
                        <h1 class="slide-title">
                            <?= get_site_config('hero_s1_title', 'Abrimos caminos donde los sueños <span class="gradient-text">buscan una oportunidad</span>.') ?>
                        </h1>
                        <p class="slide-desc">
                            <?= get_site_config('hero_s1_desc', '<strong>Asociación Haven</strong> es una entidad social orientada a derribar barreras geográficas, educativas y de conectividad para niños, adolescentes y jóvenes rurales en Chocó mediante programas de formación práctica y articulación real con el futuro.') ?>
                        </p>
                        <div class="slide-buttons">
                            <a href="<?= BASE_URL ?><?= htmlspecialchars(get_site_config('hero_s1_btn1_url', 'programas.php')) ?>" class="btn btn-primary btn-lg">
                                <span><?= htmlspecialchars(get_site_config('hero_s1_btn1_text', 'Conocer Nuestros Programas')) ?></span>
                                <?= haven_icon('arrow-right', '', 18) ?>
                            </a>
                            <a href="<?= BASE_URL ?><?= htmlspecialchars(get_site_config('hero_s1_btn2_url', 'voluntariado.php')) ?>" class="btn btn-outline-purple btn-lg">
                                <span><?= htmlspecialchars(get_site_config('hero_s1_btn2_text', 'Convocatoria de Voluntarios')) ?></span>
                            </a>
                        </div>
                    </div>

                    <div class="slide-visual-card has-watermark">
                        <div style="text-align: center; margin-bottom: 1.5rem;">
                            <div style="width: 110px; height: 110px; margin: 0 auto; background: rgba(255, 255, 255, 0.95); border-radius: 28px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 25px rgba(67, 34, 120, 0.12); border: 1.5px solid var(--haven-border); padding: 12px; backdrop-filter: blur(8px);">
                                <img src="<?= ASSETS_URL ?>images/logo-haven-transparent.png" alt="Logo Haven" style="max-height: 86px; max-width: 86px; width: auto; height: auto;">
                            </div>
                        </div>
                        <h3 style="font-size: 1.45rem; color: var(--haven-purple); text-align: center; margin-bottom: 0.5rem; font-weight: 800;">
                            Asociación Haven
                        </h3>
                        <p style="font-size: 0.92rem; color: var(--haven-gray-text); text-align: center; margin-bottom: 1.5rem;">
                            <?= htmlspecialchars(get_site_config('departamento_sede', 'Articulando educación móvil, tecnología, salud mental y vocación territorial.')) ?>
                        </p>

                        <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 16px; border: 1px solid var(--haven-border);">
                            <div style="display: flex; justify-content: space-between; font-size: 0.85rem; color: var(--haven-dark); font-weight: 700; margin-bottom: 0.5rem;">
                                <span>Despliegue Territorial</span>
                                <span style="color: var(--haven-teal);"><?= htmlspecialchars(get_site_config('departamento_sede', 'Chocó, Colombia')) ?></span>
                            </div>
                            <div class="progress-bar-bg" style="background: #E8E0F0;">
                                <div class="progress-bar-fill" style="width: 100%; background: linear-gradient(90deg, #14BEBD, #FFBB36);"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SLIDE 2: CAMPAMENTO HAVEN (PILOTO INSIGNIA 12 MESES) -->
        <div class="slide-item slide-bg-2">
            <div class="container">
                <div class="slide-content-grid">
                    <div>
                        <div class="slide-pill" style="border-color: rgba(20, 190, 189, 0.4); color: var(--haven-teal);">
                            <?= haven_icon('award', '', 16) ?>
                            <span><?= htmlspecialchars(get_site_config('hero_s2_pill', 'Programa Piloto Insignia • 12 Meses')) ?></span>
                        </div>
                        <h2 class="slide-title">
                            <?= get_site_config('hero_s2_title', 'Campamento Haven: <span class="gradient-text">Educación Móvil en Comunidad</span>.') ?>
                        </h2>
                        <p class="slide-desc">
                            <?= get_site_config('hero_s2_desc', 'Llevamos una experiencia educativa dinámica a las instituciones rurales. Con 10 ejes formativos, inglés funcional, competencias digitales y entrega del <strong>Kit Haven de Oportunidades</strong> a 30 niños y jóvenes de primaria y bachillerato.') ?>
                        </p>
                        <div class="slide-buttons">
                            <a href="<?= BASE_URL ?><?= htmlspecialchars(get_site_config('hero_s2_btn1_url', 'campamento.php')) ?>" class="btn btn-teal btn-lg">
                                <span><?= htmlspecialchars(get_site_config('hero_s2_btn1_text', 'Descubrir el Campamento')) ?></span>
                                <?= haven_icon('arrow-right', '', 18) ?>
                            </a>
                            <a href="<?= BASE_URL ?><?= htmlspecialchars(get_site_config('hero_s2_btn2_url', 'donaciones.php')) ?>" class="btn btn-coral btn-lg btn-pulse">
                                <span><?= htmlspecialchars(get_site_config('hero_s2_btn2_text', 'Apadrinar Kit Haven')) ?></span>
                            </a>
                        </div>
                    </div>

                    <div class="slide-visual-card">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                            <span class="badge badge-teal" style="font-size: 0.82rem;">30 Estudiantes Piloto</span>
                            <span style="font-size: 0.85rem; color: var(--haven-gray-light); font-weight: 600;">12 Meses</span>
                        </div>
                        <h4 style="font-size: 1.3rem; color: var(--haven-purple); margin-bottom: 0.75rem; font-weight: 800;">10 Ejes Pedagógicos Integrados</h4>
                        <p style="font-size: 0.92rem; color: var(--haven-gray-text); line-height: 1.6; margin-bottom: 1.5rem;">
                            Inglés comunicativo, pensamiento crítico, oratoria, alfabetización digital y desarrollo de la agencia personal.
                        </p>
                        <a href="<?= BASE_URL ?>campamento.php" class="btn btn-outline-purple btn-sm" style="width: 100%; justify-content: center;">
                            Consultar Metodología y Fases
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- SLIDE 3: CONVOCATORIA DE VOLUNTARIADO CON BENEFICIOS -->
        <div class="slide-item slide-bg-3">
            <div class="container">
                <div class="slide-content-grid">
                    <div>
                        <div class="slide-pill" style="border-color: rgba(255, 187, 54, 0.4); color: #B37D00;">
                            <?= haven_icon('users', '', 16) ?>
                            <span><?= htmlspecialchars(get_site_config('hero_s3_pill', 'Convocatoria de Voluntarios & Mentores')) ?></span>
                        </div>
                        <h2 class="slide-title">
                            <?= get_site_config('hero_s3_title', 'Dona tu talento y recibe <span class="gradient-text">respaldo y garantías</span>.') ?>
                        </h2>
                        <p class="slide-desc">
                            <?= get_site_config('hero_s3_desc', 'Contamos con vacantes para facilitadores de inglés, TIC, oratoria y psicólogos. Todos nuestros voluntarios cuentan con <strong>alimentación completa en comisiones, dotación institucional oficial y certificado con folio QR para experiencia laboral</strong>.') ?>
                        </p>
                        <div class="slide-buttons">
                            <a href="<?= BASE_URL ?><?= htmlspecialchars(get_site_config('hero_s3_btn1_url', 'voluntariado.php')) ?>" class="btn btn-yellow btn-lg">
                                <span><?= htmlspecialchars(get_site_config('hero_s3_btn1_text', 'Ver Convocatorias & Beneficios')) ?></span>
                                <?= haven_icon('arrow-right', '', 18) ?>
                            </a>
                            <a href="<?= BASE_URL ?><?= htmlspecialchars(get_site_config('hero_s3_btn2_url', 'voluntariado.php#formulario')) ?>" class="btn btn-outline-purple btn-lg">
                                <span><?= htmlspecialchars(get_site_config('hero_s3_btn2_text', 'Formulario de Postulación')) ?></span>
                            </a>
                        </div>
                    </div>

                    <!-- SLIDE 3 CARD -->
                    <div class="slide-visual-card">
                        <h4 style="font-size: 1.3rem; color: var(--haven-purple); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.6rem; font-weight: 800;">
                            <?= haven_icon('shield', '', 20) ?> Cobertura del Voluntariado
                        </h4>
                        <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.85rem; font-size: 0.92rem; color: var(--haven-gray-text); margin-bottom: 1.5rem;">
                            <li style="display: flex; align-items: center; gap: 0.5rem;">
                                <?= haven_icon('check-circle', '', 16) ?> Certificación oficial de horas para hoja de vida
                            </li>
                            <li style="display: flex; align-items: center; gap: 0.5rem;">
                                <?= haven_icon('check-circle', '', 16) ?> Alimentación completa cubierta en comisiones
                            </li>
                            <li style="display: flex; align-items: center; gap: 0.5rem;">
                                <?= haven_icon('check-circle', '', 16) ?> Dotación institucional (suéter, termo y credencial)
                            </li>
                        </ul>
                        <a href="<?= BASE_URL ?>voluntariado.php" class="btn btn-coral btn-sm" style="width: 100%; justify-content: center;">
                            Postularme como Voluntario
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Controles de navegación del carrusel -->
    <div class="slider-controls">
        <div class="container">
            <div class="slider-controls-inner">
                <div class="slider-dots">
                    <button class="slider-dot active" aria-label="Diapositiva 1"></button>
                    <button class="slider-dot" aria-label="Diapositiva 2"></button>
                    <button class="slider-dot" aria-label="Diapositiva 3"></button>
                </div>
                <div class="slider-arrows">
                    <button class="slider-arrow-btn" id="slidePrev" aria-label="Anterior">
                        <?= haven_icon('arrow-left', '', 18) ?>
                    </button>
                    <button class="slider-arrow-btn" id="slideNext" aria-label="Siguiente">
                        <?= haven_icon('arrow-right', '', 18) ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================
     BARRA DE IMPACTO INSTITUCIONAL & SOLIDARIDAD GLOBAL (SIN EMOJIS)
     ======================================================================== -->
<section class="stats-bar">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-number stat-counter" data-target="<?= preg_replace('/[^0-9]/', '', get_site_config('stat_beneficiarios_num', '150')) ?>" data-suffix="<?= preg_replace('/[0-9]/', '', get_site_config('stat_beneficiarios_num', '+')) ?>"><?= htmlspecialchars(get_site_config('stat_beneficiarios_num', '150+')) ?></div>
                <div class="stat-label"><?= htmlspecialchars(get_site_config('stat_beneficiarios_label', 'Beneficiarios Alcanzados')) ?></div>
                <div class="stat-subtext"><?= htmlspecialchars(get_site_config('stat_beneficiarios_sub', 'Niñez y jóvenes en zonas rurales')) ?></div>
            </div>

            <div class="stat-box">
                <div class="stat-number stat-counter" data-target="<?= preg_replace('/[^0-9]/', '', get_site_config('stat_kits_num', '30')) ?>" data-suffix=" <?= preg_replace('/[0-9]/', '', get_site_config('stat_kits_num', 'Kits')) ?>"><?= htmlspecialchars(get_site_config('stat_kits_num', '30 Kits')) ?></div>
                <div class="stat-label"><?= htmlspecialchars(get_site_config('stat_kits_label', 'Kits Escolares Entregados')) ?></div>
                <div class="stat-subtext"><?= htmlspecialchars(get_site_config('stat_kits_sub', 'Dotación completa con termo y libreta')) ?></div>
            </div>

            <div class="stat-box">
                <div class="stat-number stat-counter" data-target="<?= preg_replace('/[^0-9]/', '', get_site_config('stat_alianzas_num', '4')) ?>" data-suffix=" <?= preg_replace('/[0-9]/', '', get_site_config('stat_alianzas_num', 'Alianzas')) ?>"><?= htmlspecialchars(get_site_config('stat_alianzas_num', '4 Alianzas')) ?></div>
                <div class="stat-label"><?= htmlspecialchars(get_site_config('stat_alianzas_label', 'Convenios & Becas Activas')) ?></div>
                <div class="stat-subtext"><?= htmlspecialchars(get_site_config('stat_alianzas_sub', 'Articulación con SENA, UTCH y ONGs')) ?></div>
            </div>

            <div class="stat-box">
                <div class="stat-number stat-counter" data-target="<?= preg_replace('/[^0-9]/', '', get_site_config('stat_voluntarios_num', '18')) ?>" data-suffix="<?= preg_replace('/[0-9]/', '', get_site_config('stat_voluntarios_num', '+')) ?>"><?= htmlspecialchars(get_site_config('stat_voluntarios_num', '18+')) ?></div>
                <div class="stat-label"><?= htmlspecialchars(get_site_config('stat_voluntarios_label', 'Voluntarios & Donantes')) ?></div>
                <div class="stat-subtext"><?= htmlspecialchars(get_site_config('stat_voluntarios_sub', 'Red solidaria transformando realidades')) ?></div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================
     PORTAFOLIO DE PROGRAMAS DE ASOCIACIÓN HAVEN
     ======================================================================== -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <span class="section-tag section-tag-purple">
                <?= haven_icon('layers', '', 16) ?>
                Estructura Institucional
            </span>
            <h2 class="section-title">Portafolio de Programas de Asociación Haven</h2>
            <p class="section-subtitle">
                Campamento Haven es el programa piloto inicial de una estrategia integral diseñada para generar impacto sostenible a largo plazo en las comunidades.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;">
            <!-- Programa 1 -->
            <div style="background: #FFFFFF; border-radius: 20px; padding: 2.2rem; border: 1.5px solid var(--haven-border); box-shadow: var(--shadow-sm); display: flex; flex-direction: column; border-top: 5px solid var(--haven-purple);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <span class="badge badge-purple"><?= htmlspecialchars(get_site_config('prog1_badge', 'Piloto Insignia')) ?></span>
                    <span style="font-size: 0.8rem; font-weight: 700; color: #16A34A;"><?= htmlspecialchars(get_site_config('prog1_status', 'Activo (12 Meses)')) ?></span>
                </div>
                <h3 style="font-size: 1.35rem; color: var(--haven-dark); margin-bottom: 0.6rem;"><?= htmlspecialchars(get_site_config('prog1_titulo', 'Campamento Haven')) ?></h3>
                <p style="font-size: 0.92rem; color: var(--haven-gray-text); line-height: 1.6; margin-bottom: 1.5rem; flex-grow: 1;">
                    <?= htmlspecialchars(get_site_config('prog1_desc', 'Experiencia educativa móvil que llega a instituciones rurales con 10 ejes formativos, inglés funcional, oratoria y dotación de kit escolar.')) ?>
                </p>
                <a href="<?= BASE_URL ?><?= htmlspecialchars(get_site_config('prog1_url', 'campamento.php')) ?>" class="btn btn-outline-purple btn-sm">
                    <span>Ver Programa y Ejes</span>
                    <?= haven_icon('arrow-right', '', 14) ?>
                </a>
            </div>

            <!-- Programa 2 -->
            <div style="background: #FFFFFF; border-radius: 20px; padding: 2.2rem; border: 1.5px solid var(--haven-border); box-shadow: var(--shadow-sm); display: flex; flex-direction: column; border-top: 5px solid var(--haven-teal);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <span class="badge badge-teal"><?= htmlspecialchars(get_site_config('prog2_badge', 'Tecnología Rural')) ?></span>
                    <span style="font-size: 0.8rem; font-weight: 700; color: var(--haven-gray-light);"><?= htmlspecialchars(get_site_config('prog2_status', 'Aulas Móviles')) ?></span>
                </div>
                <h3 style="font-size: 1.35rem; color: var(--haven-dark); margin-bottom: 0.6rem;"><?= htmlspecialchars(get_site_config('prog2_titulo', 'Haven Tech Rural')) ?></h3>
                <p style="font-size: 0.92rem; color: var(--haven-gray-text); line-height: 1.6; margin-bottom: 1.5rem; flex-grow: 1;">
                    <?= htmlspecialchars(get_site_config('prog2_desc', 'Aulas digitales offline para superar la brecha de conectividad, formando en pensamiento computacional, programación y ofimática.')) ?>
                </p>
                <a href="<?= BASE_URL ?><?= htmlspecialchars(get_site_config('prog2_url', 'programas.php#tech')) ?>" class="btn btn-teal btn-sm">
                    <span>Beneficios & Requisitos</span>
                    <?= haven_icon('arrow-right', '', 14) ?>
                </a>
            </div>

            <!-- Programa 3 -->
            <div style="background: #FFFFFF; border-radius: 20px; padding: 2.2rem; border: 1.5px solid var(--haven-border); box-shadow: var(--shadow-sm); display: flex; flex-direction: column; border-top: 5px solid var(--haven-coral);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <span class="badge badge-coral"><?= htmlspecialchars(get_site_config('prog3_badge', 'Salud Mental')) ?></span>
                    <span style="font-size: 0.8rem; font-weight: 700; color: var(--haven-coral);"><?= htmlspecialchars(get_site_config('prog3_status', 'Comunitario')) ?></span>
                </div>
                <h3 style="font-size: 1.35rem; color: var(--haven-dark); margin-bottom: 0.6rem;"><?= htmlspecialchars(get_site_config('prog3_titulo', 'Semillas de Bienestar')) ?></h3>
                <p style="font-size: 0.92rem; color: var(--haven-gray-text); line-height: 1.6; margin-bottom: 1.5rem; flex-grow: 1;">
                    <?= htmlspecialchars(get_site_config('prog3_desc', 'Acompañamiento socioemocional, círculos de palabra y espacios seguros de escucha para jóvenes y sus núcleos familiares rurales.')) ?>
                </p>
                <a href="<?= BASE_URL ?><?= htmlspecialchars(get_site_config('prog3_url', 'programas.php#bienestar')) ?>" class="btn btn-coral btn-sm">
                    <span>Beneficios & Requisitos</span>
                    <?= haven_icon('arrow-right', '', 14) ?>
                </a>
            </div>

            <!-- Programa 4 -->
            <div style="background: #FFFFFF; border-radius: 20px; padding: 2.2rem; border: 1.5px solid var(--haven-border); box-shadow: var(--shadow-sm); display: flex; flex-direction: column; border-top: 5px solid var(--haven-yellow);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <span class="badge badge-yellow"><?= htmlspecialchars(get_site_config('prog4_badge', 'Educación Superior')) ?></span>
                    <span style="font-size: 0.8rem; font-weight: 700; color: #B7791F;"><?= htmlspecialchars(get_site_config('prog4_status', 'Alianzas SENA')) ?></span>
                </div>
                <h3 style="font-size: 1.35rem; color: var(--haven-dark); margin-bottom: 0.6rem;"><?= htmlspecialchars(get_site_config('prog4_titulo', 'Puente Superior & Becas')) ?></h3>
                <p style="font-size: 0.92rem; color: var(--haven-gray-text); line-height: 1.6; margin-bottom: 1.5rem; flex-grow: 1;">
                    <?= htmlspecialchars(get_site_config('prog4_desc', 'Conexión directa de bachilleres con convocatorias de becas territoriales, formación técnica del SENA y educación universitaria.')) ?>
                </p>
                <a href="<?= BASE_URL ?><?= htmlspecialchars(get_site_config('prog4_url', 'oportunidades.php')) ?>" class="btn btn-yellow btn-sm">
                    <span>Ver Becas y Convenios</span>
                    <?= haven_icon('arrow-right', '', 14) ?>
                </a>
            </div>
        </div>

        <div style="text-align: center; margin-top: 3.5rem;">
            <a href="<?= BASE_URL ?>programas.php" class="btn btn-primary btn-lg">
                <span>Ver Portafolio Completo de Programas</span>
                <?= haven_icon('arrow-right', '', 18) ?>
            </a>
        </div>
    </div>
</section>

<!-- ========================================================================
     DESTACADO: BENEFICIOS PARA VOLUNTARIOS & MENTORES
     ======================================================================== -->
<section class="section" style="background: #FFFFFF;">
    <div class="container">
        <div class="volunteer-banner-container">
            <!-- Diapositivas de fondo con transiciones suaves -->
            <div class="volunteer-bg-slider" id="volunteerBgSlider">
                <div class="volunteer-bg-slide active" style="background-image: url('<?= ASSETS_URL ?>images/voluntario-talento-haven.jpg?v=3');"></div>
            </div>

            <!-- Capa morada transparente con efecto de cristal (deja ver las fotos en el fondo) -->
            <div class="volunteer-overlay"></div>

            <!-- Contenido frontal nítido y legible con estética moderna y badges de contraste -->
            <div class="volunteer-content-box">
                <div style="display: flex; align-items: center; gap: 0.85rem; margin-bottom: 1.35rem; flex-wrap: wrap;">
                    <span style="background: rgba(255, 255, 255, 0.18); color: #FFFFFF; padding: 0.45rem 1.15rem; border-radius: 20px; font-size: 0.82rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; display: inline-flex; align-items: center; gap: 0.5rem; border: 1px solid rgba(255, 255, 255, 0.35); backdrop-filter: blur(8px);">
                        <?= haven_icon('users', '', 16) ?>
                        <?= htmlspecialchars(get_site_config('voluntarios_banner_tag', 'Convocatoria Abierta de Voluntariado')) ?>
                    </span>
                    <span style="background: rgba(255, 187, 54, 0.25); color: #FFD479; border: 1px solid rgba(255, 187, 54, 0.4); padding: 0.45rem 0.95rem; border-radius: 20px; font-size: 0.8rem; font-weight: 700; display: inline-flex; align-items: center; gap: 0.4rem; backdrop-filter: blur(8px);">
                        <?= haven_icon('award', '', 14) ?>
                        Beneficios & Garantías 100% Cubiertos
                    </span>
                </div>

                <h2 style="font-size: 2.85rem; font-weight: 800; color: #FFFFFF; margin-bottom: 1.15rem; line-height: 1.18; letter-spacing: -0.02em; text-shadow: 0 4px 16px rgba(0,0,0,0.4);">
                    <?= get_site_config('voluntarios_banner_title', 'Buscamos mentores comprometidos con el <span style="background: linear-gradient(135deg, #FFBB36 0%, #FFA800 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-shadow: none;">desarrollo rural</span>') ?>
                </h2>
                <p style="font-size: 1.12rem; color: rgba(255, 255, 255, 0.92); line-height: 1.7; margin-bottom: 2rem; max-width: 820px; text-shadow: 0 2px 6px rgba(0,0,0,0.35);">
                    <?= get_site_config('voluntarios_banner_desc', 'Únete a las misiones de campo donde transformamos comunidades rurales vulnerables. Cada mentor cuenta con un respaldo integral, seguro y formal desde el primer día:') ?>
                </p>

                <!-- Beneficios Tangibles Destacados con Microinteracción -->
                <div class="volunteer-guarantees-grid">
                    <div class="volunteer-guarantee-card">
                        <div class="volunteer-guarantee-icon" style="background: rgba(20, 190, 189, 0.28); color: #14BEBD; border: 1.5px solid rgba(20, 190, 189, 0.5);">
                            <?= haven_icon('check-circle', '', 22) ?>
                        </div>
                        <div class="volunteer-guarantee-text">
                            <strong>Alimentación Cubierta</strong>
                            <span>Desayuno, almuerzo y refrigerios</span>
                        </div>
                    </div>

                    <div class="volunteer-guarantee-card">
                        <div class="volunteer-guarantee-icon" style="background: rgba(255, 187, 54, 0.28); color: #FFBB36; border: 1.5px solid rgba(255, 187, 54, 0.5);">
                            <?= haven_icon('shirt', '', 22) ?>
                        </div>
                        <div class="volunteer-guarantee-text">
                            <strong>Dotación Completa</strong>
                            <span>Suéter oficial, termo y credencial</span>
                        </div>
                    </div>

                    <div class="volunteer-guarantee-card">
                        <div class="volunteer-guarantee-icon" style="background: rgba(235, 73, 50, 0.28); color: #EB4932; border: 1.5px solid rgba(235, 73, 50, 0.5);">
                            <?= haven_icon('file-text', '', 22) ?>
                        </div>
                        <div class="volunteer-guarantee-text">
                            <strong>Certificado con QR</strong>
                            <span>Validación oficial para tu CV</span>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 1.2rem; flex-wrap: wrap; align-items: center;">
                    <a href="<?= BASE_URL ?>voluntariado.php" class="btn btn-yellow btn-lg" style="box-shadow: 0 10px 25px rgba(255, 187, 54, 0.4);">
                        <span>Ver Convocatorias Abiertas</span>
                        <?= haven_icon('arrow-right', '', 18) ?>
                    </a>
                    <a href="<?= BASE_URL ?>voluntariado.php#beneficios" class="btn btn-outline-white btn-lg" style="background: rgba(255, 255, 255, 0.1); border-color: rgba(255, 255, 255, 0.4); backdrop-filter: blur(8px);">
                        <span>Detalles del Programa</span>
                    </a>
                </div>
            </div>

            <!-- Indicadores interactivos del carrusel de fondo -->
            <div class="volunteer-slider-dots" id="volunteerDots" style="display: none;">
                <button class="volunteer-slider-dot active" aria-label="Foto 1"></button>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================
     VITRINA SOLIDARIA: KIT HAVEN DE OPORTUNIDADES (SIN EMOJIS)
     ======================================================================== -->
<section class="section section-light" id="kit-haven">
    <div class="container">
        <div class="section-header">
            <span class="section-tag section-tag-coral">
                <?= haven_icon('shirt', '', 16) ?>
                Identidad Institucional
            </span>
            <h2 class="section-title">Kit Haven de Oportunidades</h2>
            <p class="section-subtitle">
                Herramientas tangibles que dignifican el proceso educativo de niños y jóvenes rurales en Chocó.
            </p>
        </div>

        <div class="kit-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
            <!-- Termo -->
            <?php 
            $foto_termo = get_kit_image_url('kit_termo_foto', 'images/kit-botellas.png');
            $foto_libreta = get_kit_image_url('kit_libreta_foto', 'images/kit-libretas.png');
            $foto_morral = get_kit_image_url('kit_morral_foto', 'images/morral-haven-negro.jpg');
            $foto_completo = get_kit_image_url('kit_completo_foto', 'images/morral-haven-beige.jpg');
            ?>
            <div class="kit-card">
                <div class="kit-image-wrapper product-zoom-trigger" data-zoom-img="<?= $foto_termo ?>" data-zoom-title="<?= htmlspecialchars(get_site_config('kit_termo_titulo', 'Termo Reutilizable Haven')) ?>">
                    <span class="kit-badge" style="background: var(--haven-teal);"><?= htmlspecialchars(get_site_config('kit_termo_badge', 'Ecológico & Duradero')) ?></span>
                    <img src="<?= $foto_termo ?>?v=<?= time() ?>" alt="Botellas de Asociación Haven">
                    <span class="kit-zoom-hint" title="Clic para ampliar y hacer zoom">
                        <?= haven_icon('search', '', 18) ?>
                    </span>
                </div>
                <div class="kit-content">
                    <h3 class="kit-title"><?= htmlspecialchars(get_site_config('kit_termo_titulo', 'Termo Reutilizable Haven')) ?></h3>
                    <p class="kit-desc">
                        <?= htmlspecialchars(get_site_config('kit_termo_desc', 'Botellas ergonómicas con los colores oficiales de Haven para hidratación diaria en jornadas rurales sin generar plásticos de un solo uso.')) ?>
                    </p>
                    <div class="kit-footer" style="justify-content: flex-end;">
                        <a href="<?= BASE_URL ?>donaciones.php?kit=termo" class="btn btn-teal btn-sm" style="width: 100%; justify-content: center;">
                            <span>Apadrinar este Kit</span>
                            <?= haven_icon('arrow-right', '', 14) ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Libreta -->
            <div class="kit-card">
                <div class="kit-image-wrapper product-zoom-trigger" data-zoom-img="<?= $foto_libreta ?>" data-zoom-title="<?= htmlspecialchars(get_site_config('kit_libreta_titulo', 'Libreta de Sueños & Retos')) ?>">
                    <span class="kit-badge" style="background: var(--haven-purple);"><?= htmlspecialchars(get_site_config('kit_libreta_badge', 'Portafolio de Metas')) ?></span>
                    <img src="<?= $foto_libreta ?>?v=<?= time() ?>" alt="Libretas de Asociación Haven">
                    <span class="kit-zoom-hint" title="Clic para ampliar y hacer zoom">
                        <?= haven_icon('search', '', 18) ?>
                    </span>
                </div>
                <div class="kit-content">
                    <h3 class="kit-title"><?= htmlspecialchars(get_site_config('kit_libreta_titulo', 'Libreta de Sueños & Retos')) ?></h3>
                    <p class="kit-desc">
                        <?= htmlspecialchars(get_site_config('kit_libreta_desc', 'Bitácora y cuaderno de apuntes donde cada participante registra sus avances de inglés, oratoria y proyecto de vida.')) ?>
                    </p>
                    <div class="kit-footer" style="justify-content: flex-end;">
                        <a href="<?= BASE_URL ?>donaciones.php?kit=libreta" class="btn btn-primary btn-sm" style="width: 100%; justify-content: center;">
                            <span>Apadrinar este Kit</span>
                            <?= haven_icon('arrow-right', '', 14) ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bolso / Morral Escolar Haven -->
            <div class="kit-card">
                <div class="kit-image-wrapper product-zoom-trigger" data-zoom-img="<?= $foto_morral ?>" data-zoom-title="<?= htmlspecialchars(get_site_config('kit_morral_titulo', 'Morral Escolar Haven')) ?>">
                    <span class="kit-badge" style="background: #2563EB;"><?= htmlspecialchars(get_site_config('kit_morral_badge', 'Diseño Ergonómico')) ?></span>
                    <img src="<?= $foto_morral ?>?v=<?= time() ?>" alt="Morral Escolar Haven">
                    <span class="kit-zoom-hint" title="Clic para ver detalles completos y hacer zoom">
                        <?= haven_icon('search', '', 18) ?>
                    </span>
                </div>
                <div class="kit-content">
                    <h3 class="kit-title"><?= htmlspecialchars(get_site_config('kit_morral_titulo', 'Morral Escolar Haven')) ?></h3>
                    <p class="kit-desc">
                        <?= htmlspecialchars(get_site_config('kit_morral_desc', 'Mochila resistente con compartimentos reforzados, detalles en la paleta institucional y capacidad para cuadernos, termo y materiales escolares.')) ?>
                    </p>
                    <div class="kit-footer" style="justify-content: flex-end;">
                        <a href="<?= BASE_URL ?>donaciones.php?kit=morral" class="btn btn-outline-purple btn-sm" style="width: 100%; justify-content: center;">
                            <span>Apadrinar este Morral</span>
                            <?= haven_icon('arrow-right', '', 14) ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Kit Completo con Morral Haven -->
            <div class="kit-card" style="border: 2px solid var(--haven-coral);">
                <div class="kit-image-wrapper product-zoom-trigger" data-zoom-img="<?= $foto_completo ?>" data-zoom-title="<?= htmlspecialchars(get_site_config('kit_completo_titulo', 'Kit Haven Completo + Morral')) ?>">
                    <span class="kit-badge" style="background: var(--haven-coral);"><?= htmlspecialchars(get_site_config('kit_completo_badge', 'Impacto Total')) ?></span>
                    <img src="<?= $foto_completo ?>?v=<?= time() ?>" alt="Kit Completo con Morral Haven">
                    <span class="kit-zoom-hint" title="Clic para ver detalles completos y hacer zoom">
                        <?= haven_icon('search', '', 18) ?>
                    </span>
                </div>
                <div class="kit-content">
                    <h3 class="kit-title"><?= htmlspecialchars(get_site_config('kit_completo_titulo', 'Kit Haven Completo + Morral')) ?></h3>
                    <p class="kit-desc">
                        <?= htmlspecialchars(get_site_config('kit_completo_desc', 'Dotación escolar completa: morral institucional, libreta, termo reutilizable, útiles escolares y camiseta oficial para todo el ciclo.')) ?>
                    </p>
                    <div class="kit-footer" style="justify-content: flex-end;">
                        <a href="<?= BASE_URL ?>donaciones.php?kit=completo" class="btn btn-coral btn-sm btn-pulse" style="width: 100%; justify-content: center;">
                            <span>Apadrinar Kit Completo</span>
                            <?= haven_icon('heart', '', 14) ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================
     OPORTUNIDADES DESTACADAS (SIN EMOJIS)
     ======================================================================== -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag section-tag-purple">
                <?= haven_icon('graduation-cap', '', 16) ?>
                Conexión Real
            </span>
            <h2 class="section-title">Oportunidades & Becas Abiertas</h2>
            <p class="section-subtitle">
                Convocatorias de becas y convenios de formación técnica del SENA disponibles para nuestra comunidad.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.8rem;">
            <?php foreach ($oportunidades_destacadas as $op): ?>
                <div style="background: #FFFFFF; border-radius: 18px; padding: 2rem; border: 1px solid var(--haven-border); box-shadow: var(--shadow-sm); display: flex; flex-direction: column;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <span class="badge badge-purple"><?= htmlspecialchars($op['tipo']) ?></span>
                        <span style="font-size: 0.8rem; color: var(--haven-gray-light); font-weight: 600;">Cierre: <?= format_date_es($op['fecha_limite']) ?></span>
                    </div>
                    <h3 style="font-size: 1.25rem; margin-bottom: 0.6rem; color: var(--haven-dark);">
                        <?= htmlspecialchars($op['titulo']) ?>
                    </h3>
                    <div style="font-size: 0.85rem; color: var(--haven-teal); font-weight: 700; margin-bottom: 0.8rem; display: flex; align-items: center; gap: 0.4rem;">
                        <?= haven_icon('briefcase', '', 15) ?>
                        <span><?= htmlspecialchars($op['entidad_aliada']) ?></span>
                    </div>
                    <p style="font-size: 0.92rem; color: var(--haven-gray-text); margin-bottom: 1.5rem; flex-grow: 1;">
                        <?= htmlspecialchars($op['descripcion']) ?>
                    </p>
                    <a href="<?= BASE_URL ?>oportunidades.php" class="btn btn-outline-purple btn-sm" style="width: 100%;">
                        <span>Ver Requisitos & Postulación</span>
                        <?= haven_icon('arrow-right', '', 14) ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
