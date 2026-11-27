<?php
$page_title = 'Nosotros — Conoce Asociación Haven';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Cabecera de Página -->
<section class="page-header-watermark" style="background: radial-gradient(circle at 80% 20%, rgba(0, 168, 157, 0.12) 0%, rgba(255, 255, 255, 0) 50%), radial-gradient(circle at 20% 80%, rgba(91, 35, 131, 0.1) 0%, rgba(255, 255, 255, 0) 50%);">
    <div class="container container-sm">
        <span class="section-tag section-tag-purple">
            <?= haven_icon('globe', '', 16) ?>
            <?= htmlspecialchars(get_site_config('nosotros_tag', 'Identidad Institucional')) ?>
        </span>
        <h1 style="font-size: 3rem; margin-bottom: 1rem; color: var(--haven-dark);">
            <?= get_site_config('nosotros_titulo', 'Quiénes Somos en <span style="color: var(--haven-purple);">Asociación Haven</span>') ?>
        </h1>
        <p style="font-size: 1.2rem; color: var(--haven-gray-text); line-height: 1.6;">
            “<?= htmlspecialchars(get_site_config('lema_principal', SITE_TAGLINE)) ?>”
        </p>
    </div>
</section>

<!-- Sección 1: Propósito y Origen -->
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div>
                <span class="section-tag section-tag-teal">
                    <?= haven_icon('shield', '', 16) ?>
                    <?= htmlspecialchars(get_site_config('nosotros_mision_tag', 'Nuestra Misión')) ?>
                </span>
                <h2 class="section-title" style="font-size: 2.2rem; margin-bottom: 1.2rem;">
                    <?= htmlspecialchars(get_site_config('nosotros_mision_titulo', 'Ampliando horizontes en comunidades con barreras geográficas y de conectividad')) ?>
                </h2>
                <p style="font-size: 1.05rem; color: var(--haven-gray-text); margin-bottom: 1.25rem;">
                    <?= get_site_config('nosotros_mision_p1', '<strong>Asociación Haven</strong> es una organización social orientada a ampliar el acceso a educación, desarrollo personal y oportunidades para niños, adolescentes y jóvenes, especialmente en comunidades rurales del departamento del Chocó y regiones colombianas con acceso limitado a herramientas de crecimiento.') ?>
                </p>
                <p style="font-size: 1.02rem; color: var(--haven-gray-text); margin-bottom: 1.8rem;">
                    <?= get_site_config('nosotros_mision_p2', 'En muchas comunidades, la distancia, la baja conectividad y la escasez de referentes profesionales reducen las opciones que los jóvenes perciben para soñar y planear su futuro. <strong>Haven no pretende decirle al estudiante qué debe hacer con su vida</strong>, sino permitirle conocer más caminos y desarrollar capacidades para elegirlos con autonomía.') ?>
                </p>

                <div style="display: flex; gap: 1rem;">
                    <a href="<?= BASE_URL ?>programas.php" class="btn btn-primary">
                        <span>Ver Portafolio de Programas</span>
                        <?= haven_icon('arrow-right', '', 16) ?>
                    </a>
                    <a href="<?= BASE_URL ?>voluntariado.php" class="btn btn-outline-purple">
                        <span>Sumarse a la Red de Mentores</span>
                    </a>
                </div>
            </div>

            <div style="position: relative;">
                <div style="background: #FFFFFF; border-radius: var(--radius-xl); padding: 2.5rem; box-shadow: var(--shadow-xl); border: 1px solid rgba(91, 35, 131, 0.12);">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                        <img src="<?= ASSETS_URL ?>images/logo-haven.png" alt="Logo Haven" style="height: 60px; width: auto;">
                        <div>
                            <h4 style="font-size: 1.2rem; color: var(--haven-purple); margin: 0;">Principio Inquebrantable</h4>
                            <span style="font-size: 0.85rem; color: var(--haven-teal); font-weight: 700;">Educación con Sentido Territorial</span>
                        </div>
                    </div>

                    <div style="background: var(--haven-bg-alt); padding: 1.25rem; border-radius: 14px; margin-bottom: 1rem; border-left: 4px solid var(--haven-coral);">
                        <strong style="color: var(--haven-dark);">Herramientas &rarr; Capacidades</strong>
                        <p style="font-size: 0.88rem; color: var(--haven-gray-text); margin-top: 4px;">Formación rigurosa en inglés cotidiano, habilidades digitales, oratoria, lectura crítica y finanzas personales.</p>
                    </div>

                    <div style="background: var(--haven-bg-alt); padding: 1.25rem; border-radius: 14px; margin-bottom: 1rem; border-left: 4px solid var(--haven-teal);">
                        <strong style="color: var(--haven-dark);">Oportunidades Reales</strong>
                        <p style="font-size: 0.88rem; color: var(--haven-gray-text); margin-top: 4px;">Construcción de alianzas con SENA, universidades, becas estatales y programas de empleabilidad juvenil.</p>
                    </div>

                    <div style="background: var(--haven-bg-alt); padding: 1.25rem; border-radius: 14px; border-left: 4px solid var(--haven-yellow);">
                        <strong style="color: var(--haven-dark);">Continuidad y Multiplicación</strong>
                        <p style="font-size: 0.88rem; color: var(--haven-gray-text); margin-top: 4px;">De beneficiario a estudiante, a profesional y a futuro mentor de nuevos niños de su misma comunidad.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sección 2: Valores y Pilares de Trabajo (Sin Emojis) -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <span class="section-tag section-tag-coral">
                <?= haven_icon('award', '', 16) ?>
                Nuestros Valores
            </span>
            <h2 class="section-title">Pilares que guían cada jornada de Haven</h2>
            <p class="section-subtitle">
                Principios humanos y metodológicos que aseguran una intervención respetuosa, efectiva y transformadora.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.8rem;">
            <div style="background: #FFFFFF; border-radius: 18px; padding: 2.2rem; box-shadow: var(--shadow-sm); border: 1px solid var(--haven-border);">
                <div style="width: 50px; height: 50px; border-radius: 14px; background: var(--haven-purple-subtle); color: var(--haven-purple); display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <?= haven_icon('compass', '', 24) ?>
                </div>
                <h3 style="font-size: 1.25rem; color: var(--haven-dark); margin-bottom: 0.6rem;">Agencia Personal</h3>
                <p style="font-size: 0.92rem; color: var(--haven-gray-text);">
                    Creemos en la capacidad innata de cada niño y joven de tomar sus propias decisiones, reconociendo su valor y diseñando su propio proyecto de vida.
                </p>
            </div>

            <div style="background: #FFFFFF; border-radius: 18px; padding: 2.2rem; box-shadow: var(--shadow-sm); border: 1px solid var(--haven-border);">
                <div style="width: 50px; height: 50px; border-radius: 14px; background: var(--haven-teal-subtle); color: var(--haven-teal); display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <?= haven_icon('map-pin', '', 24) ?>
                </div>
                <h3 style="font-size: 1.25rem; color: var(--haven-dark); margin-bottom: 0.6rem;">Respeto Territorial</h3>
                <p style="font-size: 0.92rem; color: var(--haven-gray-text);">
                    La música, la cultura afro e indígena, el territorio y los saberes ancestrales de Chocó se integran como recursos pedagógicos vivos.
                </p>
            </div>

            <div style="background: #FFFFFF; border-radius: 18px; padding: 2.2rem; box-shadow: var(--shadow-sm); border: 1px solid var(--haven-border);">
                <div style="width: 50px; height: 50px; border-radius: 14px; background: var(--haven-coral-subtle); color: var(--haven-coral); display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <?= haven_icon('users', '', 24) ?>
                </div>
                <h3 style="font-size: 1.25rem; color: var(--haven-dark); margin-bottom: 0.6rem;">Compromiso con la Continuidad</h3>
                <p style="font-size: 0.92rem; color: var(--haven-gray-text);">
                    No hacemos visitas aisladas; dejamos materiales, cuadernos, herramientas offline y vinculamos a los estudiantes con becas posteriores.
                </p>
            </div>

            <div style="background: #FFFFFF; border-radius: 18px; padding: 2.2rem; box-shadow: var(--shadow-sm); border: 1px solid var(--haven-border);">
                <div style="width: 50px; height: 50px; border-radius: 14px; background: var(--haven-yellow-subtle); color: #B7791F; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <?= haven_icon('award', '', 24) ?>
                </div>
                <h3 style="font-size: 1.25rem; color: var(--haven-dark); margin-bottom: 0.6rem;">Excelencia y Dignidad</h3>
                <p style="font-size: 0.92rem; color: var(--haven-gray-text);">
                    Cada material didáctico, cada kit y cada clase se entregan con los más altos estándares pedagógicos y diseño profesional.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================
     SECCIÓN 3: COLORIMETRÍA INSTITUCIONAL & PSICOLOGÍA DEL COLOR
     ======================================================================== -->
<section class="section" style="background: #FFFFFF;">
    <div class="container">
        <div class="section-header">
            <span class="section-tag section-tag-purple">
                <?= haven_icon('sun', '', 16) ?>
                Identidad Visual & Colorimetría
            </span>
            <h2 class="section-title">El Significado detrás de Nuestros Colores</h2>
            <p class="section-subtitle">
                Cada tono en el logotipo de la Asociación Haven fue seleccionado con una intención psicológica y social clara: inspirar esperanza, conexión y oportunidades tangibles.
            </p>
        </div>

        <div class="colorimetry-wrapper">
            <div class="colorimetry-grid">
                
                <!-- Rueda Cromática Interactiva con Segmentos SVG y Logo Central -->
                <div style="text-align: center;">
                    <div class="color-wheel-container">
                        <!-- Anillo SVG dividido exactamente en 4 arcos interactivos de 90 grados -->
                        <svg class="color-wheel-svg" viewBox="0 0 340 340">
                            <!-- Sector Púrpura (Arriba-Derecha: 0 a 90 deg / -90 a 0 deg) -->
                            <path class="wheel-sector sector-purple" data-color="purple"
                                  d="M 170 170 L 170 15 A 155 155 0 0 1 325 170 Z"
                                  fill="#432278" />
                            <!-- Sector Turquesa (Abajo-Derecha: 90 a 180 deg) -->
                            <path class="wheel-sector sector-teal" data-color="teal"
                                  d="M 170 170 L 325 170 A 155 155 0 0 1 170 325 Z"
                                  fill="#14BEBD" />
                            <!-- Sector Amarillo (Abajo-Izquierda: 180 a 270 deg) -->
                            <path class="wheel-sector sector-yellow" data-color="yellow"
                                  d="M 170 170 L 170 325 A 155 155 0 0 1 15 170 Z"
                                  fill="#FFBB36" />
                            <!-- Sector Coral (Arriba-Izquierda: 270 a 360 deg) -->
                            <path class="wheel-sector sector-coral" data-color="coral"
                                  d="M 170 170 L 15 170 A 155 155 0 0 1 170 15 Z"
                                  fill="#EB4932" />
                        </svg>

                        <!-- Centro con Logo Haven -->
                        <div class="color-wheel-center">
                            <img src="<?= ASSETS_URL ?>images/logo-haven-transparent.png" alt="Logo Asociación Haven" class="color-wheel-logo">
                            <span class="color-wheel-tag">Asociación Haven</span>
                            <span style="font-size: 0.7rem; color: var(--haven-gray-light); margin-top: 2px;">Identidad Oficial</span>
                        </div>
                    </div>
                    <p style="font-size: 0.85rem; color: var(--haven-gray-light); margin-top: 1.5rem; max-width: 320px; margin-left: auto; margin-right: auto; line-height: 1.5;">
                        Pasa el cursor por cada color de la rueda o por las tarjetas para iluminar su significado correspondiente.
                    </p>
                </div>

                <!-- Tarjetas Detalladas con Paleta, Palabras Clave y Psicología -->
                <div class="color-cards-grid">
                    
                    <!-- Morado / Púrpura -->
                    <div class="color-meaning-card card-color-purple" data-color="purple">
                        <div class="color-header-row">
                            <div class="color-badge-pill" style="color: #432278;">
                                <span class="color-dot-indicator" style="background: #432278;"></span>
                                <span>Púrpura Inspiración</span>
                            </div>
                            <span class="color-hex-tag">#432278</span>
                        </div>
                        <ul class="color-keyword-list">
                            <li class="color-keyword-item badge-kw-purple"><?= haven_icon('compass', '', 12) ?> Sabiduría</li>
                            <li class="color-keyword-item badge-kw-purple"><?= haven_icon('eye', '', 12) ?> Visión de Futuro</li>
                            <li class="color-keyword-item badge-kw-purple"><?= haven_icon('award', '', 12) ?> Dignidad</li>
                        </ul>
                        <p class="color-desc-text">
                            Simboliza la profundidad del pensamiento reflexivo, la elevación de las aspiraciones juveniles y el compromiso ético e institucional con cada comunidad atendida.
                        </p>
                    </div>

                    <!-- Turquesa / Teal -->
                    <div class="color-meaning-card card-color-teal" data-color="teal">
                        <div class="color-header-row">
                            <div class="color-badge-pill" style="color: #14BEBD;">
                                <span class="color-dot-indicator" style="background: #14BEBD;"></span>
                                <span>Turquesa Conexión</span>
                            </div>
                            <span class="color-hex-tag">#14BEBD</span>
                        </div>
                        <ul class="color-keyword-list">
                            <li class="color-keyword-item badge-kw-teal"><?= haven_icon('cpu', '', 12) ?> Innovación</li>
                            <li class="color-keyword-item badge-kw-teal"><?= haven_icon('map-pin', '', 12) ?> Aguas del Chocó</li>
                            <li class="color-keyword-item badge-kw-teal"><?= haven_icon('shield', '', 12) ?> Confianza</li>
                        </ul>
                        <p class="color-desc-text">
                            Evoca la riqueza hídrica de los ríos chocoanos, la serenidad en los procesos de aprendizaje y la conexión digital y global que construimos para los estudiantes rurales.
                        </p>
                    </div>

                    <!-- Amarillo Sol / Yellow -->
                    <div class="color-meaning-card card-color-yellow" data-color="yellow">
                        <div class="color-header-row">
                            <div class="color-badge-pill" style="color: #D97706;">
                                <span class="color-dot-indicator" style="background: #FFBB36;"></span>
                                <span>Amarillo Oportunidad</span>
                            </div>
                            <span class="color-hex-tag">#FFBB36</span>
                        </div>
                        <ul class="color-keyword-list">
                            <li class="color-keyword-item badge-kw-yellow"><?= haven_icon('sun', '', 12) ?> Optimismo</li>
                            <li class="color-keyword-item badge-kw-yellow"><?= haven_icon('smile', '', 12) ?> Alegría</li>
                            <li class="color-keyword-item badge-kw-yellow"><?= haven_icon('zap', '', 12) ?> Energía Creadora</li>
                        </ul>
                        <p class="color-desc-text">
                            Representa la calidez del pueblo pacífico, el despertar del talento infantil y la luz que enciende cada nueva oportunidad formativa en los caminos de la vida.
                        </p>
                    </div>

                    <!-- Coral / Rojo Energético -->
                    <div class="color-meaning-card card-color-coral" data-color="coral">
                        <div class="color-header-row">
                            <div class="color-badge-pill" style="color: #EB4932;">
                                <span class="color-dot-indicator" style="background: #EB4932;"></span>
                                <span>Coral Determinación</span>
                            </div>
                            <span class="color-hex-tag">#EB4932</span>
                        </div>
                        <ul class="color-keyword-list">
                            <li class="color-keyword-item badge-kw-coral"><?= haven_icon('heart', '', 12) ?> Pasión Social</li>
                            <li class="color-keyword-item badge-kw-coral"><?= haven_icon('check-circle', '', 12) ?> Valentía</li>
                            <li class="color-keyword-item badge-kw-coral"><?= haven_icon('arrow-right', '', 12) ?> Acción Directa</li>
                        </ul>
                        <p class="color-desc-text">
                            Manifiesta la fuerza del corazón, la vitalidad juvenil y el impulso decidido para superar barreras territoriales llevando educación con dignidad y amor.
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

