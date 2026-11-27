<?php
$page_title = 'Programas Institucionales — Asociación Haven';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Header de Sección -->
<section class="page-header-watermark" style="background: radial-gradient(circle at 15% 20%, rgba(91, 35, 131, 0.12) 0%, rgba(255, 255, 255, 0) 60%), radial-gradient(circle at 85% 80%, rgba(0, 168, 157, 0.12) 0%, rgba(255, 255, 255, 0) 60%);">
    <div class="container container-sm">
        <span class="section-tag section-tag-purple">
            <?= haven_icon('layers', '', 16) ?>
            <?= htmlspecialchars(get_site_config('programas_page_tag', 'Líneas de Acción Estratégica')) ?>
        </span>
        <h1 style="font-size: 3.2rem; margin-bottom: 1.2rem; color: var(--haven-dark); font-weight: 800;">
            <?= get_site_config('programas_page_titulo', 'Programas de la <span style="color: var(--haven-purple);">Asociación Haven</span>') ?>
        </h1>
        <p style="font-size: 1.2rem; color: var(--haven-gray-text); line-height: 1.65;">
            <?= htmlspecialchars(get_site_config('programas_page_desc', 'Diseñamos e implementamos programas multidisciplinarios para derribar barreras geográficas y de conectividad en el Chocó y el territorio rural colombiano.')) ?>
        </p>
    </div>
</section>

<!-- Catálogo de Programas con Beneficios y Requisitos -->
<section class="section">
    <div class="container">

        <div style="display: flex; flex-direction: column; gap: 3.5rem;">

            <!-- 1. Campamento Haven (Piloto Insignia) -->
            <div class="program-card" style="border-left: 6px solid var(--haven-purple);" id="campamento">
                <div class="program-meta">
                    <span class="badge badge-purple" style="font-size: 0.85rem; padding: 0.45rem 1rem;">
                        <?= haven_icon('award', '', 14) ?> Programa Piloto Insignia (12 Meses)
                    </span>
                    <span style="font-size: 0.85rem; font-weight: 700; color: #16A34A; display: inline-flex; align-items: center; gap: 0.35rem;">
                        <?= haven_icon('check-circle', '', 16) ?> En Ejecución (30 Jóvenes)
                    </span>
                </div>

                <h2 class="program-title" style="font-size: 2rem; color: var(--haven-purple);">
                    Campamento Haven: Educación Móvil & Conexión con Oportunidades
                </h2>

                <p class="program-desc" style="font-size: 1.05rem;">
                    Una experiencia formativa móvil que llega directamente a las instituciones educativas rurales. Integra el aprendizaje del inglés funcional con oratoria, proyecto de vida, pensamiento crítico y dotación del kit escolar para transformar los horizontes de la niñez y juventud rural.
                </p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin: 1.5rem 0;">
                    <!-- Beneficios -->
                    <div style="background: var(--haven-bg-alt); padding: 1.8rem; border-radius: 16px; border: 1px solid var(--haven-border);">
                        <h4 style="font-size: 1.05rem; color: var(--haven-dark); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                            <?= haven_icon('sparkles', '', 18) ?> Beneficios para los Participantes:
                        </h4>
                        <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.92rem; color: var(--haven-gray-text);">
                            <li style="display: flex; align-items: flex-start; gap: 0.6rem;">
                                <?= haven_icon('check', 'haven-teal', 16) ?>
                                <span><strong>Dotación del Kit Haven:</strong> Termo ecológico, libreta de metas, útiles y suéter oficial.</span>
                            </li>
                            <li style="display: flex; align-items: flex-start; gap: 0.6rem;">
                                <?= haven_icon('check', 'haven-teal', 16) ?>
                                <span><strong>Inglés funcional y práctico:</strong> Comunicación cotidiana sin barreras ni métodos memorísticos.</span>
                            </li>
                            <li style="display: flex; align-items: flex-start; gap: 0.6rem;">
                                <?= haven_icon('check', 'haven-teal', 16) ?>
                                <span><strong>Certificación oficial con QR:</strong> Aval de 180 horas formativas avaladas por la Asociación Haven.</span>
                            </li>
                            <li style="display: flex; align-items: flex-start; gap: 0.6rem;">
                                <?= haven_icon('check', 'haven-teal', 16) ?>
                                <span><strong>Puente a becas y SENA:</strong> Acompañamiento directo para ingreso a formación técnica y superior.</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Requisitos -->
                    <div style="background: var(--haven-bg-alt); padding: 1.8rem; border-radius: 16px; border: 1px solid var(--haven-border);">
                        <h4 style="font-size: 1.05rem; color: var(--haven-dark); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                            <?= haven_icon('shield', '', 18) ?> Requisitos de Admisión:
                        </h4>
                        <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.92rem; color: var(--haven-gray-text);">
                            <li style="display: flex; align-items: flex-start; gap: 0.6rem;">
                                <?= haven_icon('check', 'haven-purple', 16) ?>
                                <span>Estar matriculado en una de las instituciones educativas rurales focalizadas.</span>
                            </li>
                            <li style="display: flex; align-items: flex-start; gap: 0.6rem;">
                                <?= haven_icon('check', 'haven-purple', 16) ?>
                                <span>Pertenecer a los ciclos de Básica Primaria (4°-5°) o Educación Media (9°-11°).</span>
                            </li>
                            <li style="display: flex; align-items: flex-start; gap: 0.6rem;">
                                <?= haven_icon('check', 'haven-purple', 16) ?>
                                <span>Compromiso de permanencia activa y asistencia mínima del 85% durante los 12 meses.</span>
                            </li>
                            <li style="display: flex; align-items: flex-start; gap: 0.6rem;">
                                <?= haven_icon('check', 'haven-purple', 16) ?>
                                <span>Consentimiento informado firmado por padres o acudientes legales.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Integración Completa: Ruta Pedagógica de 12 Meses & Fases -->
                <div style="background: #FFFFFF; border-radius: 16px; border: 1.5px solid var(--haven-border); padding: 1.8rem; margin-top: 1rem;">
                    <h4 style="font-size: 1.15rem; color: var(--haven-purple); font-weight: 800; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
                        <?= haven_icon('calendar', '', 18) ?> Ruta Pedagógica de 12 Meses en Comunidad:
                    </h4>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                        <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 12px; border-left: 4px solid var(--haven-purple);">
                            <strong style="color: var(--haven-purple); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">01. Diagnóstico & Línea Base</strong>
                            <p style="font-size: 0.82rem; color: var(--haven-gray-text); margin: 0;">Caracterización de los 30 estudiantes y entrega del Kit Haven de Oportunidades.</p>
                        </div>
                        <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 12px; border-left: 4px solid var(--haven-teal);">
                            <strong style="color: var(--haven-teal); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">02. Formación Continua</strong>
                            <p style="font-size: 0.82rem; color: var(--haven-gray-text); margin: 0;">Inglés conversacional cotidiano, oratoria, alfabetización digital y proyecto de vida.</p>
                        </div>
                        <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 12px; border-left: 4px solid var(--haven-coral);">
                            <strong style="color: var(--haven-coral); font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">03. Seguimiento & Portafolio</strong>
                            <p style="font-size: 0.82rem; color: var(--haven-gray-text); margin: 0;">Monitoreo de permanencia, consolidación de bitácoras de metas y tutorías personalizadas.</p>
                        </div>
                        <div style="background: var(--haven-bg-alt); padding: 1.2rem; border-radius: 12px; border-left: 4px solid #D97706;">
                            <strong style="color: #D97706; font-size: 0.85rem; display: block; margin-bottom: 0.3rem;">04. Certificación & Cierre</strong>
                            <p style="font-size: 0.82rem; color: var(--haven-gray-text); margin: 0;">Evaluación comparativa, entrega de certificados con QR y muestra comunitaria.</p>
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; border-top: 1px solid var(--haven-border); padding-top: 1.5rem; margin-top: 1.5rem;">
                    <div style="font-size: 0.88rem; color: var(--haven-gray-light);">
                        Territorio piloto móvil: <strong>Quibdó, Tadó, Istmina y Condoto (Chocó)</strong> &bull; 30 cupos oficiales
                    </div>
                    <a href="<?= BASE_URL ?>donaciones.php?kit=completo" class="btn btn-primary btn-sm">
                        <span>Apadrinar Estudiante en Campamento</span>
                        <?= haven_icon('arrow-right', '', 16) ?>
                    </a>
                </div>
            </div>

            <!-- 2. Haven Tech Rural -->
            <div class="program-card" style="border-left: 6px solid var(--haven-teal);" id="tech">
                <div class="program-meta">
                    <span class="badge badge-teal" style="font-size: 0.85rem; padding: 0.45rem 1rem;">
                        <?= haven_icon('cpu', '', 14) ?> Alfabetización Digital & Herramientas TIC
                    </span>
                    <span class="badge badge-yellow">Convocatoria Semestral</span>
                </div>

                <h2 class="program-title" style="font-size: 1.8rem; color: var(--haven-teal);">
                    Haven Tech Rural: Aulas Digitales Móviles y Pensamiento Computacional
                </h2>

                <p class="program-desc">
                    Superamos el aislamiento digital llevando estaciones tecnológicas equipadas con servidores locales y contenido educativo offline. Formamos a estudiantes y docentes rurales en programación básica, ofimática y uso estratégico de la tecnología.
                </p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin: 1.5rem 0;">
                    <div style="background: var(--haven-bg-alt); padding: 1.5rem; border-radius: 14px;">
                        <strong style="color: var(--haven-dark); display: block; margin-bottom: 0.6rem;">Beneficios Clave:</strong>
                        <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.88rem; color: var(--haven-gray-text);">
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-teal', 14) ?> Acceso a computadores portátiles y bibliotecas educativas offline.</li>
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-teal', 14) ?> Introducción a programación básica y lógica de algoritmos.</li>
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-teal', 14) ?> Habilidades digitales para convocatorias universitarias y laborales.</li>
                        </ul>
                    </div>
                    <div style="background: var(--haven-bg-alt); padding: 1.5rem; border-radius: 14px;">
                        <strong style="color: var(--haven-dark); display: block; margin-bottom: 0.6rem;">Requisitos Básicos:</strong>
                        <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.88rem; color: var(--haven-gray-text);">
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-teal', 14) ?> Jóvenes entre 12 y 18 años con interés en ciencia y tecnología.</li>
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-teal', 14) ?> Disponibilidad de 4 horas semanales para talleres prácticos.</li>
                        </ul>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end;">
                    <a href="<?= BASE_URL ?>contacto.php?asunto=Interés en Haven Tech Rural" class="btn btn-teal btn-sm">
                        <span>Postular Comunidad o Escuela</span>
                        <?= haven_icon('arrow-right', '', 16) ?>
                    </a>
                </div>
            </div>

            <!-- 3. Semillas de Bienestar -->
            <div class="program-card" style="border-left: 6px solid var(--haven-coral);" id="bienestar">
                <div class="program-meta">
                    <span class="badge badge-coral" style="font-size: 0.85rem; padding: 0.45rem 1rem;">
                        <?= haven_icon('heart', '', 14) ?> Salud Mental Comunitaria
                    </span>
                    <span class="badge badge-green">Atención Continua</span>
                </div>

                <h2 class="program-title" style="font-size: 1.8rem; color: var(--haven-coral);">
                    Semillas de Bienestar: Acompañamiento Psicosocial & Salud Emocional
                </h2>

                <p class="program-desc">
                    Espacios seguros de escucha, desarrollo socioemocional, prevención de riesgos psicosociales y orientación vocacional. Trabajamos tanto con los jóvenes como con sus entornos familiares y líderes comunitarios para fortalecer la resiliencia en contextos rurales.
                </p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin: 1.5rem 0;">
                    <div style="background: var(--haven-bg-alt); padding: 1.5rem; border-radius: 14px;">
                        <strong style="color: var(--haven-dark); display: block; margin-bottom: 0.6rem;">Beneficios Clave:</strong>
                        <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.88rem; color: var(--haven-gray-text);">
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-coral', 14) ?> Sesiones de escucha y orientación con psicólogos profesionales.</li>
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-coral', 14) ?> Talleres de gestión del estrés, autoestima y resolución de conflictos.</li>
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-coral', 14) ?> Enrutamiento a servicios de salud especializados cuando sea requerido.</li>
                        </ul>
                    </div>
                    <div style="background: var(--haven-bg-alt); padding: 1.5rem; border-radius: 14px;">
                        <strong style="color: var(--haven-dark); display: block; margin-bottom: 0.6rem;">Requisitos Básicos:</strong>
                        <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.88rem; color: var(--haven-gray-text);">
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-coral', 14) ?> Abierto a todos los participantes de los programas Haven y familias.</li>
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-coral', 14) ?> Disposición a participar en círculos de diálogo respetuosos y confidenciales.</li>
                        </ul>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end;">
                    <a href="<?= BASE_URL ?>voluntariado.php" class="btn btn-coral btn-sm">
                        <span>Sumarse como Profesional Psicosocial</span>
                        <?= haven_icon('arrow-right', '', 16) ?>
                    </a>
                </div>
            </div>

            <!-- 4. Puente Superior & Conexiones -->
            <div class="program-card" style="border-left: 6px solid #B7791F;" id="puente">
                <div class="program-meta">
                    <span class="badge badge-yellow" style="font-size: 0.85rem; padding: 0.45rem 1rem;">
                        <?= haven_icon('graduation-cap', '', 14) ?> Educación Superior & Empleo
                    </span>
                    <span class="badge badge-purple">Red de Convenios</span>
                </div>

                <h2 class="program-title" style="font-size: 1.8rem; color: #B7791F;">
                    Puente Superior: Articulación con Becas, SENA y Universidad
                </h2>

                <p class="program-desc">
                    El diferencial de Haven es no dejar solo al estudiante al culminar la escuela. Conectamos directamente a los graduados con el catálogo de becas territoriales, cupos en el SENA Regional Chocó, universidades aliadas y alternativas de financiación de sostenimiento.
                </p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin: 1.5rem 0;">
                    <div style="background: var(--haven-bg-alt); padding: 1.5rem; border-radius: 14px;">
                        <strong style="color: var(--haven-dark); display: block; margin-bottom: 0.6rem;">Beneficios Clave:</strong>
                        <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.88rem; color: var(--haven-gray-text);">
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-yellow', 14) ?> Asesoría personalizada en formulación de postulaciones a becas.</li>
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-yellow', 14) ?> Convenios de cupos preferenciales con centros de formación técnica.</li>
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-yellow', 14) ?> Red de mentores profesionales acompañando el primer año de educación superior.</li>
                        </ul>
                    </div>
                    <div style="background: var(--haven-bg-alt); padding: 1.5rem; border-radius: 14px;">
                        <strong style="color: var(--haven-dark); display: block; margin-bottom: 0.6rem;">Requisitos Básicos:</strong>
                        <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.88rem; color: var(--haven-gray-text);">
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-yellow', 14) ?> Egresados de 11° grado de instituciones vinculadas a Asociación Haven.</li>
                            <li style="display: flex; align-items: center; gap: 0.5rem;"><?= haven_icon('check', 'haven-yellow', 14) ?> Presentación de resultados de pruebas de estado y portafolio de logros.</li>
                        </ul>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end;">
                    <a href="<?= BASE_URL ?>oportunidades.php" class="btn btn-yellow btn-sm">
                        <span>Explorar Directorio de Oportunidades</span>
                        <?= haven_icon('arrow-right', '', 16) ?>
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
