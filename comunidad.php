<?php
$page_title = 'Voz de la Comunidad — Espacio de Participación Juvenil & Social';
require_once __DIR__ . '/includes/header.php';

$tab_activa = clean_input($_GET['tab'] ?? 'encuestas');
$mensaje_exito = null;
$mensaje_error = null;

// PROCESAR RESPUESTA A ENCUESTA
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'votar_encuesta') {
    $encuesta_id = intval($_POST['encuesta_id'] ?? 0);
    $pregunta_id = intval($_POST['pregunta_id'] ?? 0);
    $opcion_id = intval($_POST['opcion_id'] ?? 0);
    $rango_edad = clean_input($_POST['rango_edad'] ?? '14 a 17 años');
    $municipio = clean_input($_POST['municipio'] ?? 'Quibdó');
    $zona = clean_input($_POST['zona'] ?? 'Rural');

    if ($encuesta_id > 0 && $pregunta_id > 0 && $opcion_id > 0) {
        if ($db_connected && $pdo) {
            try {
                // Registrar voto individual anónimo para analítica
                $stmt_voto = $pdo->prepare("INSERT INTO encuestas_respuestas (encuesta_id, pregunta_id, opcion_id, rango_edad, municipio, zona) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt_voto->execute([$encuesta_id, $pregunta_id, $opcion_id, $rango_edad, $municipio, $zona]);

                // Incrementar contador en la opción
                $stmt_up_opcion = $pdo->prepare("UPDATE encuestas_opciones SET votos = votos + 1 WHERE id = ?");
                $stmt_up_opcion->execute([$opcion_id]);

                // Incrementar total en la encuesta
                $stmt_up_encuesta = $pdo->prepare("UPDATE encuestas_comunidad SET total_votos = total_votos + 1 WHERE id = ?");
                $stmt_up_encuesta->execute([$encuesta_id]);

                $mensaje_exito = "¡Gracias por alzar tu voz! Tu opinión ha sido contabilizada con éxito para orientar las acciones comunitarias de Asociación Haven.";
                $tab_activa = 'resultados';
            } catch (Exception $e) {
                $mensaje_error = "Error al registrar tu voto: " . $e->getMessage();
            }
        } else {
            $mensaje_exito = "¡Tu voz ha sido escuchada! En modo demostración tu respuesta ha sido registrada exitosamente.";
            $tab_activa = 'resultados';
        }
    } else {
        $mensaje_error = "Por favor selecciona una opción para enviar tu respuesta.";
    }
}

// PROCESAR NUEVA PROPUESTA CIUDADANA
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'nueva_propuesta') {
    $titulo = clean_input($_POST['titulo'] ?? '');
    $categoria = clean_input($_POST['categoria'] ?? 'Educación');
    $problematica = clean_input($_POST['problematica'] ?? '');
    $solucion_propuesta = clean_input($_POST['solucion_propuesta'] ?? '');
    $autor_alias = clean_input($_POST['autor_alias'] ?? 'Joven Participante');
    $municipio = clean_input($_POST['municipio'] ?? 'Quibdó');
    $zona = clean_input($_POST['zona'] ?? 'Rural');

    if (!empty($titulo) && !empty($problematica) && !empty($solucion_propuesta)) {
        if ($db_connected && $pdo) {
            try {
                $stmt_prop = $pdo->prepare("INSERT INTO propuestas_ciudadanas (titulo, categoria, problematica, solucion_propuesta, autor_alias, municipio, zona, votos_apoyo, estado) VALUES (?, ?, ?, ?, ?, ?, ?, 1, 'Recibida')");
                $stmt_prop->execute([$titulo, $categoria, $problematica, $solucion_propuesta, $autor_alias, $municipio, $zona]);
                $mensaje_exito = "¡Propuesta postulada con éxito! El equipo de Asociación Haven revisará tu iniciativa en el próximo comité comunitario.";
                $tab_activa = 'propuestas';
            } catch (Exception $e) {
                $mensaje_error = "Error al enviar la propuesta: " . $e->getMessage();
            }
        } else {
            $mensaje_exito = "¡Propuesta recibida en modo demostrativo! Tu aporte nutre la visión de desarrollo del territorio.";
            $tab_activa = 'propuestas';
        }
    } else {
        $mensaje_error = "Por favor completa el título, la problemática identificada y tu propuesta de solución.";
    }
}

// PROCESAR APOYO / LIKE A PROPUESTA
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'apoyar_propuesta') {
    $propuesta_id = intval($_POST['propuesta_id'] ?? 0);
    if ($propuesta_id > 0 && $db_connected && $pdo) {
        try {
            $stmt_apoyo = $pdo->prepare("UPDATE propuestas_ciudadanas SET votos_apoyo = votos_apoyo + 1 WHERE id = ?");
            $stmt_apoyo->execute([$propuesta_id]);
            $mensaje_exito = "¡Has respaldado esta propuesta comunitaria con éxito!";
            $tab_activa = 'propuestas';
        } catch (Exception $e) {}
    }
}

// CARGA DE DATOS PARA LAS VISTAS
$encuestas = [];
$propuestas = [];
$iniciativas = [];

if ($db_connected && $pdo) {
    try {
        // Cargar encuestas con sus preguntas y opciones
        $stmt_enc = $pdo->query("SELECT * FROM encuestas_comunidad WHERE estado = 'Activa' ORDER BY destacada DESC, id DESC");
        $encuestas_raw = $stmt_enc->fetchAll();

        foreach ($encuestas_raw as $enc) {
            $stmt_preg = $pdo->prepare("SELECT * FROM encuestas_preguntas WHERE encuesta_id = ? ORDER BY orden ASC");
            $stmt_preg->execute([$enc['id']]);
            $preguntas = $stmt_preg->fetchAll();

            foreach ($preguntas as &$preg) {
                $stmt_opc = $pdo->prepare("SELECT * FROM encuestas_opciones WHERE pregunta_id = ? ORDER BY orden ASC");
                $stmt_opc->execute([$preg['id']]);
                $preg['opciones'] = $stmt_opc->fetchAll();
            }
            $enc['preguntas'] = $preguntas;
            $encuestas[] = $enc;
        }

        // Cargar propuestas
        $stmt_p = $pdo->query("SELECT * FROM propuestas_ciudadanas ORDER BY votos_apoyo DESC, id DESC LIMIT 20");
        $propuestas = $stmt_p->fetchAll();

        // Cargar iniciativas de seguimiento
        $stmt_i = $pdo->query("SELECT * FROM iniciativas_seguimiento ORDER BY fecha_actualizacion DESC LIMIT 10");
        $iniciativas = $stmt_i->fetchAll();
    } catch (Exception $e) {}
}

// Fallback Demostrativo si la BD aún no tiene registros
if (empty($encuestas)) {
    $encuestas = [
        [
            'id' => 1,
            'titulo' => '¿Qué habilidad consideras más urgente desarrollar para tu futuro en el territorio?',
            'categoria' => 'Educación',
            'descripcion' => 'Tu opinión define los nuevos módulos del Campamento Haven y talleres extracurriculares en las comunidades del Chocó.',
            'icono' => 'book',
            'total_votos' => 84,
            'preguntas' => [
                [
                    'id' => 1,
                    'pregunta' => '¿Cuál de estas áreas consideras que te abriría más puertas laborales o académicas?',
                    'opciones' => [
                        ['id' => 1, 'opcion_texto' => 'Inglés conversacional y funcional aplicado al trabajo', 'votos' => 36],
                        ['id' => 2, 'opcion_texto' => 'Programación de software y creación de contenido digital', 'votos' => 24],
                        ['id' => 3, 'opcion_texto' => 'Emprendimiento local y formulación de proyectos productivos', 'votos' => 15],
                        ['id' => 4, 'opcion_texto' => 'Oratoria, liderazgo público y sustentación de ideas', 'votos' => 9]
                    ]
                ]
            ]
        ],
        [
            'id' => 2,
            'titulo' => 'Conectividad & Herramientas Digitales: ¿Cómo accedes a información formativa?',
            'categoria' => 'Tecnología y Conectividad',
            'descripcion' => 'Evaluamos las barreras tecnológicas en corregimientos rurales para el despliegue de aulas móviles Haven Tech.',
            'icono' => 'cpu',
            'total_votos' => 62,
            'preguntas' => [
                [
                    'id' => 2,
                    'pregunta' => '¿Cuál es la principal dificultad para estudiar o investigar en tu comunidad?',
                    'opciones' => [
                        ['id' => 5, 'opcion_texto' => 'Falta de señal o internet constante en la vereda/municipio', 'votos' => 38],
                        ['id' => 6, 'opcion_texto' => 'Carencia de computadores o tablets funcionales en el colegio', 'votos' => 14],
                        ['id' => 7, 'opcion_texto' => 'Cortes frecuentes de fluido eléctrico', 'votos' => 8],
                        ['id' => 8, 'opcion_texto' => 'Falta de guías o material pedagógico actualizado', 'votos' => 2]
                    ]
                ]
            ]
        ]
    ];
}

if (empty($propuestas)) {
    $propuestas = [
        [
            'id' => 1,
            'titulo' => 'Aulas offline con bibliotecas digitales cargadas en tablets',
            'categoria' => 'Tecnología y Conectividad',
            'problematica' => 'En las veredas del río Atrato la señal de internet es casi nula y los estudiantes no pueden consultar información para tareas.',
            'solucion_propuesta' => 'Instalar servidores locales con contenidos de Wikipedia educativa, Khan Academy y cursos de inglés descargados en las tablets del Kit Haven.',
            'autor_alias' => 'Líder Juvenil Tadó',
            'municipio' => 'Tadó',
            'zona' => 'Rural',
            'votos_apoyo' => 28,
            'estado' => 'Iniciativa en Marcha',
            'comentario_asociacion' => 'Propuesta aprobada para el piloto Haven Tech Rural en la fase comunitaria 2026.'
        ],
        [
            'id' => 2,
            'titulo' => 'Círculos de oratoria y debate entre colegios rurales del Chocó',
            'categoria' => 'Educación',
            'problematica' => 'Muchos jóvenes con excelente talento temen expresarse en público o ante jurados de becas universitarias por timidez.',
            'solucion_propuesta' => 'Realizar olimpiadas intercolegiales de oratoria con mentores de la red Haven para entrenar entrevistas de admisión y becas.',
            'autor_alias' => 'Mariana P.',
            'municipio' => 'Quibdó',
            'zona' => 'Rural',
            'votos_apoyo' => 19,
            'estado' => 'En Evaluación',
            'comentario_asociacion' => 'El equipo pedagógico está evaluando incorporar el torneo en el mes 8 del Campamento.'
        ],
        [
            'id' => 3,
            'titulo' => 'Talleres de primeros auxilios emocionales y salud mental',
            'categoria' => 'Bienestar y Salud Mental',
            'problematica' => 'La presión académica y el contexto social causan ansiedad y deserción escolar en adolescentes.',
            'solucion_propuesta' => 'Espacios quincenales de escucha guiados por profesionales de psicología voluntaria de la Asociación Haven.',
            'autor_alias' => 'Camilo R.',
            'municipio' => 'Istmina',
            'zona' => 'Rural',
            'votos_apoyo' => 34,
            'estado' => 'Implementada',
            'comentario_asociacion' => 'Iniciativa incorporada al Eje de Bienestar Integral con psicólogos voluntarios.'
        ]
    ];
}

if (empty($iniciativas)) {
    $iniciativas = [
        [
            'titulo' => 'Despliegue del Kit Haven con Libretas de Metas y Termos',
            'categoria' => 'Educación & Identidad',
            'origen_consulta' => 'Encuesta Comunitaria Inicial: 89% solicitó útiles de calidad y material de estudio propio.',
            'resumen_accion' => 'Entrega personalizada de 30 kits escolares institucionales con agenda pedagógica de metas a niños de primaria y bachillerato.',
            'impacto_logrado' => '30 estudiantes en el piloto 12 meses con herramientas completas de trabajo.',
            'municipio' => 'Quibdó y Tadó',
            'estado_avance' => 'Culminado',
            'fecha_actualizacion' => '2026-10-01'
        ],
        [
            'titulo' => 'Piloto de Conectividad Pedagógica Offline',
            'categoria' => 'Tecnología',
            'origen_consulta' => 'Propuesta comunitaria: falta de internet en corregimientos rurales.',
            'resumen_accion' => 'Dotación de memorias y unidades con repositorio educativo de inglés y pensamiento computacional utilizables sin conexión.',
            'impacto_logrado' => 'Instalación en la primera institución educativa focalizada.',
            'municipio' => 'Tadó',
            'estado_avance' => 'En Ejecución',
            'fecha_actualizacion' => '2026-10-05'
        ]
    ];
}
?>

<!-- Header de Sección con Logo en Marca de Agua -->
<section class="page-header-watermark" style="background: radial-gradient(circle at 10% 20%, rgba(67, 34, 120, 0.12) 0%, rgba(255, 255, 255, 0) 60%), radial-gradient(circle at 90% 80%, rgba(20, 190, 189, 0.12) 0%, rgba(255, 255, 255, 0) 60%);">
    <div class="container container-sm">
        <span class="section-tag section-tag-purple">
            <?= haven_icon('message-square', '', 16) ?>
            Iniciativa Participativa Juvenil &bull; Estilo U-Report
        </span>
        <h1 style="font-size: 3.2rem; margin-bottom: 1.2rem; color: var(--haven-dark); font-weight: 800;">
            Voz de la <span style="color: var(--haven-purple);">Comunidad</span>
        </h1>
        <p style="font-size: 1.2rem; color: var(--haven-gray-text); line-height: 1.65; max-width: 680px; margin: 0 auto;">
            Un espacio democrático, anónimo y seguro donde los jóvenes y familias rurales del Chocó expresan sus necesidades, priorizan soluciones y co-crean las acciones humanitarias de la <strong>Asociación Haven</strong>.
        </p>
    </div>
</section>

<!-- Notificaciones de Interacción -->
<?php if ($mensaje_exito || $mensaje_error): ?>
    <div class="container container-sm" style="margin-top: 2rem;">
        <div class="toast <?= $mensaje_exito ? 'success' : 'danger' ?>" style="position: static; width: 100%; max-width: 100%;">
            <div><?= haven_icon($mensaje_exito ? 'check-circle' : 'shield', '', 22) ?></div>
            <div><?= $mensaje_exito ?? $mensaje_error ?></div>
        </div>
    </div>
<?php endif; ?>

<!-- Contenido Principal con Pestañas Dinámicas -->
<section class="section" style="padding-top: 3.5rem;">
    <div class="container">

        <!-- Barra de Pestañas -->
        <div class="community-tabs-nav">
            <a href="?tab=encuestas" class="community-tab-btn <?= $tab_activa === 'encuestas' ? 'active' : '' ?>">
                <?= haven_icon('message-square', '', 18) ?>
                <span>1. Encuestas Breves (Vota)</span>
            </a>
            <a href="?tab=resultados" class="community-tab-btn <?= $tab_activa === 'resultados' ? 'active' : '' ?>">
                <?= haven_icon('trending-up', '', 18) ?>
                <span>2. Resultados & Estadísticas</span>
            </a>
            <a href="?tab=propuestas" class="community-tab-btn <?= $tab_activa === 'propuestas' ? 'active' : '' ?>">
                <?= haven_icon('lightbulb', '', 18) ?>
                <span>3. Propuestas Ciudadanas</span>
            </a>
            <a href="?tab=seguimiento" class="community-tab-btn <?= $tab_activa === 'seguimiento' ? 'active' : '' ?>">
                <?= haven_icon('check-circle', '', 18) ?>
                <span>4. Haven Responde (Acciones)</span>
            </a>
        </div>

        <!-- ====================================================================
             PESTAÑA 1: ENCUESTAS BREVES ACTIVAS (ALZAR LA VOZ)
             ==================================================================== -->
        <?php if ($tab_activa === 'encuestas'): ?>
            <div class="reveal">
                <div style="max-width: 820px; margin: 0 auto;">
                    <div style="text-align: center; margin-bottom: 3rem;">
                        <span class="badge badge-teal" style="font-size: 0.85rem; padding: 0.4rem 1rem; margin-bottom: 0.75rem;">
                            100% Anónimo y Gratuito
                        </span>
                        <h2 style="font-size: 2.2rem; color: var(--haven-dark); font-weight: 800; margin-bottom: 0.75rem;">
                            Tu Opinión Transforma Realidades
                        </h2>
                        <p style="font-size: 1.05rem; color: var(--haven-gray-text);">
                            Toma menos de 1 minuto. No solicitamos datos privados y tus respuestas orientan directamente la inversión social de nuestros programas.
                        </p>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 2.5rem;">
                        <?php foreach ($encuestas as $index => $enc): ?>
                            <div class="survey-card">
                                <div class="survey-badge-header">
                                    <span class="badge badge-purple" style="font-size: 0.82rem;">
                                        <?= haven_icon($enc['icono'] ?? 'message-square', '', 14) ?>
                                        <?= htmlspecialchars($enc['categoria']) ?>
                                    </span>
                                    <span style="font-size: 0.85rem; color: var(--haven-gray-light); font-weight: 600;">
                                        <?= $enc['total_votos'] ?> Participaciones
                                    </span>
                                </div>

                                <h3 style="font-size: 1.45rem; color: var(--haven-dark); font-weight: 800; margin-bottom: 0.8rem; line-height: 1.35;">
                                    <?= htmlspecialchars($enc['titulo']) ?>
                                </h3>
                                <p style="font-size: 0.95rem; color: var(--haven-gray-text); line-height: 1.6; margin-bottom: 2rem;">
                                    <?= htmlspecialchars($enc['descripcion']) ?>
                                </p>

                                <?php foreach ($enc['preguntas'] as $preg): ?>
                                    <form method="POST" action="">
                                        <input type="hidden" name="action" value="votar_encuesta">
                                        <input type="hidden" name="encuesta_id" value="<?= $enc['id'] ?>">
                                        <input type="hidden" name="pregunta_id" value="<?= $preg['id'] ?>">

                                        <div style="font-weight: 700; color: var(--haven-purple); font-size: 1.05rem; margin-bottom: 1.25rem;">
                                            <?= htmlspecialchars($preg['pregunta']) ?>
                                        </div>

                                        <div style="margin-bottom: 1.75rem;">
                                            <?php foreach ($preg['opciones'] as $opc): ?>
                                                <label class="survey-option-label" onclick="this.classList.add('selected');">
                                                    <input type="radio" name="opcion_id" value="<?= $opc['id'] ?>" required>
                                                    <span style="font-weight: 600; color: var(--haven-dark); font-size: 0.98rem;">
                                                        <?= htmlspecialchars($opc['opcion_texto']) ?>
                                                    </span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>

                                        <!-- Segmentación Demográfica Respetando Privacidad -->
                                        <div style="background: var(--haven-bg-alt); padding: 1.25rem 1.5rem; border-radius: 16px; border: 1px solid var(--haven-border); margin-bottom: 1.75rem;">
                                            <div style="font-size: 0.82rem; font-weight: 750; color: var(--haven-gray-text); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">
                                                Datos para fines estadísticos de equidad territorial (Opcionales):
                                            </div>
                                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                                                <div>
                                                    <label style="font-size: 0.8rem; font-weight: 600; color: var(--haven-dark); display: block; margin-bottom: 0.25rem;">Rango de Edad</label>
                                                    <select name="rango_edad" class="form-control" style="font-size: 0.88rem; padding: 0.5rem 0.75rem;">
                                                        <option value="Menor de 14">Menor de 14 años</option>
                                                        <option value="14 a 17 años" selected>14 a 17 años</option>
                                                        <option value="18 a 24 años">18 a 24 años</option>
                                                        <option value="25 a 35 años">25 a 35 años</option>
                                                        <option value="Mayor de 35">Mayor de 35 años</option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label style="font-size: 0.8rem; font-weight: 600; color: var(--haven-dark); display: block; margin-bottom: 0.25rem;">Municipio / Territorio</label>
                                                    <select name="municipio" class="form-control" style="font-size: 0.88rem; padding: 0.5rem 0.75rem;">
                                                        <option value="Quibdó" selected>Quibdó</option>
                                                        <option value="Tadó">Tadó</option>
                                                        <option value="Istmina">Istmina</option>
                                                        <option value="Condoto">Condoto</option>
                                                        <option value="Cértegui">Cértegui</option>
                                                        <option value="Otro municipio">Otro en Chocó</option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label style="font-size: 0.8rem; font-weight: 600; color: var(--haven-dark); display: block; margin-bottom: 0.25rem;">Zona Territorial</label>
                                                    <select name="zona" class="form-control" style="font-size: 0.88rem; padding: 0.5rem 0.75rem;">
                                                        <option value="Rural" selected>Zona Rural / Comunidad</option>
                                                        <option value="Urbana">Zona Urbana / Cabecera</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-teal btn-lg" style="width: 100%; justify-content: center;">
                                            <span>Enviar mi Voto de Forma Anónima</span>
                                            <?= haven_icon('arrow-right', '', 18) ?>
                                        </button>
                                    </form>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- ====================================================================
             PESTAÑA 2: RESULTADOS Y ESTADÍSTICAS EN TIEMPO REAL
             ==================================================================== -->
        <?php if ($tab_activa === 'resultados'): ?>
            <div class="reveal">
                <div style="max-width: 900px; margin: 0 auto;">
                    <div style="text-align: center; margin-bottom: 3.5rem;">
                        <span class="badge badge-purple" style="font-size: 0.85rem; padding: 0.4rem 1rem; margin-bottom: 0.75rem;">
                            Transparencia & Datos Abiertos
                        </span>
                        <h2 style="font-size: 2.2rem; color: var(--haven-dark); font-weight: 800; margin-bottom: 0.75rem;">
                            Resultados y Tendencias de la Comunidad
                        </h2>
                        <p style="font-size: 1.05rem; color: var(--haven-gray-text);">
                            Descubre qué piensan y demandan los jóvenes del Chocó. Gráficos interactivos actualizados en tiempo real.
                        </p>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 3rem;">
                        <?php foreach ($encuestas as $enc): ?>
                            <div class="survey-card">
                                <div class="survey-badge-header">
                                    <span class="badge badge-teal" style="font-size: 0.85rem;">
                                        <?= htmlspecialchars($enc['categoria']) ?>
                                    </span>
                                    <span style="font-size: 0.88rem; font-weight: 700; color: var(--haven-purple);">
                                        Total de Votos: <?= $enc['total_votos'] ?>
                                    </span>
                                </div>

                                <h3 style="font-size: 1.4rem; color: var(--haven-dark); font-weight: 800; margin-bottom: 1.75rem;">
                                    <?= htmlspecialchars($enc['titulo']) ?>
                                </h3>

                                <?php foreach ($enc['preguntas'] as $preg): ?>
                                    <div style="margin-bottom: 2rem;">
                                        <div style="font-weight: 700; color: var(--haven-purple); font-size: 1.05rem; margin-bottom: 1.5rem;">
                                            <?= htmlspecialchars($preg['pregunta']) ?>
                                        </div>

                                        <?php 
                                        $total_preg_votos = 0;
                                        foreach ($preg['opciones'] as $o) { $total_preg_votos += $o['votos']; }
                                        if ($total_preg_votos === 0) { $total_preg_votos = 1; }
                                        ?>

                                        <?php foreach ($preg['opciones'] as $opc): 
                                            $porcentaje = round(($opc['votos'] / $total_preg_votos) * 100);
                                        ?>
                                            <div class="result-progress-row">
                                                <div class="result-info">
                                                    <span><?= htmlspecialchars($opc['opcion_texto']) ?></span>
                                                    <span style="color: var(--haven-purple); font-weight: 800;">
                                                        <?= $porcentaje ?>% <small style="color: var(--haven-gray-light); font-weight: 500;">(<?= $opc['votos'] ?>)</small>
                                                    </span>
                                                </div>
                                                <div class="result-track">
                                                    <div class="result-fill" style="width: <?= $porcentaje ?>%;"></div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endforeach; ?>

                                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--haven-border); padding-top: 1.25rem; font-size: 0.85rem; color: var(--haven-gray-light);">
                                    <span>Datos consolidados de comunidades rurales</span>
                                    <a href="?tab=encuestas" class="btn btn-outline-purple btn-sm">
                                        <span>Participar en otra encuesta</span>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- ====================================================================
             PESTAÑA 3: PROPUESTAS CIUDADANAS (IDEAS DE LOS JÓVENES)
             ==================================================================== -->
        <?php if ($tab_activa === 'propuestas'): ?>
            <div class="reveal">
                <!-- Formulario de Postulación de Propuesta -->
                <div style="background: #FFFFFF; border-radius: 24px; padding: 3rem; border: 1.5px solid var(--haven-border); box-shadow: var(--shadow-md); max-width: 860px; margin: 0 auto 4rem auto;">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <span class="badge badge-coral" style="margin-bottom: 0.5rem;">
                            <?= haven_icon('lightbulb', '', 14) ?> Participación Ciudadana
                        </span>
                        <h2 style="font-size: 2rem; color: var(--haven-dark); font-weight: 800;">
                            ¿Tienes una Idea o Solución para tu Comunidad?
                        </h2>
                        <p style="font-size: 0.98rem; color: var(--haven-gray-text);">
                            Comparte la problemática de tu vereda o colegio y dinos cómo podemos construir una alternativa juntos.
                        </p>
                    </div>

                    <form method="POST" action="">
                        <input type="hidden" name="action" value="nueva_propuesta">

                        <div class="form-group">
                            <label class="form-label">Título de tu Propuesta o Iniciativa *</label>
                            <input type="text" name="titulo" class="form-control" placeholder="Ej. Aulas offline con bibliotecas digitales cargadas en tablets" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Categoría Temática *</label>
                                <select name="categoria" class="form-control" required>
                                    <option value="Educación">Educación & Formación</option>
                                    <option value="Tecnología y Conectividad">Tecnología y Conectividad</option>
                                    <option value="Bienestar y Salud Mental">Bienestar y Salud Mental</option>
                                    <option value="Inclusión Social">Inclusión Social y Género</option>
                                    <option value="Desarrollo Comunitario">Desarrollo Comunitario</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Municipio / Corregimiento *</label>
                                <input type="text" name="municipio" class="form-control" placeholder="Ej. Tadó, Quibdó, Istmina..." required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">¿Cuál es la problemática que identificas? *</label>
                            <textarea name="problematica" class="form-control" rows="3" placeholder="Describe brevemente qué obstáculo enfrentan los jóvenes o niños en tu comunidad..." required></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">¿Cuál es tu propuesta concreta de solución? *</label>
                            <textarea name="solucion_propuesta" class="form-control" rows="3" placeholder="Qué acciones, materiales o talleres propones implementar..." required></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Tu Nombre o Alias (Opcional)</label>
                                <input type="text" name="autor_alias" class="form-control" placeholder="Ej. Mariana P. o Joven Líder Tadó">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Zona</label>
                                <select name="zona" class="form-control">
                                    <option value="Rural" selected>Zona Rural / Vereda</option>
                                    <option value="Urbana">Zona Urbana</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-coral btn-lg" style="width: 100%; justify-content: center; font-weight: 700;">
                            <?= haven_icon('plus', '', 18) ?>
                            <span>Publicar Propuesta Comunitaria</span>
                        </button>
                    </form>
                </div>

                <!-- Muro de Propuestas Recibidas -->
                <div style="margin-bottom: 2rem;">
                    <h3 style="font-size: 1.8rem; color: var(--haven-dark); font-weight: 800; margin-bottom: 0.5rem; text-align: center;">
                        Propuestas Presentadas por la Juventud
                    </h3>
                    <p style="text-align: center; color: var(--haven-gray-text); margin-bottom: 2.5rem;">
                        Apoya las iniciativas más urgentes para que el equipo de Haven las priorice en sus próximos campamentos.
                    </p>

                    <div class="proposal-grid">
                        <?php foreach ($propuestas as $prop): ?>
                            <div class="proposal-card">
                                <div class="proposal-card-header">
                                    <span class="badge badge-purple" style="font-size: 0.78rem;">
                                        <?= htmlspecialchars($prop['categoria']) ?>
                                    </span>
                                    <span class="badge <?= $prop['estado'] === 'Implementada' ? 'badge-green' : ($prop['estado'] === 'Iniciativa en Marcha' ? 'badge-teal' : 'badge-yellow') ?>" style="font-size: 0.75rem;">
                                        <?= htmlspecialchars($prop['estado']) ?>
                                    </span>
                                </div>

                                <h4 style="font-size: 1.25rem; color: var(--haven-dark); font-weight: 800; margin-bottom: 0.75rem; line-height: 1.35;">
                                    <?= htmlspecialchars($prop['titulo']) ?>
                                </h4>

                                <div style="font-size: 0.88rem; color: var(--haven-gray-text); line-height: 1.55; margin-bottom: 1.2rem; flex-grow: 1;">
                                    <p style="margin-bottom: 0.5rem;"><strong>Problema:</strong> <?= htmlspecialchars($prop['problematica']) ?></p>
                                    <p style="margin-bottom: 0;"><strong>Solución:</strong> <?= htmlspecialchars($prop['solucion_propuesta']) ?></p>
                                </div>

                                <?php if (!empty($prop['comentario_asociacion'])): ?>
                                    <div style="background: var(--haven-bg-alt); border-left: 4px solid var(--haven-teal); padding: 0.75rem 1rem; border-radius: 8px; font-size: 0.82rem; color: var(--haven-purple); margin-bottom: 1.2rem; font-weight: 600;">
                                        <span>Haven Responde:</span> <?= htmlspecialchars($prop['comentario_asociacion']) ?>
                                    </div>
                                <?php endif; ?>

                                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--haven-border); padding-top: 1rem;">
                                    <span class="proposal-meta-tag">
                                        <?= haven_icon('map-pin', '', 14) ?>
                                        <?= htmlspecialchars($prop['municipio']) ?> (<?= htmlspecialchars($prop['zona']) ?>)
                                    </span>

                                    <form method="POST" action="">
                                        <input type="hidden" name="action" value="apoyar_propuesta">
                                        <input type="hidden" name="propuesta_id" value="<?= $prop['id'] ?>">
                                        <button type="submit" class="proposal-upvote-btn" title="Apoyar esta propuesta">
                                            <?= haven_icon('thumbs-up', '', 15) ?>
                                            <span><?= $prop['votos_apoyo'] ?> Apoyos</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- ====================================================================
             PESTAÑA 4: HAVEN RESPONDE (SEGUIMIENTO DE INICIATIVAS)
             ==================================================================== -->
        <?php if ($tab_activa === 'seguimiento'): ?>
            <div class="reveal">
                <div style="max-width: 860px; margin: 0 auto;">
                    <div style="text-align: center; margin-bottom: 3.5rem;">
                        <span class="badge badge-teal" style="font-size: 0.85rem; padding: 0.4rem 1rem; margin-bottom: 0.75rem;">
                            Rendición de Cuentas & Impacto
                        </span>
                        <h2 style="font-size: 2.2rem; color: var(--haven-dark); font-weight: 800; margin-bottom: 0.75rem;">
                            De la Opinión a la Acción Tangible
                        </h2>
                        <p style="font-size: 1.05rem; color: var(--haven-gray-text);">
                            En la Asociación Haven no sólo escuchamos: transformamos las encuestas y propuestas en despliegues reales en el territorio chocoano.
                        </p>
                    </div>

                    <div class="impact-timeline">
                        <?php foreach ($iniciativas as $ini): ?>
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-card">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                                        <span class="badge badge-purple" style="font-size: 0.8rem;">
                                            <?= htmlspecialchars($ini['categoria']) ?>
                                        </span>
                                        <span class="badge <?= $ini['estado_avance'] === 'Culminado' ? 'badge-green' : 'badge-yellow' ?>">
                                            <?= htmlspecialchars($ini['estado_avance']) ?>
                                        </span>
                                    </div>

                                    <h3 style="font-size: 1.35rem; color: var(--haven-dark); font-weight: 800; margin-bottom: 0.5rem;">
                                        <?= htmlspecialchars($ini['titulo']) ?>
                                    </h3>

                                    <div style="font-size: 0.85rem; color: var(--haven-teal); font-weight: 700; margin-bottom: 1rem;">
                                        <?= haven_icon('message-square', '', 14) ?> Origen: <?= htmlspecialchars($ini['origen_consulta']) ?>
                                    </div>

                                    <p style="font-size: 0.95rem; color: var(--haven-gray-text); line-height: 1.6; margin-bottom: 1rem;">
                                        <?= htmlspecialchars($ini['resumen_accion']) ?>
                                    </p>

                                    <div style="background: var(--haven-bg-alt); padding: 1rem; border-radius: 12px; font-size: 0.88rem; color: var(--haven-dark); border: 1px solid var(--haven-border);">
                                        <strong>Impacto Alcanzado:</strong> <?= htmlspecialchars($ini['impacto_logrado']) ?>
                                    </div>

                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.25rem; font-size: 0.82rem; color: var(--haven-gray-light);">
                                        <span>Territorio: <?= htmlspecialchars($ini['municipio']) ?></span>
                                        <span>Actualizado: <?= format_date_es($ini['fecha_actualizacion']) ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
