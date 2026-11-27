<?php
/**
 * ASOCIACIÓN HAVEN - WIDGET DE INTELIGENCIA ARTIFICIAL FLOTANTE (HAVEN AI)
 * Bot interactivo flotante con respuestas automatizadas sobre programas,
 * voluntariado, donaciones, kits escolares, metodología y contacto.
 */
?>
<!-- Botón Flotante del Chatbot (Burbuja Esférica 3D Arrastrable) -->
<div class="haven-ai-launcher" id="havenAiLauncher" title="Arrastra para mover o haz clic para conversar con Haven IA">
    <div class="ai-launcher-body-wrapper" id="aiDraggableBubble">
        <button class="ai-launcher-btn" id="aiLauncherBtn" aria-label="Abrir Haven IA">
            <div class="ai-robot-character">
                <!-- Antena de Robot con Sensor Luminoso -->
                <div class="ai-orb-antenna">
                    <span class="ai-antenna-tip"></span>
                    <span class="ai-antenna-rod"></span>
                </div>
                <img src="<?= ASSETS_URL ?>images/robot-haven-orb.png?v=<?= time() ?>" alt="Haven IA Orb" class="ai-robot-3d-img" id="aiRobotImg">
            </div>
            <span class="ai-btn-icon-close" style="display: none;">
                <?= haven_icon('x', '', 20) ?>
            </span>
        </button>
        <div class="ai-launcher-badge notranslate" id="aiLauncherBadge" translate="no">
            <span id="aiBadgeText">Haven IA</span>
        </div>
    </div>
</div>

<!-- Ventana Flotante del Chatbot -->
<div class="haven-ai-window" id="havenAiWindow" style="display: none;" role="dialog" aria-labelledby="aiChatTitle">
    <!-- Encabezado del Chat (Solo el Logo de Haven) -->
    <div class="ai-window-header">
        <div class="ai-header-info">
            <div class="ai-avatar">
                <img src="<?= ASSETS_URL ?>images/logo-haven-transparent.png" alt="Logo Asociación Haven" style="width: 100%; height: 100%; object-fit: contain;">
                <span class="ai-status-dot" title="En línea"></span>
            </div>
            <div>
                <h4 id="aiChatTitle" class="ai-title"><span class="notranslate" translate="no">Haven</span> IA &bull; Asistente</h4>
                <p class="ai-subtitle" id="aiContextSubtitle">Orientación interactiva <span class="notranslate" translate="no">Haven</span></p>
            </div>
        </div>
        <button class="ai-close-btn" id="aiCloseBtn" aria-label="Cerrar chat">
            <?= haven_icon('x', '', 18) ?>
        </button>
    </div>

    <!-- Área de Mensajes -->
    <div class="ai-window-body" id="aiMessagesContainer">
        <!-- Mensaje de Bienvenida Contextual del Bot (Avatar con Logo Haven) -->
        <div class="ai-message bot">
            <div class="ai-message-avatar">
                <img src="<?= ASSETS_URL ?>images/logo-haven-transparent.png" alt="Logo Haven" style="width: 100%; height: 100%; object-fit: contain; padding: 2px;">
            </div>
            <div class="ai-message-bubble" id="aiWelcomeBubble">
                <p>¡Hola! Soy <strong class="notranslate" translate="no">Haven IA</strong>, tu asistente virtual de la <strong>Asociación <span class="notranslate" translate="no">Haven</span></strong>.</p>
                <p style="margin-top: 0.4rem;">¿En qué puedo orientarte hoy? Selecciona una opción o escribe tu pregunta:</p>
            </div>
        </div>

        <!-- Botones de Acceso Rápido / Preguntas Frecuentes -->
        <div class="ai-quick-topics" id="aiQuickTopics">
            <button type="button" class="ai-topic-chip" data-query="¿Qué es el Campamento Haven?">
                <?= haven_icon('award', '', 13) ?> Campamento Haven
            </button>
            <button type="button" class="ai-topic-chip" data-query="¿Cómo puedo ser voluntario?">
                <?= haven_icon('users', '', 13) ?> Ser Voluntario
            </button>
            <button type="button" class="ai-topic-chip" data-query="¿Cómo donar o apadrinar un Kit?">
                <?= haven_icon('heart', '', 13) ?> Apadrinar Kits
            </button>
            <button type="button" class="ai-topic-chip" data-query="¿Dónde operan y cómo contactar?">
                <?= haven_icon('map-pin', '', 13) ?> Sedes y Contacto
            </button>
        </div>
    </div>

    <!-- Formulario de Entrada de Texto -->
    <form class="ai-window-footer" id="aiChatForm">
        <input 
            type="text" 
            id="aiUserInput" 
            class="ai-chat-input" 
            placeholder="Escribe tu pregunta aquí..." 
            autocomplete="off"
            maxlength="250"
            required
        >
        <button type="submit" class="ai-send-btn" id="aiSendBtn" aria-label="Enviar pregunta">
            <?= haven_icon('send', '', 16) ?>
        </button>
    </form>
</div>
