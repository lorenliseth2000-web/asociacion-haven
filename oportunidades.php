<?php
$page_title = 'Convocatorias Oficiales — Voluntariado, Mentores, Becas & Alianzas';
require_once __DIR__ . '/includes/header.php';

// Cargar oportunidades
$oportunidades = [];
if ($db_connected && $pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM oportunidades ORDER BY destacada DESC, id DESC");
        $oportunidades = $stmt->fetchAll();
    } catch (Exception $e) {}
}

if (empty($oportunidades)) {
    $oportunidades = [
        [
            'id' => 1,
            'titulo' => 'Mentores Comunitarios de Inglés & Bilingüismo Rural',
            'tipo' => 'Voluntariado & Mentoría',
            'entidad_aliada' => 'Asociación Haven - Campamento Móvil',
            'descripcion' => 'Facilita talleres conversacionales y dinámicas lúdicas para 30 niños de primaria y bachillerato en Chocó. Incluye alimentación completa en campo, dotación institucional oficial y certificado con folio QR.',
            'requisitos' => 'Mayor de 18 años, dominio conversacional de inglés (B1+ o superior), vocación comunitaria.',
            'enlace_postulacion' => 'voluntariado.php',
            'fecha_limite' => '2026-11-20',
            'cupos' => 6,
            'destacada' => 1
        ],
        [
            'id' => 2,
            'titulo' => 'Becas de Excelencia Territorial Chocó 2026',
            'tipo' => 'Beca',
            'entidad_aliada' => 'Ministerio de Educación & Alianza Haven',
            'descripcion' => 'Cobertura del 100% de matrícula universitaria y subsidio de sostenimiento mensual para jóvenes destacados del programa Campamento Haven.',
            'requisitos' => 'Estar cursando grado 11°, promedio superior a 4.0, compromiso de retribución comunitaria.',
            'enlace_postulacion' => 'https://haven.org/becas-territoriales',
            'fecha_limite' => '2026-11-30',
            'cupos' => 5,
            'destacada' => 1
        ],
        [
            'id' => 3,
            'titulo' => 'Facilitadores de Habilidades Digitales & Pensamiento Lógico (TIC)',
            'tipo' => 'Voluntariado & Mentoría',
            'entidad_aliada' => 'Asociación Haven - Haven Tech Rural',
            'descripcion' => 'Enseña ofimática, lógica y competencias digitales offline en instituciones rurales. Cobertura de alimentación, credencial institucional y certificado oficial.',
            'requisitos' => 'Conocimientos en informática, pedagogía o tecnología, empatía y compromiso.',
            'enlace_postulacion' => 'voluntariado.php',
            'fecha_limite' => '2026-12-05',
            'cupos' => 5,
            'destacada' => 1
        ],
        [
            'id' => 4,
            'titulo' => 'Técnico en Programación de Software & Bilingüismo',
            'tipo' => 'Convenio SENA',
            'entidad_aliada' => 'SENA Regional Chocó',
            'descripcion' => 'Formación de 18 meses con etapa productiva remunerada, reforzada con el plan pedagógico de inglés funcional de Haven.',
            'requisitos' => 'Haber aprobado 9° grado, ser parte de la red Haven o institución rural focalizada.',
            'enlace_postulacion' => 'https://oferta.senasofiaplus.edu.co',
            'fecha_limite' => '2026-12-15',
            'cupos' => 20,
            'destacada' => 1
        ],
        [
            'id' => 5,
            'titulo' => 'Voluntarios en Liderazgo Comunitario, Oratoria & Salud Emocional',
            'tipo' => 'Voluntariado & Mentoría',
            'entidad_aliada' => 'Asociación Haven - Semillas de Bienestar',
            'descripcion' => 'Acompañamiento a jóvenes rurales en expresión oral y habilidades socioemocionales. Incluye gastos cubiertos, uniforme institucional y certificación oficial.',
            'requisitos' => 'Psicólogos, trabajadores sociales, líderes juveniles o estudiantes de áreas sociales.',
            'enlace_postulacion' => 'voluntariado.php',
            'fecha_limite' => '2026-11-15',
            'cupos' => 4,
            'destacada' => 1
        ]
    ];
}
?>

<!-- Header -->
<section class="page-header-watermark" style="background: radial-gradient(circle at 50% 50%, rgba(0, 168, 157, 0.12) 0%, rgba(255, 255, 255, 0) 70%);">
    <div class="container container-sm">
        <span class="section-tag section-tag-teal notranslate" translate="no">
            <?= haven_icon('award', '', 16) ?>
            <?= htmlspecialchars(get_site_config('oportunidades_page_tag', 'Convocatorias Abiertas')) ?>
        </span>
        <h1 class="notranslate" translate="no" style="font-size: 3rem; margin-bottom: 1rem; color: var(--haven-dark);">
            <?= htmlspecialchars(get_site_config('oportunidades_page_titulo', 'Convocatorias y Oportunidades')) ?>
        </h1>
        <p style="font-size: 1.15rem; color: var(--haven-gray-text);">
            <?= get_site_config('oportunidades_page_desc', 'Explora las <strong class="notranslate" translate="no">convocatorias</strong> vigentes de la Asociación Haven: <strong>vacantes de voluntariado, mentores comunitarios, becas universitarias y convenios con el SENA</strong>. Utiliza los filtros a continuación para explorar por categoría:') ?>
        </p>

        <!-- Filtros Rápidos Dinámicos -->
        <div style="display: flex; gap: 0.6rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
            <button class="btn btn-outline-purple btn-sm filter-btn active notranslate" translate="no" data-filter="all">Todas las Convocatorias</button>
            <button class="btn btn-outline-purple btn-sm filter-btn notranslate" translate="no" data-filter="voluntariado">
                <?= haven_icon('users', '', 15) ?>
                <span>Vacantes de Voluntariado & Mentores</span>
            </button>
            <button class="btn btn-outline-purple btn-sm filter-btn" data-filter="beca">
                <?= haven_icon('award', '', 15) ?>
                <span>Becas Universitarias</span>
            </button>
            <button class="btn btn-outline-purple btn-sm filter-btn" data-filter="sena">
                <?= haven_icon('briefcase', '', 15) ?>
                <span>SENA & Formación Técnica</span>
            </button>
            <button class="btn btn-outline-purple btn-sm filter-btn" data-filter="liderazgo">
                <?= haven_icon('compass', '', 15) ?>
                <span>Liderazgo Juvenil</span>
            </button>
        </div>
    </div>
</section>

<!-- Listado de Oportunidades -->
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 2rem;">
            <?php foreach ($oportunidades as $op): ?>
                <div class="opportunity-card" data-category="<?= htmlspecialchars($op['tipo']) ?>" style="background: #FFFFFF; border-radius: 20px; padding: 2.2rem; border: 1.5px solid var(--haven-border); box-shadow: var(--shadow-sm); display: flex; flex-direction: column;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                        <span class="badge badge-teal" style="font-size: 0.82rem;"><?= htmlspecialchars($op['tipo']) ?></span>
                        <?php if (!empty($op['destacada'])): ?>
                            <span class="badge badge-yellow">Convocatoria Destacada</span>
                        <?php endif; ?>
                    </div>

                    <h3 style="font-size: 1.35rem; color: var(--haven-dark); margin-bottom: 0.5rem; line-height: 1.3;">
                        <?= htmlspecialchars($op['titulo']) ?>
                    </h3>

                    <div style="font-size: 0.88rem; color: var(--haven-purple); font-weight: 700; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.4rem;">
                        <?= haven_icon('briefcase', '', 15) ?>
                        <span><?= htmlspecialchars($op['entidad_aliada']) ?></span>
                    </div>

                    <p style="font-size: 0.92rem; color: var(--haven-gray-text); line-height: 1.6; margin-bottom: 1.25rem; flex-grow: 1;">
                        <?= htmlspecialchars($op['descripcion']) ?>
                    </p>

                    <div style="background: var(--haven-bg-alt); padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; font-size: 0.85rem; color: var(--haven-gray-text);">
                        <strong style="color: var(--haven-dark-light); display: block; margin-bottom: 0.25rem;">Requisitos Básicos:</strong>
                        <?= htmlspecialchars($op['requisitos']) ?>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.82rem; color: var(--haven-gray-light); margin-bottom: 1.5rem; padding-top: 0.75rem; border-top: 1px solid var(--haven-border);">
                        <span>Cierre: <strong><?= format_date_es($op['fecha_limite']) ?></strong></span>
                        <span>Cupos: <strong><?= $op['cupos'] ?? 'Limitados' ?></strong></span>
                    </div>

                    <?php if (!empty($op['enlace_postulacion'])): ?>
                        <a href="<?= htmlspecialchars($op['enlace_postulacion']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm" style="width: 100%; justify-content: center;">
                            <span>Postularse a esta Oportunidad</span>
                            <?= haven_icon('external-link', '', 14) ?>
                        </a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>contacto.php?asunto=Información sobre <?= urlencode($op['titulo']) ?>" class="btn btn-primary btn-sm" style="width: 100%; justify-content: center;">
                            <span>Solicitar Orientación de Haven</span>
                            <?= haven_icon('arrow-right', '', 14) ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Mensaje de estado cuando no hay resultados en el filtro -->
        <div id="noOpportunitiesMessage" style="display: none; text-align: center; padding: 3.5rem 1rem; background: var(--haven-bg-alt); border-radius: 18px; border: 1.5px dashed var(--haven-border); margin-top: 1.5rem;">
            <?= haven_icon('info', '', 36) ?>
            <h4 style="font-size: 1.25rem; color: var(--haven-dark); margin: 0.75rem 0 0.4rem;">No encontramos convocatorias en esta categoría</h4>
            <p style="color: var(--haven-gray-text); font-size: 0.95rem; max-width: 500px; margin: 0 auto 1.25rem;">
                Pronto abriremos nuevas vacantes. Puedes ver todas las convocatorias vigentes o contactarnos para orientarte.
            </p>
            <button type="button" class="btn btn-outline-purple btn-sm" onclick="document.querySelector('.filter-btn[data-filter=\'all\']').click();">
                Ver Todas las Convocatorias
            </button>
        </div>

        <!-- Banner para entidades aliadas -->
        <div style="background: linear-gradient(135deg, var(--haven-purple) 0%, var(--haven-teal) 100%); color: #FFFFFF; border-radius: 24px; padding: 3rem; margin-top: 5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 2rem;">
            <div style="max-width: 650px;">
                <h3 style="font-size: 1.8rem; color: #FFFFFF; margin-bottom: 0.6rem;">¿Representas a una universidad, empresa o el SENA?</h3>
                <p style="font-size: 1.05rem; color: rgba(255, 255, 255, 0.9);">
                    Vincula tus convocatorias de becas o empleo joven a la red de Asociación Haven y llega directamente a estudiantes talentosos del Chocó.
                </p>
            </div>
            <a href="<?= BASE_URL ?>contacto.php?tipo=alianza" class="btn btn-yellow btn-lg">
                <span>Publicar Convocatoria Aliada</span>
                <?= haven_icon('arrow-right', '', 18) ?>
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
