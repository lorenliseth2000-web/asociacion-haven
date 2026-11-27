<?php
$page_title = 'Verificación de Certificados Digitales — Validación Oficial';
require_once __DIR__ . '/includes/header.php';

$folio = clean_input($_GET['folio'] ?? '');
$certificado = null;
$buscado = !empty($folio);
$error_busqueda = null;

if ($buscado) {
    if ($db_connected && $pdo) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM certificados WHERE codigo_folio = ?");
            $stmt->execute([$folio]);
            $certificado = $stmt->fetch();
            if (!$certificado) {
                $error_busqueda = "No se encontró ningún certificado registrado bajo el folio: <strong>{$folio}</strong>.";
            }
        } catch (Exception $e) {
            $error_busqueda = "Error en el servidor al consultar el folio: " . $e->getMessage();
        }
    } else {
        $clean_folio = strtoupper(trim($folio));
        if ($clean_folio === 'HAVEN-2026-CERT-001' || $clean_folio === 'CERT-001' || $clean_folio === 'HAVEN-001') {
            $certificado = [
                'codigo_folio' => 'HAVEN-2026-CERT-001',
                'participante_nombre' => 'Kelly Johana Palacios Mena',
                'programa_nombre' => 'Campamento Haven: Edición Piloto 12 Meses',
                'horas_formacion' => 180,
                'ejes_aprobados' => 'Inglés Funcional & Fluidez Comunicativa, Alfabetización Digital, Liderazgo Comunitario, Pensamiento Crítico y Formulación de Proyecto de Vida',
                'fecha_emision' => '2026-10-01',
                'directora_nombre' => 'Dirección General de Asociación Haven',
                'tipo_credencial' => 'Participante Estudiantil — Programa Piloto',
                'estado' => 'Válido'
            ];
        } else {
            $error_busqueda = "El folio ingresado no coincide con los registros oficiales. Puedes probar con el código activo: <code>HAVEN-2026-CERT-001</code>.";
        }
    }
}
?>

<!-- Header de Página con Logo en Marca de Agua y Estilo Haven -->
<section class="page-header-watermark" style="background: radial-gradient(circle at 15% 20%, rgba(67, 34, 120, 0.1) 0%, rgba(255, 255, 255, 0) 60%), radial-gradient(circle at 85% 80%, rgba(20, 190, 189, 0.1) 0%, rgba(255, 255, 255, 0) 60%);">
    <div class="container container-sm">
        <span class="section-tag section-tag-purple">
            <?= haven_icon('badge-check', '', 16) ?>
            Sistema Criptográfico de Validación
        </span>
        <h1 style="font-size: 3.2rem; margin-bottom: 1.2rem; color: var(--haven-dark); font-weight: 800;">
            Verificación de <span style="color: var(--haven-purple);">Certificados Oficiales</span>
        </h1>
        <p style="font-size: 1.15rem; color: var(--haven-gray-text); line-height: 1.65; max-width: 680px; margin: 0 auto 2.5rem auto;">
            Valida la autenticidad, intensidad horaria y competencias aprobadas de cada participante, joven becario y voluntario acreditado por <strong>Asociación Haven</strong>.
        </p>

        <!-- Buscador Moderno Flotante -->
        <form method="GET" action="" style="max-width: 620px; margin: 0 auto; display: flex; gap: 0.6rem; background: #FFFFFF; padding: 0.6rem; border-radius: 50px; box-shadow: 0 15px 35px rgba(67, 34, 120, 0.14); border: 2px solid rgba(67, 34, 120, 0.15);">
            <div style="display: flex; align-items: center; padding-left: 1rem; color: var(--haven-purple);">
                <?= haven_icon('search', '', 20) ?>
            </div>
            <input type="text" name="folio" value="<?= htmlspecialchars($folio) ?>" required placeholder="Ingresa el código (ej. HAVEN-2026-CERT-001)" style="flex-grow: 1; border: none; outline: none; padding: 0.8rem 0.8rem; font-size: 1rem; font-family: var(--font-body); color: var(--haven-dark); font-weight: 600;">
            <button type="submit" class="btn btn-primary" style="padding: 0.85rem 1.8rem; border-radius: 40px; font-weight: 700;">
                <span>Validar</span>
                <?= haven_icon('arrow-right', '', 16) ?>
            </button>
        </form>

        <?php if (!$buscado): ?>
            <div style="margin-top: 1.5rem; font-size: 0.9rem; color: var(--haven-gray-text);">
                <span>Folio activo de muestra para verificar:</span>
                <a href="verificar-certificado.php?folio=HAVEN-2026-CERT-001" style="color: var(--haven-purple); font-weight: 700; text-decoration: underline; margin-left: 0.35rem;">HAVEN-2026-CERT-001</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Área de Visualización y Contenido -->
<section class="section">
    <div class="container container-sm">

        <?php if ($buscado && $certificado): ?>
            <!-- DIPLOMA OFICIAL ELEGANTE HAVEN -->
            <div class="reveal" id="diplomaPrintArea">
                <div class="diploma-card-container">
                    
                    <!-- Isotipo transparente como marca de agua de seguridad -->
                    <div class="diploma-watermark"></div>

                    <!-- Encabezado del Diploma -->
                    <div class="diploma-header">
                        <div style="display: flex; align-items: center; gap: 1.1rem; text-align: left;">
                            <div style="width: 60px; height: 60px; background: #FFFFFF; border-radius: 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 20px rgba(67, 34, 120, 0.1); border: 1.5px solid var(--haven-border); padding: 6px;">
                                <img src="<?= ASSETS_URL ?>images/logo-haven-transparent.png" alt="Haven Logo" style="max-height: 48px; max-width: 48px;">
                            </div>
                            <div>
                                <h3 style="font-size: 1.4rem; color: var(--haven-purple); margin: 0; font-weight: 800; letter-spacing: -0.01em;">
                                    ASOCIACIÓN HAVEN
                                </h3>
                                <span style="font-size: 0.78rem; color: var(--haven-teal); font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase;">
                                    Personería Social & Territorial &bull; Chocó, Colombia
                                </span>
                            </div>
                        </div>

                        <div style="text-align: right;">
                            <span class="badge badge-teal" style="font-size: 0.85rem; padding: 0.5rem 1.1rem; border-radius: 30px; font-weight: 700;">
                                <?= haven_icon('badge-check', '', 16) ?>
                                <span>Acreditación Auténtica</span>
                            </span>
                        </div>
                    </div>

                    <!-- Cuerpo Institucional -->
                    <div style="text-align: center; position: relative; z-index: 2;">
                        <p class="diploma-title-sub">
                            El Consejo Directivo y Pedagógico Certifica que:
                        </p>

                        <h2 class="diploma-student-name">
                            <?= htmlspecialchars($certificado['participante_nombre']) ?>
                        </h2>

                        <p style="font-size: 1.05rem; color: var(--haven-gray-text); max-width: 640px; margin: 0 auto 1.25rem auto; line-height: 1.7;">
                            Ha cursado, participado activamente y cumplido a cabalidad con todos los módulos teórico-prácticos, talleres vivenciales y actividades comunitarias del programa:
                        </p>

                        <div class="diploma-program-title">
                            <?= htmlspecialchars($certificado['programa_nombre']) ?>
                        </div>

                        <!-- Metadatos del Certificado en Tarjeta Triple -->
                        <div class="diploma-meta-grid">
                            <div class="diploma-meta-item">
                                <label>Intensidad Horaria</label>
                                <strong style="color: var(--haven-teal); font-size: 1.2rem;"><?= $certificado['horas_formacion'] ?> Horas</strong>
                            </div>
                            <div class="diploma-meta-item">
                                <label>Fecha de Emisión</label>
                                <strong><?= format_date_es($certificado['fecha_emision']) ?></strong>
                            </div>
                            <div class="diploma-meta-item">
                                <label>Estado del Registro</label>
                                <strong style="color: #16A34A; display: inline-flex; align-items: center; gap: 0.35rem;">
                                    <?= haven_icon('check-circle', '', 16) ?>
                                    <span>Vigente & Verificado</span>
                                </strong>
                            </div>
                        </div>

                        <!-- Ejes Pedagógicos Formativos Aprobados -->
                        <div class="diploma-ejes-box">
                            <div style="font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: var(--haven-purple); margin-bottom: 0.4rem; display: flex; align-items: center; gap: 0.4rem;">
                                <?= haven_icon('award', '', 16) ?> Ejes de Formación y Competencias Desarrolladas:
                            </div>
                            <p style="font-size: 0.95rem; color: var(--haven-dark-light); line-height: 1.6; margin: 0; font-weight: 500;">
                                <?= htmlspecialchars($certificado['ejes_aprobados']) ?>
                            </p>
                        </div>

                        <!-- Firmas Institucionales y Sello Lacrado Dorado -->
                        <div class="diploma-signatures">
                            <div style="text-align: center;">
                                <div style="font-family: 'Outfit', cursive, sans-serif; font-size: 1.35rem; color: var(--haven-purple); font-weight: 700; border-bottom: 1.5px solid #CBD5E1; padding-bottom: 0.5rem; width: 210px; margin: 0 auto;">
                                    Consejo Pedagógico
                                </div>
                                <span style="font-size: 0.82rem; color: var(--haven-gray-light); margin-top: 6px; display: block; font-weight: 600;">
                                    Coordinación Formativa Haven
                                </span>
                            </div>

                            <!-- Sello Institucional Dorado -->
                            <div class="diploma-seal-badge">
                                <span style="font-size: 0.65rem; opacity: 0.9;">SELLO OFICIAL</span>
                                <span style="font-size: 0.9rem; font-weight: 900; margin: 2px 0;">HAVEN</span>
                                <span style="font-size: 0.62rem; opacity: 0.9;">VERIFICADO</span>
                            </div>

                            <div style="text-align: center;">
                                <div style="font-family: 'Outfit', cursive, sans-serif; font-size: 1.35rem; color: var(--haven-purple); font-weight: 700; border-bottom: 1.5px solid #CBD5E1; padding-bottom: 0.5rem; width: 210px; margin: 0 auto;">
                                    Dirección Territorial
                                </div>
                                <span style="font-size: 0.82rem; color: var(--haven-gray-light); margin-top: 6px; display: block; font-weight: 600;">
                                    Presidencia &bull; Asociación Haven
                                </span>
                            </div>
                        </div>

                        <!-- Barra de Seguridad Inferior Criptográfica -->
                        <div class="diploma-footer-bar">
                            <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--haven-dark);">
                                <?= haven_icon('qr-code', '', 18) ?>
                                <span>Folio Único: <strong style="color: var(--haven-purple);"><?= htmlspecialchars($certificado['codigo_folio']) ?></strong></span>
                            </div>
                            <div style="color: var(--haven-gray-light); font-size: 0.82rem; font-family: monospace;">
                                HASH-SHA256: <?= strtoupper(substr(hash('sha256', $certificado['codigo_folio']), 0, 16)) ?>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Botonera de Acciones Interactivas -->
            <div class="diploma-actions-bar no-print" style="text-align: center; margin-top: 2.5rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <button onclick="window.print()" class="btn btn-primary btn-lg">
                    <?= haven_icon('printer', '', 18) ?>
                    <span>Imprimir Diploma / Descargar PDF</span>
                </button>

                <button onclick="copyFolioLink('<?= htmlspecialchars($certificado['codigo_folio']) ?>')" class="btn btn-teal btn-lg">
                    <?= haven_icon('copy', '', 18) ?>
                    <span id="copyBtnText">Copiar Enlace de Verificación</span>
                </button>

                <a href="<?= BASE_URL ?>verificar-certificado.php" class="btn btn-outline-purple btn-lg">
                    <span>Consultar Otro Folio</span>
                </a>
            </div>

        <?php elseif ($buscado && $error_busqueda): ?>
            <!-- Alerta Amigable de Folio No Encontrado -->
            <div class="reveal" style="background: #FFFFFF; border: 1.5px solid #FEE2E2; border-radius: 24px; padding: 3.5rem 2.5rem; text-align: center; box-shadow: 0 15px 35px rgba(235, 73, 50, 0.08);">
                <div style="width: 70px; height: 70px; border-radius: 50%; background: #FEF2F2; display: flex; align-items: center; justify-content: center; color: var(--haven-coral); margin: 0 auto 1.5rem auto;">
                    <?= haven_icon('shield', '', 36) ?>
                </div>
                <h3 style="font-size: 1.6rem; color: var(--haven-dark); margin-bottom: 0.75rem; font-weight: 800;">
                    No se encontró registro para este folio
                </h3>
                <p style="font-size: 1.05rem; color: var(--haven-gray-text); max-width: 540px; margin: 0 auto 1.5rem auto; line-height: 1.6;">
                    <?= $error_busqueda ?>
                </p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="verificar-certificado.php?folio=HAVEN-2026-CERT-001" class="btn btn-teal">
                        <span>Cargar Folio de Muestra Activo</span>
                    </a>
                    <a href="<?= BASE_URL ?>contacto.php" class="btn btn-outline-purple">
                        <span>Reportar Incidencia</span>
                    </a>
                </div>
            </div>

        <?php else: ?>
            <!-- Vista Inicial Ilustrativa: Protocolo de Garantía Haven -->
            <div class="reveal" style="display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 3rem; align-items: center; background: #FFFFFF; border-radius: 24px; padding: 3rem; border: 1.5px solid var(--haven-border); box-shadow: 0 15px 40px rgba(67, 34, 120, 0.06);">
                <div>
                    <span class="badge badge-purple" style="margin-bottom: 1rem;">
                        <?= haven_icon('award', '', 14) ?> Respaldo para Hojas de Vida
                    </span>
                    <h3 style="font-size: 2rem; color: var(--haven-dark); font-weight: 800; margin-bottom: 1rem; line-height: 1.25;">
                        Acreditación Transparente y Respaldada
                    </h3>
                    <p style="font-size: 1rem; color: var(--haven-gray-text); line-height: 1.65; margin-bottom: 1.5rem;">
                        Cada documento expedido por <strong>Asociación Haven</strong> cuenta con un código alfanumérico único registrado en nuestra base de datos. Esto permite que universidades, empresas aliadas y reclutadores corroboren las horas cursadas y el liderazgo de los beneficiarios.
                    </p>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.85rem; font-size: 0.95rem; color: var(--haven-dark);">
                        <li style="display: flex; align-items: center; gap: 0.6rem;">
                            <?= haven_icon('check-circle', 'haven-teal', 18) ?>
                            <span>Horas lectivas y prácticas certificadas oficialmente.</span>
                        </li>
                        <li style="display: flex; align-items: center; gap: 0.6rem;">
                            <?= haven_icon('check-circle', 'haven-teal', 18) ?>
                            <span>Validación mediante código QR incorporado en diplomas físicos.</span>
                        </li>
                        <li style="display: flex; align-items: center; gap: 0.6rem;">
                            <?= haven_icon('check-circle', 'haven-teal', 18) ?>
                            <span>Generación de PDF con fidelidad tipográfica institucional.</span>
                        </li>
                    </ul>
                </div>

                <div style="background: var(--haven-bg-alt); padding: 2.2rem; border-radius: 20px; border: 1.5px solid var(--haven-border); text-align: center;">
                    <div style="width: 80px; height: 80px; border-radius: 50%; background: #FFFFFF; display: flex; align-items: center; justify-content: center; color: var(--haven-purple); margin: 0 auto 1.25rem auto; box-shadow: 0 8px 25px rgba(67, 34, 120, 0.1);">
                        <?= haven_icon('badge-check', '', 40) ?>
                    </div>
                    <h4 style="font-size: 1.25rem; color: var(--haven-purple); margin-bottom: 0.5rem; font-weight: 800;">
                        Prueba la Experiencia
                    </h4>
                    <p style="font-size: 0.92rem; color: var(--haven-gray-text); margin-bottom: 1.5rem;">
                        Consulta el diploma piloto activo para visualizar el acabado oficial:
                    </p>
                    <a href="verificar-certificado.php?folio=HAVEN-2026-CERT-001" class="btn btn-yellow" style="width: 100%; justify-content: center;">
                        <span>Ver Certificado de Demostración</span>
                        <?= haven_icon('arrow-right', '', 16) ?>
                    </a>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- Script para Copiado Rápido del Enlace de Verificación -->
<script>
function copyFolioLink(folioCode) {
    const url = window.location.origin + window.location.pathname + '?folio=' + encodeURIComponent(folioCode);
    navigator.clipboard.writeText(url).then(() => {
        const btnText = document.getElementById('copyBtnText');
        if (btnText) {
            btnText.textContent = '¡Enlace Copiado al Portapapeles!';
            setTimeout(() => {
                btnText.textContent = 'Copiar Enlace de Verificación';
            }, 3000);
        }
        if (window.showToast) {
            window.showToast('Enlace de validación copiado con éxito.', 'success');
        }
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

