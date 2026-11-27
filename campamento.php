<?php
$page_title = 'Campamento Haven — Programa Insignia Móvil';
require_once __DIR__ . '/includes/header.php';
$stats = get_impact_stats();
?>

<!-- Hero Campamento Haven -->
<section style="position: relative; overflow: hidden; background: #2B1647; color: #FFFFFF; padding: 7rem 0 5.5rem 0;">
    <!-- Capa 1: Fotografía Institucional Campamento Haven -->
    <div style="position: absolute; inset: 0; background-image: url('<?= ASSETS_URL ?>images/foto-haven-principal.jpg?v=2'); background-position: center 30%; background-size: cover; opacity: 0.28; transform: scale(1.02);"></div>
    
    <!-- Capa 2: Degradado Institucional Haven -->
    <div style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(43, 22, 71, 0.95) 0%, rgba(67, 34, 120, 0.90) 50%, rgba(0, 168, 157, 0.85) 100%);"></div>

    <!-- Capa 3: Estampado Patrón con el Logo Haven (Seamless Pattern Wallpaper) -->
    <div style="position: absolute; inset: 0; background-image: url('<?= ASSETS_URL ?>images/estampado-haven-pattern.png?v=<?= time() ?>'); background-repeat: repeat; background-size: 160px 160px; opacity: 0.14; mix-blend-mode: overlay; pointer-events: none;"></div>

    <div class="container" style="position: relative; z-index: 2; max-width: 900px; text-align: center;">
        <!-- Logo Insignia Badge -->
        <div style="display: inline-flex; align-items: center; gap: 0.65rem; background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.25); padding: 0.45rem 1.2rem; border-radius: 999px; margin-bottom: 1.5rem; box-shadow: 0 4px 15px rgba(0,0,0,0.15);">
            <img src="<?= ASSETS_URL ?>images/logo-simbolo-haven-transparent.png" alt="Haven" style="width: 24px; height: 24px; object-fit: contain; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));">
            <span style="font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #FFFFFF;">
                <?= htmlspecialchars(get_site_config('campamento_badge', 'Programa Piloto Insignia • 12 Meses')) ?>
            </span>
        </div>

        <h1 style="font-size: clamp(2.4rem, 5vw, 3.6rem); font-weight: 900; margin-bottom: 1.25rem; color: #FFFFFF; line-height: 1.15; letter-spacing: -0.02em;">
            <?= htmlspecialchars(get_site_config('campamento_titulo', 'CAMPAMENTO HAVEN')) ?>
        </h1>
        <p style="font-size: clamp(1.05rem, 2vw, 1.25rem); color: rgba(255, 255, 255, 0.95); margin-bottom: 2.2rem; line-height: 1.65; max-width: 780px; margin-left: auto; margin-right: auto;">
            <?= htmlspecialchars(get_site_config('campamento_desc', 'Una experiencia educativa dinámica, contextualizada y multidisciplinaria que llega directamente a las instituciones rurales del Chocó para transformar proyectos de vida.')) ?>
        </p>

        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="#fases" class="btn btn-yellow btn-lg">
                <span>Ruta Pedagógica de 12 Meses</span>
                <?= haven_icon('arrow-right', '', 18) ?>
            </a>
            <a href="<?= BASE_URL ?>donaciones.php" class="btn btn-outline-white btn-lg">
                <span>Apadrinar a un Estudiante</span>
            </a>
        </div>
    </div>
</section>

<!-- Ficha Técnica del Proyecto (Sin Emojis) -->
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.8rem; margin-top: -3rem; position: relative; z-index: 10;">
            <div style="background: #FFFFFF; border-radius: 18px; padding: 2rem; box-shadow: var(--shadow-lg); border-top: 5px solid var(--haven-purple); text-align: center;">
                <div style="width: 50px; height: 50px; border-radius: 14px; background: var(--haven-purple-subtle); color: var(--haven-purple); display: flex; align-items: center; justify-content: center; margin: 0 auto 0.75rem auto;">
                    <?= haven_icon('clock', '', 24) ?>
                </div>
                <h4 style="font-size: 1.15rem; color: var(--haven-dark); margin-bottom: 0.4rem;">Duración</h4>
                <p style="font-size: 0.95rem; color: var(--haven-gray-text);">12 meses continuos de formación y acompañamiento en territorio.</p>
            </div>

            <div style="background: #FFFFFF; border-radius: 18px; padding: 2rem; box-shadow: var(--shadow-lg); border-top: 5px solid var(--haven-teal); text-align: center;">
                <div style="width: 50px; height: 50px; border-radius: 14px; background: var(--haven-teal-subtle); color: var(--haven-teal); display: flex; align-items: center; justify-content: center; margin: 0 auto 0.75rem auto;">
                    <?= haven_icon('users', '', 24) ?>
                </div>
                <h4 style="font-size: 1.15rem; color: var(--haven-dark); margin-bottom: 0.4rem;">Cohorte Piloto</h4>
                <p style="font-size: 0.95rem; color: var(--haven-gray-text);">30 participantes seleccionados: 15 de Primaria y 15 de Bachillerato.</p>
            </div>

            <div style="background: #FFFFFF; border-radius: 18px; padding: 2rem; box-shadow: var(--shadow-lg); border-top: 5px solid var(--haven-coral); text-align: center;">
                <div style="width: 50px; height: 50px; border-radius: 14px; background: var(--haven-coral-subtle); color: var(--haven-coral); display: flex; align-items: center; justify-content: center; margin: 0 auto 0.75rem auto;">
                    <?= haven_icon('truck', '', 24) ?>
                </div>
                <h4 style="font-size: 1.15rem; color: var(--haven-dark); margin-bottom: 0.4rem;">Metodología Móvil</h4>
                <p style="font-size: 0.95rem; color: var(--haven-gray-text);">Nos trasladamos directamente a las comunidades y sedes rurales.</p>
            </div>

            <div style="background: #FFFFFF; border-radius: 18px; padding: 2rem; box-shadow: var(--shadow-lg); border-top: 5px solid var(--haven-yellow); text-align: center;">
                <div style="width: 50px; height: 50px; border-radius: 14px; background: var(--haven-yellow-subtle); color: #B7791F; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.75rem auto;">
                    <?= haven_icon('shirt', '', 24) ?>
                </div>
                <h4 style="font-size: 1.15rem; color: var(--haven-dark); margin-bottom: 0.4rem;">Kit de Identidad</h4>
                <p style="font-size: 0.95rem; color: var(--haven-gray-text);">Dotación de termo reutilizable, libreta, útiles y camiseta oficial.</p>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================
     MÉTRICAS ESPECÍFICAS DE IMPACTO: PILOTO CAMPAMENTO HAVEN (12 MESES)
     ======================================================================== -->
<section class="stats-bar">
    <div class="container">
        <div style="text-align: center; margin-bottom: 2rem;">
            <span style="background: rgba(20, 190, 189, 0.12); color: var(--haven-teal); padding: 0.35rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; display: inline-flex; align-items: center; gap: 0.4rem; border: 1px solid rgba(20, 190, 189, 0.3);">
                <?= haven_icon('award', '', 14) ?> Indicadores del Piloto 12M
            </span>
            <h3 style="font-size: 1.65rem; color: var(--haven-purple); font-weight: 800; margin-top: 0.6rem; letter-spacing: -0.01em;">Alcance y Dedicación en Campo</h3>
        </div>
        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-number stat-counter" data-target="<?= $stats['participantes'] ?>"><?= $stats['participantes'] ?></div>
                <div class="stat-label">Niños y Jóvenes Atendidos</div>
                <div class="stat-subtext">15 Primaria &bull; 15 Bachillerato</div>
            </div>

            <div class="stat-box">
                <div class="stat-number stat-counter" data-target="<?= $stats['comunidades'] ?>" data-suffix="+"><?= $stats['comunidades'] ?>+</div>
                <div class="stat-label">Comunidades Rurales</div>
                <div class="stat-subtext">Ruta pedagógica móvil en Chocó</div>
            </div>

            <div class="stat-box">
                <div class="stat-number stat-counter" data-target="<?= $stats['horas'] ?>" data-suffix="h"><?= $stats['horas'] ?>h</div>
                <div class="stat-label">Horas de Formación Práctica</div>
                <div class="stat-subtext">Inglés, TIC, oratoria y proyecto de vida</div>
            </div>

            <div class="stat-box">
                <div class="stat-number stat-counter" data-target="3" data-suffix=" Sedes">3 Sedes</div>
                <div class="stat-label">Colegios Focalizados</div>
                <div class="stat-subtext">Quibdó, Tadó y Condoto</div>
            </div>
        </div>
    </div>
</section>

<!-- Fases de Implementación (Sin Emojis) -->
<section class="section section-light" id="fases">
    <div class="container">
        <div class="section-header">
            <span class="section-tag section-tag-purple">
                <?= haven_icon('calendar', '', 16) ?>
                Cronograma Pedagógico
            </span>
            <h2 class="section-title">La Ruta de 12 Meses en Comunidad</h2>
            <p class="section-subtitle">
                Estructurado para garantizar diagnóstico, medición de línea base, avance progresivo y certificación oficial.
            </p>
        </div>

        <div style="display: flex; flex-direction: column; gap: 1.8rem; max-width: 900px; margin: 0 auto;">
            <div style="background: #FFFFFF; border-radius: 16px; padding: 1.8rem 2.2rem; border-left: 6px solid var(--haven-purple); box-shadow: var(--shadow-sm); display: flex; gap: 1.5rem; align-items: flex-start;">
                <div style="font-family: var(--font-heading); font-size: 2rem; font-weight: 800; color: var(--haven-purple); min-width: 50px;">01</div>
                <div>
                    <h3 style="font-size: 1.25rem; color: var(--haven-dark); margin-bottom: 0.35rem;">Fase de Inicio: Diagnóstico & Línea Base</h3>
                    <p style="font-size: 0.92rem; color: var(--haven-gray-text);">Acuerdo con la institución educativa, caracterización sociodemográfica de los 30 estudiantes, evaluación diagnóstica de competencias comunicativas en inglés y entrega del Kit Haven de Oportunidades.</p>
                </div>
            </div>

            <div style="background: #FFFFFF; border-radius: 16px; padding: 1.8rem 2.2rem; border-left: 6px solid var(--haven-teal); box-shadow: var(--shadow-sm); display: flex; gap: 1.5rem; align-items: flex-start;">
                <div style="font-family: var(--font-heading); font-size: 2rem; font-weight: 800; color: var(--haven-teal); min-width: 50px;">02</div>
                <div>
                    <h3 style="font-size: 1.25rem; color: var(--haven-dark); margin-bottom: 0.35rem;">Fase de Desarrollo: Formación Continua & Talleres Prácticos</h3>
                    <p style="font-size: 0.92rem; color: var(--haven-gray-text);">Jornadas intensivas de inglés conversacional cotidiano, oratoria, herramientas TIC offline, pensamiento crítico, educación financiera y sesiones de bienestar socioemocional.</p>
                </div>
            </div>

            <div style="background: #FFFFFF; border-radius: 16px; padding: 1.8rem 2.2rem; border-left: 6px solid var(--haven-coral); box-shadow: var(--shadow-sm); display: flex; gap: 1.5rem; align-items: flex-start;">
                <div style="font-family: var(--font-heading); font-size: 2rem; font-weight: 800; color: var(--haven-coral); min-width: 50px;">03</div>
                <div>
                    <h3 style="font-size: 1.25rem; color: var(--haven-dark); margin-bottom: 0.35rem;">Fase de Seguimiento: Medición Periódica & Portafolio</h3>
                    <p style="font-size: 0.92rem; color: var(--haven-gray-text);">Monitoreo de asistencia y permanencia, retroalimentación personalizada de avances, consolidación del portafolio personal de logros y talleres vocacionales según intereses.</p>
                </div>
            </div>

            <div style="background: #FFFFFF; border-radius: 16px; padding: 1.8rem 2.2rem; border-left: 6px solid var(--haven-yellow); box-shadow: var(--shadow-sm); display: flex; gap: 1.5rem; align-items: flex-start;">
                <div style="font-family: var(--font-heading); font-size: 2rem; font-weight: 800; color: var(--haven-yellow); min-width: 50px;">04</div>
                <div>
                    <h3 style="font-size: 1.25rem; color: var(--haven-dark); margin-bottom: 0.35rem;">Fase de Cierre: Certificación Oficial & Memoria Audiovisual</h3>
                    <p style="font-size: 0.92rem; color: var(--haven-gray-text);">Evaluación final comparativa, clausura comunitaria, entrega de certificados oficiales con código de verificación QR y presentación de la muestra de resultados a aliados.</p>
                </div>
            </div>

            <div style="background: #FFFFFF; border-radius: 16px; padding: 1.8rem 2.2rem; border-left: 6px solid var(--haven-dark-light); box-shadow: var(--shadow-sm); display: flex; gap: 1.5rem; align-items: flex-start;">
                <div style="font-family: var(--font-heading); font-size: 2rem; font-weight: 800; color: var(--haven-dark-light); min-width: 50px;">05</div>
                <div>
                    <h3 style="font-size: 1.25rem; color: var(--haven-dark); margin-bottom: 0.35rem;">Fase de Continuidad: Red de Conexión & Oportunidades</h3>
                    <p style="font-size: 0.92rem; color: var(--haven-gray-text);">Vinculación activa de los graduados a convocatorias del SENA, becas universitarias, ofertas laborales juveniles y la red de futuros mentores comunitarios de Haven.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dos Grupos Diferenciados: Primaria y Bachillerato (Sin Emojis) -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag section-tag-teal">
                <?= haven_icon('users', '', 16) ?>
                Población Beneficiaria
            </span>
            <h2 class="section-title">Estrategia Adaptada por Ciclo Educativo</h2>
            <p class="section-subtitle">
                30 niños y jóvenes organizados en dos cohortes con metas pedagógicas y vocacionales contextualizadas.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem;">
            <!-- Primaria -->
            <div style="background: #FFFFFF; border-radius: 20px; padding: 2.5rem; border: 1.5px solid var(--haven-border); box-shadow: var(--shadow-md);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                    <span class="badge badge-purple" style="font-size: 0.9rem; padding: 0.4rem 1rem;">15 Participantes</span>
                    <span style="font-size: 0.85rem; font-weight: 700; color: var(--haven-purple);">Básica Primaria</span>
                </div>
                <h3 style="font-size: 1.6rem; color: var(--haven-purple); margin-bottom: 0.75rem;">Educación Básica Primaria</h3>
                <p style="font-size: 0.95rem; color: var(--haven-gray-text); margin-bottom: 1.5rem;">
                    Enfoque lúdico vivencial: juegos de roles, dramatizaciones, canciones en inglés, narración oral tradicional de Chocó y despertar de la curiosidad científica.
                </p>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.6rem; font-size: 0.9rem; color: var(--haven-dark-light);">
                    <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-purple', 14) ?> Inglés introductorio basado en rutinas y juegos</li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-purple', 14) ?> Expresión oral sin inhibiciones ni temor</li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-purple', 14) ?> Descubrimiento de talentos e intereses personales</li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-purple', 14) ?> Hábitos de estudio y lectura compartida</li>
                </ul>
            </div>

            <!-- Bachillerato -->
            <div style="background: #FFFFFF; border-radius: 20px; padding: 2.5rem; border: 1.5px solid var(--haven-border); box-shadow: var(--shadow-md);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                    <span class="badge badge-coral" style="font-size: 0.9rem; padding: 0.4rem 1rem;">15 Participantes</span>
                    <span style="font-size: 0.85rem; font-weight: 700; color: var(--haven-coral);">Educación Media</span>
                </div>
                <h3 style="font-size: 1.6rem; color: var(--haven-coral); margin-bottom: 0.75rem;">Educación Media / Bachillerato</h3>
                <p style="font-size: 0.95rem; color: var(--haven-gray-text); margin-bottom: 1.5rem;">
                    Enfoque de proyecto de vida y oportunidades: inglés funcional avanzado, oratoria argumentativa, habilidades digitales y puente hacia educación superior o técnica.
                </p>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.6rem; font-size: 0.9rem; color: var(--haven-dark-light);">
                    <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-coral', 14) ?> Preparación para becas y pruebas de estado</li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-coral', 14) ?> Conexión con programas del SENA y universidades</li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-coral', 14) ?> Educación financiera y emprendimiento práctico</li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-coral', 14) ?> Liderazgo juvenil y mentoría a niños menores</li>
                </ul>
            </div>
        </div>

        <div style="text-align: center; margin-top: 3.5rem;">
            <a href="<?= BASE_URL ?>donaciones.php" class="btn btn-coral btn-lg btn-pulse">
                <span>Apadrinar a uno de los 30 Jóvenes del Piloto</span>
                <?= haven_icon('arrow-right', '', 18) ?>
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
