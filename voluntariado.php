<?php
$page_title = 'Convocatoria de Voluntarios & Mentores';
require_once __DIR__ . '/includes/header.php';

$mensaje_exito = null;
$mensaje_error = null;
$vacante_preseleccionada = $_GET['vacante'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = clean_input($_POST['nombre_completo'] ?? '');
    $email = clean_input($_POST['email'] ?? '');
    $telefono = clean_input($_POST['telefono'] ?? '');
    $ciudad = clean_input($_POST['ciudad'] ?? '');
    $profesion = clean_input($_POST['profesion'] ?? '');
    $area_interes = clean_input($_POST['area_interes'] ?? 'Inglés funcional');
    $modalidad = clean_input($_POST['modalidad'] ?? 'Híbrida');
    $disponibilidad = clean_input($_POST['disponibilidad_horas'] ?? '4 horas/semana');
    $motivacion = clean_input($_POST['motivacion'] ?? '');

    if (!empty($nombre) && !empty($email) && !empty($telefono)) {
        if ($db_connected && $pdo) {
            try {
                $stmt = $pdo->prepare("INSERT INTO voluntarios (nombre_completo, email, telefono, ciudad, profesion, area_interes, modalidad, disponibilidad_horas, motivacion, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pendiente')");
                $stmt->execute([$nombre, $email, $telefono, $ciudad, $profesion, $area_interes, $modalidad, $disponibilidad, $motivacion]);
                $mensaje_exito = "Tu postulación ha sido registrada con éxito en el sistema de coordinación de Asociación Haven. Nos comunicaremos contigo vía correo y WhatsApp.";
            } catch (Exception $e) {
                $mensaje_error = "Error al registrar la postulación: " . $e->getMessage();
            }
        } else {
            $mensaje_exito = "Tu postulación ha sido recibida con éxito en el sistema de Asociación Haven.";
        }
    } else {
        $mensaje_error = "Por favor completa los campos requeridos del formulario.";
    }
}
?>

<!-- Header -->
<section class="page-header-watermark" style="background: radial-gradient(circle at 10% 20%, rgba(91, 35, 131, 0.12) 0%, rgba(255, 255, 255, 0) 60%), radial-gradient(circle at 90% 80%, rgba(0, 168, 157, 0.1) 0%, rgba(255, 255, 255, 0) 60%);">
    <div class="container container-sm">
        <span class="section-tag section-tag-purple">
            <?= haven_icon('users', '', 16) ?>
            <?= htmlspecialchars(get_site_config('voluntarios_page_tag', 'Convocatoria Abierta de Talento Social')) ?>
        </span>
        <h1 style="font-size: 3.2rem; margin-bottom: 1.2rem; color: var(--haven-dark); font-weight: 800;">
            <?= get_site_config('voluntarios_page_titulo', 'Sé Parte de la Red de <span style="color: var(--haven-purple);">Voluntarios & Mentores</span>') ?>
        </h1>
        <p style="font-size: 1.2rem; color: var(--haven-gray-text); line-height: 1.65;">
            <?= htmlspecialchars(get_site_config('voluntarios_page_desc', 'Tu conocimiento y experiencia profesional tienen el poder de transformar el horizonte vocacional de niños y jóvenes rurales en Chocó. Contamos con modalidades presenciales en territorio y virtuales.')) ?>
        </p>
    </div>
</section>

<!-- BENEFICIOS EXCLUSIVOS PARA EL VOLUNTARIO -->
<section class="section" id="beneficios" style="background: #FFFFFF; border-bottom: 1px solid var(--haven-border); padding: 4.5rem 0;">
    <div class="container">
        <div class="section-header" style="margin-bottom: 3rem;">
            <span class="section-tag section-tag-teal">
                <?= haven_icon('award', '', 16) ?>
                Garantías y Respaldo Institucional
            </span>
            <h2 class="section-title">Beneficios y Cobertura para Nuestros Voluntarios</h2>
            <p class="section-subtitle">
                Reconocemos y cuidamos a cada persona que dona su tiempo y talento a la Asociación Haven con condiciones dignas y transparentes.
            </p>
        </div>

        <div class="benefits-box-grid">
            <!-- Beneficio 1: Certificación -->
            <div class="benefit-card-highlight">
                <div class="benefit-icon-wrapper" style="background: var(--haven-purple-subtle); color: var(--haven-purple);">
                    <?= haven_icon('badge-check', '', 26) ?>
                </div>
                <h3 style="font-size: 1.2rem; color: var(--haven-dark); margin-bottom: 0.5rem;">Certificado Oficial de Horas</h3>
                <p style="font-size: 0.88rem; color: var(--haven-gray-text); line-height: 1.55;">
                    Expedición de certificación formal de impacto social con código de verificación QR y folio para acreditar experiencia laboral y hoja de vida.
                </p>
            </div>

            <!-- Beneficio 2: Alimentación -->
            <div class="benefit-card-highlight">
                <div class="benefit-icon-wrapper" style="background: var(--haven-coral-subtle); color: var(--haven-coral);">
                    <?= haven_icon('utensils', '', 26) ?>
                </div>
                <h3 style="font-size: 1.2rem; color: var(--haven-dark); margin-bottom: 0.5rem;">Alimentación en Comisiones</h3>
                <p style="font-size: 0.88rem; color: var(--haven-gray-text); line-height: 1.55;">
                    Cobertura total de refrigerios, hidratación y alimentación completa durante las jornadas de campo, talleres móviles y traslados comunitarios.
                </p>
            </div>

            <!-- Beneficio 3: Dotación Institucional -->
            <div class="benefit-card-highlight">
                <div class="benefit-icon-wrapper" style="background: var(--haven-teal-subtle); color: var(--haven-teal);">
                    <?= haven_icon('shirt', '', 26) ?>
                </div>
                <h3 style="font-size: 1.2rem; color: var(--haven-dark); margin-bottom: 0.5rem;">Dotación Institucional Completa</h3>
                <p style="font-size: 0.88rem; color: var(--haven-gray-text); line-height: 1.55;">
                    Entrega del kit de identidad: suéter/camiseta oficial de Haven, credencial institucional, termo ergonómico y libreta de campo.
                </p>
            </div>

            <!-- Beneficio 4: Formación & Red -->
            <div class="benefit-card-highlight">
                <div class="benefit-icon-wrapper" style="background: var(--haven-yellow-subtle); color: #B7791F;">
                    <?= haven_icon('globe', '', 26) ?>
                </div>
                <h3 style="font-size: 1.2rem; color: var(--haven-dark); margin-bottom: 0.5rem;">Formación Previa & Red Pro</h3>
                <p style="font-size: 0.88rem; color: var(--haven-gray-text); line-height: 1.55;">
                    Capacitación pedagógica contextualizada sobre el territorio de Chocó, acompañamiento metodológico y networking con profesionales aliados.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CONVOCATORIAS ABIERTAS (VACANTES DE VOLUNTARIADO) -->
<section class="section section-light" id="vacantes">
    <div class="container">
        <div class="section-header">
            <span class="section-tag section-tag-coral">
                <?= haven_icon('briefcase', '', 16) ?>
                Oportunidades Disponibles
            </span>
            <h2 class="section-title">Convocatorias Abiertas de Voluntariado</h2>
            <p class="section-subtitle">
                Postúlate a la línea formativa que mejor se alinee con tu formación y vocación de servicio.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">
            <!-- Vacante 1: Inglés -->
            <div class="job-offer-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <span class="badge badge-purple">Educación & Bilingüismo</span>
                    <span style="font-size: 0.8rem; color: var(--haven-gray-light); font-weight: 600;">Híbrido o Presencial</span>
                </div>
                <h3 style="font-size: 1.35rem; color: var(--haven-dark); margin-bottom: 0.6rem;">
                    Facilitador de Inglés Funcional
                </h3>
                <p style="font-size: 0.92rem; color: var(--haven-gray-text); line-height: 1.6; margin-bottom: 1.25rem; flex-grow: 1;">
                    Diseño y dirección de círculos de conversación cotidiana, juegos lingüísticos y actividades prácticas para perder el temor a comunicarse en inglés.
                </p>
                <div style="font-size: 0.85rem; color: var(--haven-dark-light); background: var(--haven-bg-alt); padding: 0.85rem; border-radius: 12px; margin-bottom: 1.5rem;">
                    <strong>Dedicación:</strong> 3 a 5 horas/semana &bull; <strong>Sede:</strong> Chocó / Virtual
                </div>
                <a href="#formulario" onclick="document.getElementById('area_sel').value='Inglés funcional';" class="btn btn-outline-purple btn-sm">
                    <span>Postularme a esta Vacante</span>
                    <?= haven_icon('arrow-right', '', 14) ?>
                </a>
            </div>

            <!-- Vacante 2: TIC -->
            <div class="job-offer-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <span class="badge badge-teal">Tecnología & Innovación</span>
                    <span style="font-size: 0.8rem; color: var(--haven-gray-light); font-weight: 600;">Presencial en Chocó</span>
                </div>
                <h3 style="font-size: 1.35rem; color: var(--haven-dark); margin-bottom: 0.6rem;">
                    Tallerista en Competencias Digitales & TIC
                </h3>
                <p style="font-size: 0.92rem; color: var(--haven-gray-text); line-height: 1.6; margin-bottom: 1.25rem; flex-grow: 1;">
                    Orientación en alfabetización digital, suites ofimáticas, conceptos básicos de lógica computacional y uso productivo de herramientas en contextos offline.
                </p>
                <div style="font-size: 0.85rem; color: var(--haven-dark-light); background: var(--haven-bg-alt); padding: 0.85rem; border-radius: 12px; margin-bottom: 1.5rem;">
                    <strong>Dedicación:</strong> Jornadas de fin de semana &bull; <strong>Sede:</strong> Escuelas Rurales
                </div>
                <a href="#formulario" onclick="document.getElementById('area_sel').value='Herramientas TIC y Tecnología';" class="btn btn-teal btn-sm">
                    <span>Postularme a esta Vacante</span>
                    <?= haven_icon('arrow-right', '', 14) ?>
                </a>
            </div>

            <!-- Vacante 3: Vocacional -->
            <div class="job-offer-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <span class="badge badge-coral">Proyecto de Vida</span>
                    <span style="font-size: 0.8rem; color: var(--haven-gray-light); font-weight: 600;">100% Virtual o Híbrido</span>
                </div>
                <h3 style="font-size: 1.35rem; color: var(--haven-dark); margin-bottom: 0.6rem;">
                    Mentor Vocacional & Conexión con Becas
                </h3>
                <p style="font-size: 0.92rem; color: var(--haven-gray-text); line-height: 1.6; margin-bottom: 1.25rem; flex-grow: 1;">
                    Acompañamiento individual a jóvenes de 10° y 11° grado en autoconocimiento, elección de carreras profesionales o técnicas, y preparación para convocatorias.
                </p>
                <div style="font-size: 0.85rem; color: var(--haven-dark-light); background: var(--haven-bg-alt); padding: 0.85rem; border-radius: 12px; margin-bottom: 1.5rem;">
                    <strong>Dedicación:</strong> 2 horas/semana &bull; <strong>Sede:</strong> Virtual
                </div>
                <a href="#formulario" onclick="document.getElementById('area_sel').value='Oratoria y liderazgo';" class="btn btn-coral btn-sm">
                    <span>Postularme a esta Vacante</span>
                    <?= haven_icon('arrow-right', '', 14) ?>
                </a>
            </div>

            <!-- Vacante 4: Psicosocial -->
            <div class="job-offer-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <span class="badge badge-yellow">Salud Emocional</span>
                    <span style="font-size: 0.8rem; color: var(--haven-gray-light); font-weight: 600;">Híbrido</span>
                </div>
                <h3 style="font-size: 1.35rem; color: var(--haven-dark); margin-bottom: 0.6rem;">
                    Acompañante Psicosocial Comunitario
                </h3>
                <p style="font-size: 0.92rem; color: var(--haven-gray-text); line-height: 1.6; margin-bottom: 1.25rem; flex-grow: 1;">
                    Profesionales o estudiantes de últimos semestres en psicología o trabajo social para dinamizar talleres de habilidades socioemocionales y escucha activa.
                </p>
                <div style="font-size: 0.85rem; color: var(--haven-dark-light); background: var(--haven-bg-alt); padding: 0.85rem; border-radius: 12px; margin-bottom: 1.5rem;">
                    <strong>Dedicación:</strong> 4 horas/semana &bull; <strong>Sede:</strong> Quibdó / Comunidades
                </div>
                <a href="#formulario" onclick="document.getElementById('area_sel').value='Acompañamiento psicosocial';" class="btn btn-yellow btn-sm">
                    <span>Postularme a esta Vacante</span>
                    <?= haven_icon('arrow-right', '', 14) ?>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- FORMULARIO DE POSTULACIÓN -->
<section class="section" id="formulario">
    <div class="container container-sm">
        <div class="form-card">
            <div style="text-align: center; margin-bottom: 2rem;">
                <span class="section-tag section-tag-purple">Registro Oficial</span>
                <h2 style="font-size: 2rem; color: var(--haven-dark); margin-bottom: 0.5rem; font-weight: 800;">
                    Formulario de Postulación de Voluntariado
                </h2>
                <p style="font-size: 0.95rem; color: var(--haven-gray-text);">
                    Diligencia tus datos para agendar tu entrevista de inducción y asignación de rol.
                </p>
            </div>

            <?php if ($mensaje_exito): ?>
                <div style="background: #E6FFFA; color: #047481; padding: 1.25rem; border-radius: 14px; border: 1px solid #B2F5EA; margin-bottom: 2rem; font-size: 0.95rem; display: flex; align-items: center; gap: 0.75rem;">
                    <?= haven_icon('check-circle', '', 22) ?>
                    <div><?= $mensaje_exito ?></div>
                </div>
            <?php endif; ?>

            <?php if ($mensaje_error): ?>
                <div style="background: #FFF5F5; color: #C53030; padding: 1.25rem; border-radius: 14px; border: 1px solid #FEB2B2; margin-bottom: 2rem; font-size: 0.95rem; display: flex; align-items: center; gap: 0.75rem;">
                    <?= haven_icon('shield', '', 22) ?>
                    <div><?= $mensaje_error ?></div>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Nombre Completo *</label>
                    <input type="text" name="nombre_completo" required class="form-control" placeholder="Ej. Carlos Arturo Mena">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Correo Electrónico Institucional o Personal *</label>
                        <input type="email" name="email" required class="form-control" placeholder="tu@correo.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Teléfono / WhatsApp *</label>
                        <input type="tel" name="telefono" required class="form-control" placeholder="+57 300 123 4567">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Ciudad o Municipio de Residencia</label>
                        <input type="text" name="ciudad" class="form-control" placeholder="Ej. Quibdó, Bogotá, Medellín...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Profesión u Ocupación Principal</label>
                        <input type="text" name="profesion" class="form-control" placeholder="Ej. Docente, Ingeniero, Psicólogo...">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Área o Convocatoria de Interés *</label>
                    <select name="area_interes" id="area_sel" class="form-control">
                        <option value="Inglés funcional">Facilitador de Bilingüismo e Inglés Funcional</option>
                        <option value="Herramientas TIC y Tecnología">Tallerista en Competencias Digitales & TIC</option>
                        <option value="Oratoria y liderazgo">Mentor Vocacional, Oratoria y Proyecto de Vida</option>
                        <option value="Acompañamiento psicosocial">Acompañamiento Psicosocial & Salud Emocional</option>
                        <option value="Educación financiera">Educación Financiera & Emprendimiento</option>
                        <option value="Logística de Campamento">Coordinación de Logística y Rutas Móviles en Chocó</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Modalidad de Participación</label>
                        <select name="modalidad" class="form-control">
                            <option value="Híbrida">Híbrida (Virtual y Presencial en comisiones)</option>
                            <option value="Virtual">100% Virtual</option>
                            <option value="Presencial en territorio">Presencial en Territorio (Chocó)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Disponibilidad de Tiempo</label>
                        <select name="disponibilidad_horas" class="form-control">
                            <option value="2-4 horas/semana">2 a 4 horas por semana</option>
                            <option value="4-8 horas/semana">4 a 8 horas por semana</option>
                            <option value="Jornadas de fin de semana">Jornadas intensivas de fin de semana</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">¿Por qué deseas vincularte como voluntario en Haven?</label>
                    <textarea name="motivacion" class="form-control" placeholder="Cuéntanos brevemente tu motivación y cómo tu experiencia aportará al crecimiento de la niñez y juventud rural..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; justify-content: center;">
                    <span>Enviar Mi Postulación a la Convocatoria</span>
                    <?= haven_icon('arrow-right', '', 18) ?>
                </button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
