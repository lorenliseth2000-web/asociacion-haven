<!-- Footer Institucional Asociación Haven -->
<footer class="haven-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div style="display: flex; align-items: center; gap: 0.85rem; margin-bottom: 1.25rem;">
                    <img src="<?= ASSETS_URL ?>images/logo-haven-transparent.png" alt="Haven Logo" style="height: 52px; width: auto; filter: drop-shadow(0 4px 10px rgba(0,0,0,0.3));">
                    <h3 class="footer-brand-title" style="margin-bottom: 0;">Asociación <span>Haven</span></h3>
                </div>
                <p class="footer-tagline">
                    “<?= SITE_TAGLINE ?>”
                </p>
                <p style="font-size: 0.88rem; color: #C3B4D3; line-height: 1.6;">
                    Organización social dedicada a ampliar el acceso a educación, desarrollo personal y conexión con oportunidades para niños, adolescentes y jóvenes rurales.
                </p>
                <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem;">
                    <span style="background: rgba(67, 34, 120, 0.6); border: 1px solid rgba(255, 255, 255, 0.15); color: #fff; padding: 0.35rem 0.85rem; border-radius: 20px; font-size: 0.78rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.4rem;">
                        <?= haven_icon('map-pin', '', 14) ?> Chocó, Colombia
                    </span>
                    <span style="background: rgba(20, 190, 189, 0.25); border: 1px solid rgba(20, 190, 189, 0.4); color: #fff; padding: 0.35rem 0.85rem; border-radius: 20px; font-size: 0.78rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.4rem;">
                        <?= haven_icon('truck', '', 14) ?> Modelo Móvil
                    </span>
                </div>
            </div>

            <div>
                <h4 class="footer-heading">Líneas de Acción</h4>
                <ul class="footer-links">
                    <li><a href="<?= BASE_URL ?>programas.php">Portafolio de Programas</a></li>
                    <li><a href="<?= BASE_URL ?>campamento.php">Campamento Haven (Piloto 12M)</a></li>
                    <li><a href="<?= BASE_URL ?>programas.php#tech">Haven Tech Rural</a></li>
                    <li><a href="<?= BASE_URL ?>programas.php#bienestar">Semillas de Bienestar</a></li>
                    <li><a href="<?= BASE_URL ?>donaciones.php">Kit Haven de Oportunidades</a></li>
                    <li><a href="<?= BASE_URL ?>oportunidades.php">Red de Conexiones & Becas</a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-heading notranslate" translate="no">Convocatorias & Aliados</h4>
                <ul class="footer-links">
                    <li><a href="<?= BASE_URL ?>oportunidades.php" class="notranslate" translate="no">Convocatorias Abiertas</a></li>
                    <li><a href="<?= BASE_URL ?>donaciones.php">Apadrinar Kit Escolar</a></li>
                    <li><a href="<?= BASE_URL ?>contacto.php">Postular Escuela Rural</a></li>
                    <li><a href="<?= BASE_URL ?>verificar-certificado.php">Verificar Certificado Oficial</a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-heading">Territorio & Contacto</h4>
                <p style="font-size: 0.9rem; color: #94A3B8; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                    <?= haven_icon('map-pin', '', 16) ?> <?= SITE_LOCATION ?>
                </p>
                <p style="font-size: 0.9rem; color: #94A3B8; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                    <?= haven_icon('mail', '', 16) ?> <?= SITE_EMAIL ?>
                </p>
                <p style="font-size: 0.9rem; color: #94A3B8; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <?= haven_icon('phone', '', 16) ?> <?= SITE_PHONE ?>
                </p>
                <a href="<?= BASE_URL ?>donaciones.php" class="btn btn-yellow btn-sm" style="width: 100%; font-weight: 700;">
                    <?= haven_icon('heart', '', 16) ?>
                    <span>Apoyar a la Juventud Rural</span>
                </a>
            </div>
        </div>

        <div class="footer-bottom">
            <div>
                &copy; <?= date('Y') ?> <strong>Asociación Haven</strong>. Todos los derechos reservados.
            </div>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <span>Desarrollo Social Sostenible &bull; Chocó hacia el mundo</span>
                <span>&bull;</span>
                <a href="<?= BASE_URL ?>admin/login.php" style="color: var(--haven-gray-light); text-decoration: none; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 4px;" title="Acceso para la Directora / Administración">
                    <?= haven_icon('lock', '', 12) ?>
                    <span>Portal de Gestión</span>
                </a>
            </div>
        </div>
    </div>
</footer>

<!-- Modal Lightbox de Zoom de Productos Haven -->
<div class="product-lightbox-modal" id="productLightboxModal" style="display: none;" role="dialog" aria-modal="true">
    <div class="lightbox-backdrop" id="lightboxBackdrop"></div>
    <div class="lightbox-dialog">
        <button class="lightbox-close-btn" id="lightboxCloseBtn" aria-label="Cerrar visor">
            <?= haven_icon('x', '', 22) ?>
        </button>
        <div class="lightbox-header">
            <h3 id="lightboxProductTitle" class="lightbox-title">Detalle del Producto Haven</h3>
            <span class="lightbox-tip">Usa la rueda del mouse o haz doble clic para hacer zoom</span>
        </div>
        <div class="lightbox-image-viewport" id="lightboxViewport">
            <img src="" alt="" id="lightboxImg" class="lightbox-img">
        </div>
        <div class="lightbox-controls">
            <button type="button" class="lightbox-ctrl-btn" id="zoomOutBtn" title="Reducir">-</button>
            <span id="zoomLevelText" class="zoom-level-indicator">100%</span>
            <button type="button" class="lightbox-ctrl-btn" id="zoomInBtn" title="Aumentar">+</button>
            <button type="button" class="lightbox-ctrl-btn" id="zoomResetBtn" title="Restablecer">Restablecer</button>
        </div>
    </div>
</div>

<!-- Widget IA Flotante Haven -->
<?php require_once __DIR__ . '/chatbot.php'; ?>

<!-- Scripts JavaScript -->
<script src="<?= ASSETS_URL ?>js/main.js?v=<?= time() ?>"></script>

</body>
</html>
