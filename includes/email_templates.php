<?php
/**
 * ASOCIACIÓN HAVEN - HELPER DE CORREOS INSTITUCIONALES CON MARCA DE AGUA
 * Diseñado con estándares corporativos internacionales para ONGs.
 * Incluye marca de agua translúcida, cintillo de colores del logo,
 * membrete oficial, tipografía web segura y pie legal de privacidad.
 */

require_once __DIR__ . '/../config/config.php';

/**
 * Genera el HTML completo de un correo institucional de la Asociación Haven.
 */
function get_haven_email_template($destinatario_nombre, $asunto, $cuerpo_html, $opciones = []) {
    $boton_texto = $opciones['boton_texto'] ?? null;
    $boton_url = $opciones['boton_url'] ?? null;
    $tipo_comunicado = $opciones['tipo'] ?? 'Comunicado Institucional';
    $folio = $opciones['folio'] ?? ('HAVEN-' . date('Y') . '-' . strtoupper(substr(md5(uniqid()), 0, 5)));

    $logo_url = BASE_URL . 'assets/images/logo-haven-transparent.png';

    ob_start();
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($asunto) ?></title>
<style>
    body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
    img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
</style>
</head>
<body style="margin: 0; padding: 0; background-color: #F4F6F9; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #2B184F;">

<center style="width: 100%; background-color: #F4F6F9; padding: 30px 10px;">
    <!-- Contenedor Maestro -->
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 620px; background-color: #FFFFFF; border-radius: 18px; overflow: hidden; box-shadow: 0 12px 35px rgba(43, 24, 79, 0.08); border: 1px solid #E2E8F0;">
        
        <!-- Barra de Identidad Cromática Haven -->
        <tr>
            <td style="height: 6px; background: linear-gradient(90deg, #432278 0%, #14BEBD 35%, #FFBB36 70%, #EB4932 100%);"></td>
        </tr>

        <!-- Membrete Institucional Superior -->
        <tr>
            <td style="padding: 28px 36px 20px 36px; background-color: #FFFFFF; border-bottom: 1px solid #F1F5F9;">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td align="left" valign="middle">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td valign="middle" style="padding-right: 14px;">
                                        <img src="<?= $logo_url ?>" alt="Asociación Haven" width="52" style="width: 52px; max-width: 52px; height: auto; display: block;">
                                    </td>
                                    <td valign="middle">
                                        <div style="font-size: 19px; font-weight: 800; color: #432278; line-height: 1.1; letter-spacing: -0.01em;">
                                            Asociación <span style="color: #14BEBD;">Haven</span>
                                        </div>
                                        <div style="font-size: 11px; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.06em; margin-top: 3px;">
                                            Educación &amp; Oportunidades &bull; Chocó
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td align="right" valign="middle">
                            <span style="display: inline-block; padding: 5px 12px; background-color: #F3E8FF; color: #432278; font-size: 11px; font-weight: 700; border-radius: 20px; letter-spacing: 0.04em; text-transform: uppercase;">
                                <?= htmlspecialchars($tipo_comunicado) ?>
                            </span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- CUERPO PRINCIPAL CON MARCA DE AGUA DE FONDO -->
        <tr>
            <td style="position: relative; padding: 36px 36px 30px 36px; background-color: #FFFFFF; background-image: url('<?= $logo_url ?>'); background-repeat: no-repeat; background-position: center center; background-size: 260px auto;">
                
                <!-- Capa translúcida que garantiza lectura nítida sobre la marca de agua -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: rgba(255, 255, 255, 0.94); border-radius: 12px; padding: 10px;">
                    <tr>
                        <td>
                            <!-- Saludo Oficial -->
                            <div style="font-size: 15px; color: #64748B; margin-bottom: 6px; font-weight: 600;">
                                Estimado(a) <strong style="color: #2B184F;"><?= htmlspecialchars($destinatario_nombre) ?></strong>,
                            </div>

                            <!-- Título del Asunto -->
                            <h1 style="margin: 0 0 18px 0; font-size: 22px; font-weight: 800; color: #432278; line-height: 1.3;">
                                <?= htmlspecialchars($asunto) ?>
                            </h1>

                            <!-- Mensaje Central -->
                            <div style="font-size: 15px; line-height: 1.7; color: #334155;">
                                <?= $cuerpo_html ?>
                            </div>

                            <?php if ($boton_texto && $boton_url): ?>
                            <!-- Botón de Acción Principal -->
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="margin: 28px 0 10px 0;">
                                <tr>
                                    <td align="center" style="border-radius: 10px; background: linear-gradient(135deg, #FFBB36 0%, #FFA800 100%);">
                                        <a href="<?= htmlspecialchars($boton_url) ?>" target="_blank" style="font-size: 14px; font-weight: 700; color: #2B184F; text-decoration: none; padding: 13px 26px; border-radius: 10px; display: inline-block; border: 1px solid #F59E0B; text-transform: uppercase; letter-spacing: 0.04em;">
                                            <?= htmlspecialchars($boton_texto) ?> &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            <?php endif; ?>

                            <!-- Folio / Referencia Institucional -->
                            <div style="margin-top: 30px; padding-top: 18px; border-top: 1px dashed #CBD5E1; font-size: 11px; color: #94A3B8;">
                                <strong>Folio de Registro Institucional:</strong> <?= htmlspecialchars($folio) ?> &bull; <?= date('d/m/Y H:i') ?>
                            </div>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>

        <!-- FIRMA OFICIAL CORPORATIVA DE LA ORGANIZACIÓN -->
        <tr>
            <td style="padding: 24px 36px; background-color: #FAF5FF; border-top: 1px solid #E9D5FF;">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td valign="top" style="width: 58px; padding-right: 14px;">
                            <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #432278 0%, #14BEBD 100%); text-align: center; line-height: 50px; color: #FFFFFF; font-weight: 800; font-size: 18px;">
                                AH
                            </div>
                        </td>
                        <td valign="top">
                            <div style="font-size: 15px; font-weight: 800; color: #432278; line-height: 1.2;">
                                Equipo de Dirección &amp; Coordinación
                            </div>
                            <div style="font-size: 12px; color: #14BEBD; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 2px;">
                                Asociación Haven &bull; Colombia
                            </div>
                            <div style="font-size: 12px; color: #64748B; margin-top: 5px; line-height: 1.5;">
                                &ldquo;<?= SITE_TAGLINE ?>&rdquo;<br>
                                <strong>Email Oficial:</strong> <a href="mailto:asociacionhaven@gmail.com" style="color: #432278; text-decoration: none; font-weight: 600;">asociacionhaven@gmail.com</a><br>
                                <strong>Sede Territorial:</strong> <?= SITE_LOCATION ?> &bull; <strong>Línea:</strong> <?= SITE_PHONE ?>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- PIE LEGAL / AVISO DE CONFIDENCIALIDAD -->
        <tr>
            <td style="padding: 22px 36px; background-color: #2B184F; color: #C3B4D3; text-align: center; font-size: 11px; line-height: 1.6;">
                <div style="margin-bottom: 8px;">
                    &copy; <?= date('Y') ?> <strong>Asociación Haven</strong>. Organización de impacto social para la niñez y juventud rural.
                </div>
                <div style="font-size: 10px; color: #94A3B8; max-width: 500px; margin: 0 auto;">
                    <strong>Aviso de Privacidad:</strong> Este mensaje y sus anexos son confidenciales y dirigidos exclusivamente al destinatario oficial. Si ha recibido este correo por error, favor notificarlo a asociacionhaven@gmail.com y eliminarlo de forma definitiva.
                </div>
            </td>
        </tr>

    </table>
</center>

</body>
</html>
    <?php
    return ob_get_clean();
}
