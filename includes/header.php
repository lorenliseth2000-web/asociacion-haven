<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/icons.php';

$db_status = check_db_connection();
$flash = get_flash_message();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' | ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE ?></title>
    <meta name="description" content="Organización social para ampliar el acceso a educación, desarrollo personal y oportunidades para niños y jóvenes en comunidades rurales del Chocó y Colombia.">
    <link rel="icon" type="image/png" href="<?= ASSETS_URL ?>images/logo-haven.png">

    <!-- Tipografía Google Fonts Oficial -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Preconexión Ultra-Rápida a los Servidores de Traducción de Google -->
    <link rel="preconnect" href="https://translate.googleapis.com">
    <link rel="preconnect" href="https://translate.google.com">
    <link rel="dns-prefetch" href="https://translate.googleapis.com">
    <link rel="dns-prefetch" href="https://translate.google.com">

    <!-- Estilos Principales -->
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/style.css?v=<?= time() ?>">

    <!-- Motor Pre-carga de Traducción Instantánea de Alta Velocidad -->
    <script>
        // Si el usuario tiene un idioma activo diferente a español, evitar flash de texto original
        (function() {
            var savedLang = localStorage.getItem('haven_lang');
            if (savedLang && savedLang !== 'es') {
                var cVal = '/es/' + savedLang;
                document.cookie = 'googtrans=' + cVal + '; path=/;';
                
                // Suavizar renderizado durante 180ms para que aparezca ya traducido
                var style = document.createElement('style');
                style.id = 'haven-fast-trans-style';
                style.innerHTML = 'html.translating body { opacity: 0; } html.translated body { opacity: 1; transition: opacity 0.15s ease-in; }';
                document.head.appendChild(style);
                document.documentElement.classList.add('translating');

                setTimeout(function() {
                    document.documentElement.classList.remove('translating');
                    document.documentElement.classList.add('translated');
                }, 200);
            }
        })();

        function googleTranslateElementInit() {
            try {
                new google.translate.TranslateElement({
                    pageLanguage: 'es',
                    autoDisplay: false,
                    multilanguagePage: true
                }, 'google_translate_element');
            } catch(e) {}

            document.documentElement.classList.remove('translating');
            document.documentElement.classList.add('translated');
        }
    </script>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</head>
<body>

<?php if (!$db_status['connected'] && (($_SERVER['HTTP_HOST'] ?? '') === 'localhost' || strpos($_SERVER['HTTP_HOST'] ?? '', '127.0.0.1') !== false)): ?>
    <!-- Alerta Informativa XAMPP para el usuario local -->
    <div style="background: linear-gradient(90deg, #5B2383, #00A89D); color: #FFFFFF; padding: 0.65rem 1.5rem; text-align: center; font-size: 0.88rem; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 0.75rem;">
        <?= haven_icon('shield', '', 18) ?>
        <span>Recuerda activar Apache y MySQL en tu panel de control de <strong>XAMPP</strong>.</span>
        <a href="<?= BASE_URL ?>install.php" style="background: #F6B22B; color: #0F172A; padding: 0.25rem 0.85rem; border-radius: 20px; text-decoration: none; font-size: 0.8rem; font-weight: 700; display: inline-flex; align-items: center; gap: 0.4rem;">
            <span>Instalar Base de Datos</span>
            <?= haven_icon('arrow-right', '', 14) ?>
        </a>
    </div>
<?php endif; ?>

<!-- Barra de Navegación Principal -->
<header class="haven-navbar">
    <div class="container nav-container">
        <a href="<?= BASE_URL ?>index.php" class="nav-brand">
            <img src="<?= ASSETS_URL ?>images/logo-haven-transparent.png" alt="Logo de Asociación Haven" class="nav-logo-img">
            <div class="nav-brand-text">
                <span class="nav-brand-prefix">Asociación</span>
                <span class="nav-brand-title notranslate" translate="no">Haven</span>
            </div>
        </a>

        <ul class="nav-menu" id="navMenu">
            <li><a href="<?= BASE_URL ?>index.php" class="nav-link <?= is_active('index') ?>">Inicio</a></li>
            <li><a href="<?= BASE_URL ?>nosotros.php" class="nav-link <?= is_active('nosotros') ?>">Nosotros</a></li>
            <li><a href="<?= BASE_URL ?>programas.php" class="nav-link <?= is_active('programas') ?>">Programas</a></li>
            <li><a href="<?= BASE_URL ?>oportunidades.php" class="nav-link <?= is_active('oportunidades') ?> notranslate" translate="no">Convocatorias</a></li>
            <li><a href="<?= BASE_URL ?>contacto.php" class="nav-link <?= is_active('contacto') ?>">Contacto</a></li>
        </ul>

        <div class="nav-actions">
            <!-- Selector Universal de Idiomas Global (Compacto y Protegido) -->
            <div class="haven-lang-switch notranslate" id="langSwitch" translate="no">
                <button type="button" class="lang-btn active" data-lang="es" title="Español (Original)">
                    <span class="lang-code">ES</span>
                </button>
                <span class="lang-separator">|</span>
                <button type="button" class="lang-btn" data-lang="en" title="English">
                    <span class="lang-code">EN</span>
                </button>
                <span class="lang-separator">|</span>
                <div class="lang-more-dropdown">
                    <button type="button" class="lang-btn lang-globe-btn" id="langDropdownTrigger" title="Más idiomas / More languages" aria-haspopup="true">
                        <?= haven_icon('globe', '', 12) ?>
                        <span class="lang-code" id="currentCustomLangLabel">Mundo</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                    <div class="lang-menu-dropdown" id="langMenuDropdown" style="display: none;">
                        <div class="lang-dropdown-header">Idiomas Globales</div>
                        <div class="lang-dropdown-list">
                            <button type="button" class="lang-dropdown-item" data-lang="fr"><span class="lang-flag">🇫🇷</span> Français</button>
                            <button type="button" class="lang-dropdown-item" data-lang="pt"><span class="lang-flag">🇧🇷</span> Português</button>
                            <button type="button" class="lang-dropdown-item" data-lang="de"><span class="lang-flag">🇩🇪</span> Deutsch</button>
                            <button type="button" class="lang-dropdown-item" data-lang="it"><span class="lang-flag">🇮🇹</span> Italiano</button>
                            <button type="button" class="lang-dropdown-item" data-lang="zh-CN"><span class="lang-flag">🇨🇳</span> 简体中文 (Chino)</button>
                            <button type="button" class="lang-dropdown-item" data-lang="ja"><span class="lang-flag">🇯🇵</span> 日本語 (Japonés)</button>
                            <button type="button" class="lang-dropdown-item" data-lang="ko"><span class="lang-flag">🇰🇷</span> 한국어 (Coreano)</button>
                            <button type="button" class="lang-dropdown-item" data-lang="ar"><span class="lang-flag">🇸🇦</span> العربية (Árabe)</button>
                            <button type="button" class="lang-dropdown-item" data-lang="ru"><span class="lang-flag">🇷🇺</span> Русский (Ruso)</button>
                            <button type="button" class="lang-dropdown-item" data-lang="hi"><span class="lang-flag">🇮🇳</span> हिन्दी (Hindi)</button>
                            <button type="button" class="lang-dropdown-item" data-lang="nl"><span class="lang-flag">🇳🇱</span> Nederlands</button>
                            <button type="button" class="lang-dropdown-item" data-lang="sv"><span class="lang-flag">🇸🇪</span> Svenska</button>
                            <button type="button" class="lang-dropdown-item" data-lang="tr"><span class="lang-flag">🇹🇷</span> Türkçe</button>
                            <button type="button" class="lang-dropdown-item" data-lang="pl"><span class="lang-flag">🇵🇱</span> Polski</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenedor oculto del motor de traducción de Google -->
            <div id="google_translate_element" style="display: none;"></div>

            <a href="<?= BASE_URL ?>donaciones.php" class="btn btn-coral btn-sm btn-pulse notranslate" translate="no" style="padding: 0.6rem 1.2rem;">
                <?= haven_icon('heart', '', 16) ?>
                <span>Donar / Kits</span>
            </a>

            <button class="nav-toggle-btn" id="navToggle" aria-label="Abrir menú" style="display: none;">
                <?= haven_icon('layers', '', 24) ?>
            </button>
        </div>
    </div>
</header>


<?php if ($flash): ?>
    <div class="container" style="margin-top: 1.5rem;">
        <div class="toast <?= $flash['type'] ?>" style="position: static; width: 100%; max-width: 100%; margin-bottom: 1rem;">
            <div><?= haven_icon($flash['type'] === 'success' ? 'check-circle' : 'shield', '', 20) ?></div>
            <div><?= $flash['message'] ?></div>
        </div>
    </div>
<?php endif; ?>
