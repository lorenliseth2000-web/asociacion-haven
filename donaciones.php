<?php
$page_title = 'Donaciones & Apadrinamiento de Kits';
require_once __DIR__ . '/includes/header.php';

$selected_kit = $_GET['kit'] ?? '';
$initial_price = 150000;
$initial_type = 'Kit Haven Completo';

if ($selected_kit === 'termo') {
    $initial_price = 45000;
    $initial_type = 'Kit Haven Básico';
} elseif ($selected_kit === 'libreta') {
    $initial_price = 35000;
    $initial_type = 'Kit Haven Básico';
} elseif ($selected_kit === 'morral') {
    $initial_price = 75000;
    $initial_type = 'Morral Escolar Haven';
} elseif ($selected_kit === 'completo') {
    $initial_price = 150000;
    $initial_type = 'Kit Haven Completo';
} elseif ($selected_kit === 'anual') {
    $initial_price = 1200000;
    $initial_type = 'Patrocinio Joven 12 Meses';
}

$mensaje_exito = null;
$mensaje_error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = clean_input($_POST['donante_nombre'] ?? '');
    $email = clean_input($_POST['donante_email'] ?? '');
    $telefono = clean_input($_POST['donante_telefono'] ?? '');
    $tipo = clean_input($_POST['tipo_donacion'] ?? 'Kit Haven Completo');
    $monto = floatval($_POST['monto'] ?? 0);
    $metodo = clean_input($_POST['metodo_pago'] ?? 'Nequi');
    $mensaje = clean_input($_POST['mensaje'] ?? '');
    $es_anonimo = isset($_POST['es_anonimo']) ? 1 : 0;
    $comprobante = 'DON-' . strtoupper(substr(md5(uniqid()), 0, 8));

    if (!empty($nombre) && !empty($email) && $monto > 0) {
        if ($db_connected && $pdo) {
            try {
                $stmt = $pdo->prepare("INSERT INTO donaciones (donante_nombre, donante_email, donante_telefono, tipo_donacion, monto, metodo_pago, comprobante_ref, mensaje, es_anonimo, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Completada')");
                $stmt->execute([$nombre, $email, $telefono, $tipo, $monto, $metodo, $comprobante, $mensaje, $es_anonimo]);
                $mensaje_exito = "Donación registrada con éxito. Tu aporte de " . format_cop($monto) . " transformará directamente la experiencia educativa de un joven rural. Código de referencia: <strong>{$comprobante}</strong>.";
            } catch (Exception $e) {
                $mensaje_error = "Error al procesar el registro: " . $e->getMessage();
            }
        } else {
            $mensaje_exito = "Donación registrada con éxito en modo demostrativo. Referencia generada: <strong>{$comprobante}</strong> por valor de " . format_cop($monto) . ".";
        }
    } else {
        $mensaje_error = "Por favor ingresa un monto válido y tus datos de contacto.";
    }
}
?>

<style>
.kit-selector-card {
    background: #FFFFFF;
    border: 2px solid var(--haven-border);
    border-radius: 18px;
    padding: 1.5rem;
    cursor: pointer;
    transition: var(--transition-smooth);
    position: relative;
}
.kit-selector-card:hover {
    border-color: var(--haven-purple);
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
}
.kit-selector-card.selected {
    border-color: var(--haven-coral);
    background: #FFF9F8;
    box-shadow: var(--shadow-coral-glow);
}
.kit-selector-card.selected::after {
    content: 'Seleccionado';
    position: absolute;
    top: 12px;
    right: 12px;
    background: var(--haven-coral);
    color: #fff;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 0.2rem 0.6rem;
    border-radius: 20px;
}
</style>

<!-- Header -->
<section class="page-header-watermark" style="background: radial-gradient(circle at 50% 50%, rgba(232, 78, 56, 0.1) 0%, rgba(255, 255, 255, 0) 70%);">
    <div class="container container-sm">
        <span class="section-tag section-tag-coral">
            <?= haven_icon('heart', '', 16) ?>
            Inversión Social Directa
        </span>
        <h1 style="font-size: 3rem; margin-bottom: 1rem; color: var(--haven-dark);">
            Apadrina un <span style="color: var(--haven-coral);">Kit Haven de Oportunidades</span>
        </h1>
        <p style="font-size: 1.15rem; color: var(--haven-gray-text);">
            Tu generosidad dota a los niños y jóvenes del Chocó de herramientas escolares tangibles, formación continua y un puente sólido hacia la educación superior.
        </p>
    </div>
</section>

<!-- Sección Donaciones -->
<section class="section">
    <div class="container">
        <?php if ($mensaje_exito): ?>
            <div style="background: #E6FFFA; color: #047481; padding: 1.5rem; border-radius: 16px; border: 1px solid #B2F5EA; margin-bottom: 3rem; font-size: 1.05rem; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 0.75rem;">
                <?= haven_icon('check-circle', '', 28) ?>
                <div><?= $mensaje_exito ?></div>
                <div style="margin-top: 0.5rem;">
                    <a href="<?= BASE_URL ?>index.php" class="btn btn-teal btn-sm">Volver al Inicio</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($mensaje_error): ?>
            <div style="background: #FFF5F5; color: #C53030; padding: 1.25rem; border-radius: 16px; border: 1px solid #FEB2B2; margin-bottom: 2.5rem; font-size: 0.95rem; text-align: center;">
                <?= $mensaje_error ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 3.5rem; align-items: start;">
            <!-- Selector de Kits e Impacto -->
            <div>
                <h3 style="font-size: 1.5rem; color: var(--haven-dark); margin-bottom: 1.25rem;">
                    1. Elige una modalidad de apadrinamiento:
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem; margin-bottom: 2rem;">
                    <!-- Termo -->
                    <?php 
                    $foto_termo = get_kit_image_url('kit_termo_foto', 'images/kit-botellas.png');
                    $foto_libreta = get_kit_image_url('kit_libreta_foto', 'images/kit-libretas.png');
                    $foto_morral = get_kit_image_url('kit_morral_foto', 'images/morral-haven-negro.jpg');
                    $foto_completo = get_kit_image_url('kit_completo_foto', 'images/morral-haven-beige.jpg');
                    ?>
                    <div class="kit-selector-card <?= $initial_price == 45000 ? 'selected' : '' ?>" data-price="45000" data-type="Kit Haven Básico">
                        <div style="margin-bottom: 0.6rem; width: 100%; height: 95px; border-radius: 12px; overflow: hidden; background: #F8FAFC; display: flex; align-items: center; justify-content: center;">
                            <img src="<?= $foto_termo ?>" alt="Termo" style="max-height: 85px; max-width: 90%; object-fit: contain;">
                        </div>
                        <h4 style="font-size: 1.05rem; color: var(--haven-dark); margin-bottom: 0.2rem;"><?= htmlspecialchars(get_site_config('kit_termo_titulo', 'Termo Reutilizable')) ?></h4>
                        <p style="font-size: 0.8rem; color: var(--haven-gray-text); margin-bottom: 0.4rem;"><?= htmlspecialchars(get_site_config('kit_termo_desc', 'Hidratación ecológica para caminatas a la escuela.')) ?></p>
                        <span class="badge badge-teal" style="font-size: 0.72rem;">Kit Escolar</span>
                    </div>

                    <!-- Libreta de Metas -->
                    <div class="kit-selector-card <?= $initial_price == 35000 ? 'selected' : '' ?>" data-price="35000" data-type="Kit Haven Básico">
                        <div style="margin-bottom: 0.6rem; width: 100%; height: 95px; border-radius: 12px; overflow: hidden; background: #F8FAFC; display: flex; align-items: center; justify-content: center;">
                            <img src="<?= $foto_libreta ?>" alt="Libreta" style="max-height: 85px; max-width: 90%; object-fit: contain;">
                        </div>
                        <h4 style="font-size: 1.05rem; color: var(--haven-dark); margin-bottom: 0.2rem;"><?= htmlspecialchars(get_site_config('kit_libreta_titulo', 'Libreta de Metas')) ?></h4>
                        <p style="font-size: 0.8rem; color: var(--haven-gray-text); margin-bottom: 0.4rem;"><?= htmlspecialchars(get_site_config('kit_libreta_desc', 'Bitácora de proyecto de vida y ejercicios de inglés.')) ?></p>
                        <span class="badge badge-purple" style="font-size: 0.72rem;">Kit Escolar</span>
                    </div>

                    <!-- Morral Escolar Haven -->
                    <div class="kit-selector-card <?= $initial_price == 75000 ? 'selected' : '' ?>" data-price="75000" data-type="Morral Escolar Haven">
                        <div style="margin-bottom: 0.6rem; width: 100%; height: 95px; border-radius: 12px; overflow: hidden; background: #F8FAFC; display: flex; align-items: center; justify-content: center;">
                            <img src="<?= $foto_morral ?>" alt="Morral" style="max-height: 85px; max-width: 90%; object-fit: contain;">
                        </div>
                        <h4 style="font-size: 1.05rem; color: var(--haven-dark); margin-bottom: 0.2rem;"><?= htmlspecialchars(get_site_config('kit_morral_titulo', 'Morral Escolar Haven')) ?></h4>
                        <p style="font-size: 0.8rem; color: var(--haven-gray-text); margin-bottom: 0.4rem;"><?= htmlspecialchars(get_site_config('kit_morral_desc', 'Mochila reforzada ergonómica con paleta oficial.')) ?></p>
                        <span class="badge badge-teal" style="font-size: 0.72rem; background: #DBEAFE; color: #1E40AF;">Dotación</span>
                    </div>

                    <!-- Kit Completo -->
                    <div class="kit-selector-card <?= $initial_price == 150000 ? 'selected' : '' ?>" data-price="150000" data-type="Kit Haven Completo">
                        <div style="margin-bottom: 0.6rem; width: 100%; height: 95px; border-radius: 12px; overflow: hidden; background: #F8FAFC; display: flex; align-items: center; justify-content: center;">
                            <img src="<?= $foto_completo ?>" alt="Kit Completo" style="max-height: 85px; max-width: 90%; object-fit: contain;">
                        </div>
                        <h4 style="font-size: 1.05rem; color: var(--haven-dark); margin-bottom: 0.2rem;"><?= htmlspecialchars(get_site_config('kit_completo_titulo', 'Kit Haven Completo + Morral')) ?></h4>
                        <p style="font-size: 0.8rem; color: var(--haven-gray-text); margin-bottom: 0.4rem;"><?= htmlspecialchars(get_site_config('kit_completo_desc', 'Morral + termo + libreta + útiles escolares + suéter.')) ?></p>
                        <span class="badge badge-coral" style="font-size: 0.72rem;">Impacto Integral</span>
                    </div>

                    <!-- Patrocinio 12 Meses -->
                    <div class="kit-selector-card <?= $initial_price == 1200000 ? 'selected' : '' ?>" data-price="1200000" data-type="Patrocinio Joven 12 Meses" style="grid-column: span 2;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 50px; height: 50px; border-radius: 14px; background: rgba(255, 187, 54, 0.2); color: #B7791F; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <?= haven_icon('award', '', 26) ?>
                            </div>
                            <div>
                                <h4 style="font-size: 1.05rem; color: var(--haven-dark); margin-bottom: 0.2rem;"><?= htmlspecialchars(get_site_config('donacion_patrocinio_titulo', 'Patrocinio Joven por 1 Año')) ?></h4>
                                <p style="font-size: 0.82rem; color: var(--haven-gray-text); margin: 0;"><?= htmlspecialchars(get_site_config('donacion_patrocinio_desc', 'Acompañamiento pedagógico anual completo en Campamento Haven, dotación de todos los kits y certificación.')) ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Desglose de Transparencia -->
                <div style="background: var(--haven-bg-alt); border-radius: 18px; padding: 1.8rem; border: 1px solid var(--haven-border);">
                    <h4 style="font-size: 1.1rem; color: var(--haven-dark); margin-bottom: 0.8rem; display: flex; align-items: center; gap: 0.5rem;">
                        <?= haven_icon('shield', '', 18) ?> Transparencia en tu Aporte:
                    </h4>
                    <p style="font-size: 0.88rem; color: var(--haven-gray-text); margin-bottom: 1.25rem;">
                        En Asociación Haven cada recurso se destina de manera verificable a las comunidades del Chocó:
                    </p>
                    <div style="display: flex; flex-direction: column; gap: 0.6rem; font-size: 0.88rem;">
                        <div style="display: flex; justify-content: space-between; font-weight: 600;">
                            <span>85% Dotación directa de kits y material pedagógico</span>
                            <span style="color: var(--haven-teal);">85%</span>
                        </div>
                        <div class="progress-bar-bg"><div class="progress-bar-fill" style="width: 85%;"></div></div>

                        <div style="display: flex; justify-content: space-between; font-weight: 600; margin-top: 0.4rem;">
                            <span>10% Movilidad y traslados móviles a escuelas rurales</span>
                            <span style="color: var(--haven-purple);">10%</span>
                        </div>
                        <div class="progress-bar-bg"><div class="progress-bar-fill" style="width: 10%; background: var(--haven-purple);"></div></div>

                        <div style="display: flex; justify-content: space-between; font-weight: 600; margin-top: 0.4rem;">
                            <span>5% Medición de impacto y certificación</span>
                            <span style="color: var(--haven-coral);">5%</span>
                        </div>
                        <div class="progress-bar-bg"><div class="progress-bar-fill" style="width: 5%; background: var(--haven-coral);"></div></div>
                    </div>
                </div>
            </div>

            <!-- Formulario de Aporte y Pasarela -->
            <div class="form-card" style="position: sticky; top: 110px;">
                <h3 style="font-size: 1.45rem; color: var(--haven-dark); margin-bottom: 0.4rem;">
                    2. Completa tu Donación
                </h3>
                <p style="font-size: 0.88rem; color: var(--haven-gray-light); margin-bottom: 1.8rem;">
                    Simulación de pago seguro para XAMPP y entorno web.
                </p>

                <form method="POST" action="">
                    <input type="hidden" name="tipo_donacion" id="donation_type" value="<?= htmlspecialchars($initial_type) ?>">

                    <div class="form-group">
                        <label class="form-label">Monto Voluntario de tu Aporte (COP) *</label>
                        <div style="position: relative;">
                            <span style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); font-weight: 800; color: var(--haven-gray-light);">$</span>
                            <input type="number" name="monto" id="donation_amount" required value="<?= $initial_price ?>" min="5000" step="5000" class="form-control" placeholder="Ingresa el valor con el que deseas aportar" style="padding-left: 2.2rem; font-size: 1.25rem; font-weight: 800; color: var(--haven-coral);">
                        </div>
                        <small style="color: var(--haven-gray-light); font-size: 0.78rem; margin-top: 0.25rem; display: block;">Puedes ajustar libremente la cantidad con la que deseas sumarte.</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nombre del Donante *</label>
                        <input type="text" name="donante_nombre" required class="form-control" placeholder="Tu nombre o empresa">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Correo Electrónico *</label>
                            <input type="email" name="donante_email" required class="form-control" placeholder="tu@email.com">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Teléfono / WhatsApp</label>
                            <input type="tel" name="donante_telefono" class="form-control" placeholder="+57 300 000 0000">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Canal de Pago Preferido</label>
                        <select name="metodo_pago" class="form-control">
                            <option value="Nequi">Nequi (311 789 4455)</option>
                            <option value="Daviplata">Daviplata (311 789 4455)</option>
                            <option value="Bancolombia">Bancolombia (Ahorros 829-192831-01)</option>
                            <option value="PSE">PSE / Débito Bancario</option>
                            <option value="Transferencia">Transferencia Bancaria Internacional</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Mensaje de aliento para los jóvenes (Opcional)</label>
                        <textarea name="mensaje" class="form-control" style="min-height: 80px;" placeholder="Muchos éxitos en el proceso formativo..."></textarea>
                    </div>

                    <div class="form-group" style="display: flex; align-items: center; gap: 0.6rem;">
                        <input type="checkbox" name="es_anonimo" id="anonimo" value="1">
                        <label for="anonimo" style="font-size: 0.85rem; color: var(--haven-gray-text); cursor: pointer;">Deseo que mi donación se registre de manera anónima en el reporte público.</label>
                    </div>

                    <button type="submit" class="btn btn-coral btn-lg btn-pulse" style="width: 100%; justify-content: center;">
                        <span>Confirmar Mi Aporte Solidario</span>
                        <?= haven_icon('arrow-right', '', 18) ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
