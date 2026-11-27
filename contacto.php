<?php
$page_title = 'Contacto & Postulación de Escuelas Rurales';
require_once __DIR__ . '/includes/header.php';

$mensaje_exito = null;
$mensaje_error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = clean_input($_POST['tipo'] ?? 'Contacto General');
    $nombre = clean_input($_POST['nombre'] ?? '');
    $email = clean_input($_POST['email'] ?? '');
    $telefono = clean_input($_POST['telefono'] ?? '');
    $institucion = clean_input($_POST['institucion_empresa'] ?? '');
    $municipio = clean_input($_POST['municipio_comunidad'] ?? '');
    $asunto = clean_input($_POST['asunto'] ?? 'Consulta desde el sitio web');
    $mensaje = clean_input($_POST['mensaje'] ?? '');

    if (!empty($nombre) && !empty($email) && !empty($mensaje)) {
        if ($db_connected && $pdo) {
            try {
                $stmt = $pdo->prepare("INSERT INTO mensajes_contacto (tipo, nombre, email, telefono, institucion_empresa, municipio_comunidad, asunto, mensaje, leido) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)");
                $stmt->execute([$tipo, $nombre, $email, $telefono, $institucion, $municipio, $asunto, $mensaje]);
                $mensaje_exito = "Mensaje recibido con éxito. El equipo de Asociación Haven se pondrá en contacto contigo a la brevedad.";
            } catch (Exception $e) {
                $mensaje_error = "Error al enviar el mensaje: " . $e->getMessage();
            }
        } else {
            $mensaje_exito = "Mensaje recibido con éxito en modo demostrativo. Gracias por contactar a Asociación Haven.";
        }
    } else {
        $mensaje_error = "Por favor completa los campos requeridos (Nombre, Correo y Mensaje).";
    }
}
?>

<!-- Header -->
<section class="page-header-watermark" style="background: radial-gradient(circle at 10% 20%, rgba(91, 35, 131, 0.08) 0%, rgba(255, 255, 255, 0) 60%), radial-gradient(circle at 90% 80%, rgba(0, 168, 157, 0.08) 0%, rgba(255, 255, 255, 0) 60%);">
    <div class="container container-sm">
        <span class="section-tag section-tag-purple">
            <?= haven_icon('mail', '', 16) ?>
            <?= htmlspecialchars(get_site_config('contacto_page_tag', 'Canal Institucional Directo')) ?>
        </span>
        <h1 style="font-size: 3rem; margin-bottom: 1rem; color: var(--haven-dark);">
            <?= htmlspecialchars(get_site_config('contacto_page_titulo', 'Hablemos y Construyamos Juntos')) ?>
        </h1>
        <p style="font-size: 1.15rem; color: var(--haven-gray-text);">
            <?= htmlspecialchars(get_site_config('contacto_page_desc', '¿Tienes dudas, deseas postular una escuela rural de tu municipio o consolidar una alianza estratégica? Escríbenos.')) ?>
        </p>
    </div>
</section>

<!-- Contenido Dinámico de Contacto -->
<section class="section">
    <div class="container">
        
        <!-- Canales Rápidos Interactivos (WhatsApp, Correo y Postulación) -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.8rem; margin-bottom: 4rem;">
            <!-- Canal WhatsApp -->
            <a href="https://wa.me/573113456789?text=Hola%20Asociaci%C3%B3n%20Haven%2C%20deseo%20m%C3%A1s%20informaci%C3%B3n" target="_blank" class="stat-box" style="text-decoration: none; text-align: left; background: #FFFFFF; border: 1.5px solid var(--haven-border); border-radius: 20px; padding: 2rem; display: flex; align-items: flex-start; gap: 1.25rem; box-shadow: var(--shadow-sm); cursor: pointer;">
                <div style="width: 54px; height: 54px; border-radius: 16px; background: rgba(22, 163, 74, 0.12); color: #16A34A; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <?= haven_icon('phone', '', 26) ?>
                </div>
                <div>
                    <span style="font-size: 0.78rem; font-weight: 700; color: #16A34A; text-transform: uppercase; letter-spacing: 0.05em;">Atención Inmediata</span>
                    <h4 style="font-size: 1.2rem; color: var(--haven-dark); font-weight: 800; margin: 0.2rem 0 0.4rem 0;">Línea WhatsApp</h4>
                    <p style="font-size: 0.88rem; color: var(--haven-gray-text); margin: 0; line-height: 1.5;">Chatea en tiempo real con nuestra coordinación territorial.</p>
                </div>
            </a>

            <!-- Canal Correo Institucional -->
            <a href="mailto:<?= SITE_EMAIL ?>" class="stat-box" style="text-decoration: none; text-align: left; background: #FFFFFF; border: 1.5px solid var(--haven-border); border-radius: 20px; padding: 2rem; display: flex; align-items: flex-start; gap: 1.25rem; box-shadow: var(--shadow-sm); cursor: pointer;">
                <div style="width: 54px; height: 54px; border-radius: 16px; background: var(--haven-purple-subtle); color: var(--haven-purple); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <?= haven_icon('mail', '', 26) ?>
                </div>
                <div>
                    <span style="font-size: 0.78rem; font-weight: 700; color: var(--haven-purple); text-transform: uppercase; letter-spacing: 0.05em;">Oficial & Alianzas</span>
                    <h4 style="font-size: 1.2rem; color: var(--haven-dark); font-weight: 800; margin: 0.2rem 0 0.4rem 0;">Correo Electrónico</h4>
                    <p style="font-size: 0.88rem; color: var(--haven-gray-text); margin: 0; line-height: 1.5;"><?= SITE_EMAIL ?></p>
                </div>
            </a>

            <!-- Canal Sede Territorial -->
            <div class="stat-box" style="text-align: left; background: #FFFFFF; border: 1.5px solid var(--haven-border); border-radius: 20px; padding: 2rem; display: flex; align-items: flex-start; gap: 1.25rem; box-shadow: var(--shadow-sm);">
                <div style="width: 54px; height: 54px; border-radius: 16px; background: var(--haven-teal-subtle); color: var(--haven-teal); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <?= haven_icon('map-pin', '', 26) ?>
                </div>
                <div>
                    <span style="font-size: 0.78rem; font-weight: 700; color: var(--haven-teal); text-transform: uppercase; letter-spacing: 0.05em;">Territorio Móvil</span>
                    <h4 style="font-size: 1.2rem; color: var(--haven-dark); font-weight: 800; margin: 0.2rem 0 0.4rem 0;">Quibdó & Regiones</h4>
                    <p style="font-size: 0.88rem; color: var(--haven-gray-text); margin: 0; line-height: 1.5;">Operación de campo y comisiones rurales en Chocó.</p>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 0.95fr 1.05fr; gap: 4rem; align-items: start;">
            <!-- Info institucional y Respuestas Rápidas -->
            <div>
                <span class="badge badge-purple" style="margin-bottom: 1rem;">
                    <?= haven_icon('shield', '', 14) ?> Cercanía & Transparencia
                </span>
                <h2 style="font-size: 2.2rem; color: var(--haven-dark); font-weight: 800; margin-bottom: 1rem; line-height: 1.25;">
                    Construyendo puentes directos con el territorio
                </h2>
                <p style="font-size: 1.05rem; color: var(--haven-gray-text); margin-bottom: 2rem; line-height: 1.65;">
                    En la <strong>Asociación Haven</strong> priorizamos la comunicación fluida con docentes, jóvenes, familias rurales, voluntarios y aliados corporativos.
                </p>

                <!-- Acordeón interactivo de Preguntas Frecuentes -->
                <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2.5rem;">
                    <details style="background: #FFFFFF; border: 1.5px solid var(--haven-border); border-radius: 16px; padding: 1.2rem 1.4rem; cursor: pointer;" open>
                        <summary style="font-weight: 700; color: var(--haven-purple); font-size: 0.98rem; display: flex; align-items: center; justify-content: space-between;">
                            <span>¿Cómo postular mi escuela rural?</span>
                            <?= haven_icon('book', '', 16) ?>
                        </summary>
                        <p style="font-size: 0.9rem; color: var(--haven-gray-text); line-height: 1.6; margin: 0.85rem 0 0 0;">
                            Selecciona en el formulario el tipo <em>"Postulación Institución Educativa Rural"</em>, indica el municipio y la cantidad aproximada de estudiantes. Nuestro equipo evaluará la ruta móvil del Campamento Haven.
                        </p>
                    </details>

                    <details style="background: #FFFFFF; border: 1.5px solid var(--haven-border); border-radius: 16px; padding: 1.2rem 1.4rem; cursor: pointer;">
                        <summary style="font-weight: 700; color: var(--haven-teal); font-size: 0.98rem; display: flex; align-items: center; justify-content: space-between;">
                            <span>¿Cuánto tiempo tarda la respuesta?</span>
                            <?= haven_icon('clock', '', 16) ?>
                        </summary>
                        <p style="font-size: 0.9rem; color: var(--haven-gray-text); line-height: 1.6; margin: 0.85rem 0 0 0;">
                            Atendemos todas las consultas en un máximo de 24 a 48 horas hábiles mediante correo y WhatsApp.
                        </p>
                    </details>

                    <details style="background: #FFFFFF; border: 1.5px solid var(--haven-border); border-radius: 16px; padding: 1.2rem 1.4rem; cursor: pointer;">
                        <summary style="font-weight: 700; color: var(--haven-coral); font-size: 0.98rem; display: flex; align-items: center; justify-content: space-between;">
                            <span>¿Cómo formalizar alianzas institucionales?</span>
                            <?= haven_icon('graduation-cap', '', 16) ?>
                        </summary>
                        <p style="font-size: 0.9rem; color: var(--haven-gray-text); line-height: 1.6; margin: 0.85rem 0 0 0;">
                            Las universidades, fundaciones y empresas aliadas pueden coordinar convenios de becas, voluntariado corporativo o patrocinio de kits contactándonos directamente.
                        </p>
                    </details>
                </div>
            </div>

            <!-- Formulario de Contacto Moderno & Dinámico -->
            <div class="form-card" style="box-shadow: 0 20px 50px -10px rgba(67, 34, 120, 0.12); border: 2px solid rgba(67, 34, 120, 0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <h3 style="font-size: 1.7rem; color: var(--haven-purple); font-weight: 800; margin: 0;">
                        Buzón Oficial Haven
                    </h3>
                    <span class="badge badge-teal" style="font-size: 0.78rem;">
                        Canal Seguro
                    </span>
                </div>
                <p style="font-size: 0.95rem; color: var(--haven-gray-text); margin-bottom: 2rem;">
                    Diligencia tus datos y el equipo coordinador se comunicará contigo a la brevedad.
                </p>

                <?php if ($mensaje_exito): ?>
                    <div style="background: #E6FFFA; color: #047481; padding: 1.25rem; border-radius: 14px; border: 1px solid #B2F5EA; margin-bottom: 1.75rem; font-size: 0.95rem; display: flex; align-items: center; gap: 0.75rem;">
                        <?= haven_icon('check-circle', '', 22) ?>
                        <div><?= $mensaje_exito ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($mensaje_error): ?>
                    <div style="background: #FFF5F5; color: #C53030; padding: 1.25rem; border-radius: 14px; border: 1px solid #FEB2B2; margin-bottom: 1.75rem; font-size: 0.95rem; display: flex; align-items: center; gap: 0.75rem;">
                        <?= haven_icon('shield', '', 22) ?>
                        <div><?= $mensaje_error ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <!-- Chips Interactivos para Seleccionar Motivo -->
                    <div class="form-group">
                        <label class="form-label">Tipo de Solicitud *</label>
                        <select name="tipo" id="tipoSolicitud" class="form-control" style="font-weight: 600;">
                            <option value="Contacto General">Contacto General / Información</option>
                            <option value="Postulación Institución Rural" <?= (isset($_GET['tipo']) && $_GET['tipo'] === 'colegio') ? 'selected' : '' ?>>Postulación Institución Educativa Rural</option>
                            <option value="Alianza Corporativa" <?= (isset($_GET['tipo']) && $_GET['tipo'] === 'alianza') ? 'selected' : '' ?>>Alianza Empresarial / RSE / Universidad</option>
                            <option value="Prensa">Medios de Comunicación / Prensa</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nombre Completo *</label>
                        <input type="text" name="nombre" required class="form-control" placeholder="Tu nombre y apellidos">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Correo Electrónico *</label>
                            <input type="email" name="email" required class="form-control" placeholder="correo@ejemplo.com">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Teléfono / WhatsApp *</label>
                            <input type="tel" name="telefono" required class="form-control" placeholder="+57 311 000 0000">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Institución Educativa u Organización</label>
                            <input type="text" name="institucion_empresa" class="form-control" placeholder="Nombre de la escuela o entidad">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Municipio / Territorio</label>
                            <input type="text" name="municipio_comunidad" class="form-control" placeholder="Ej. Tadó, Istmina, Quibdó...">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Asunto *</label>
                        <input type="text" name="asunto" required class="form-control" placeholder="Motivo de tu mensaje" value="<?= htmlspecialchars($_GET['asunto'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Mensaje *</label>
                        <textarea name="mensaje" required class="form-control" rows="4" placeholder="Escribe aquí tu consulta o propuesta detallada..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; justify-content: center; font-weight: 700;">
                        <span>Enviar Mensaje Institucional</span>
                        <?= haven_icon('arrow-right', '', 18) ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
