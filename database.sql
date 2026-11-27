-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: asociacion_haven
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `certificados`
--

DROP TABLE IF EXISTS `certificados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `certificados` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `codigo_folio` varchar(50) NOT NULL,
  `participante_id` int(11) DEFAULT NULL,
  `participante_nombre` varchar(160) NOT NULL,
  `programa_nombre` varchar(150) DEFAULT 'Campamento Haven: Edición Piloto 12 Meses',
  `horas_formacion` int(11) DEFAULT 180,
  `ejes_aprobados` text NOT NULL,
  `fecha_emision` date NOT NULL,
  `directora_nombre` varchar(120) DEFAULT 'Equipo Directivo Haven',
  `estado` enum('Válido','Revocado') DEFAULT 'Válido',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo_folio` (`codigo_folio`),
  KEY `participante_id` (`participante_id`),
  CONSTRAINT `certificados_ibfk_1` FOREIGN KEY (`participante_id`) REFERENCES `participantes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `certificados`
--

LOCK TABLES `certificados` WRITE;
/*!40000 ALTER TABLE `certificados` DISABLE KEYS */;
INSERT INTO `certificados` VALUES (1,'HAVEN-2026-CERT-001',16,'Kelly Johana Palacios Mena','Campamento Haven: Edición Piloto 12 Meses',180,'Inglés Funcional, Competencias Digitales, Liderazgo y Oratoria, Proyecto de Vida','2026-10-01','Dirección General de Asociación Haven','Válido','2026-10-08 20:34:52'),(2,'HAVEN-2026-CERT-002',18,'Luisa Fernanda Perea Asprilla','Campamento Haven: Edición Piloto 12 Meses',180,'Inglés Funcional, Pensamiento Crítico, Liderazgo Comunitario, Orientación Vocacional','2026-10-01','Dirección General de Asociación Haven','Válido','2026-10-08 20:34:52'),(3,'HAVEN-2026-CERT-090B53',30,'loren sanchez','Campamento Haven: Edición Piloto 12 Meses',180,'Inglés Funcional, Competencias Digitales, Oratoria, Proyecto de Vida','2026-10-08','Dirección General Asociación Haven','Válido','2026-10-08 23:48:29');
/*!40000 ALTER TABLE `certificados` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `configuracion_sitio`
--

DROP TABLE IF EXISTS `configuracion_sitio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `configuracion_sitio` (
  `clave` varchar(80) NOT NULL,
  `valor` text NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`clave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configuracion_sitio`
--

LOCK TABLES `configuracion_sitio` WRITE;
/*!40000 ALTER TABLE `configuracion_sitio` DISABLE KEYS */;
INSERT INTO `configuracion_sitio` VALUES ('comunidades_impactadas','4','Número de comunidades rurales abordadas'),('departamento_sede','Chocó, Colombia','Territorio base del proyecto'),('horas_pedagogicas_impartidas','320','Horas totales de acompañamiento'),('kits_entregados','30','Kits Haven de Oportunidades entregados'),('lema_principal','Abrimos caminos donde los sueños buscan una oportunidad.','Lema institucional'),('meta_ninos_atendidos','30','Meta inicial de participantes en Campamento Haven'),('voluntarios_activos','18','Red de mentores y voluntarios activos');
/*!40000 ALTER TABLE `configuracion_sitio` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `donaciones`
--

DROP TABLE IF EXISTS `donaciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `donaciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `donante_nombre` varchar(160) NOT NULL,
  `donante_email` varchar(150) NOT NULL,
  `donante_telefono` varchar(40) DEFAULT NULL,
  `tipo_donacion` enum('Kit Haven Básico','Kit Haven Completo','Patrocinio Joven 12 Meses','Aporte Libre','Alianza Corporativa') NOT NULL,
  `monto` decimal(12,2) NOT NULL,
  `metodo_pago` enum('Nequi','Daviplata','Bancolombia','PSE','Transferencia','Tarjeta') NOT NULL,
  `comprobante_ref` varchar(100) DEFAULT NULL,
  `mensaje` text DEFAULT NULL,
  `es_anonimo` tinyint(1) DEFAULT 0,
  `estado` enum('Completada','Pendiente de Verificación','Cancelada') DEFAULT 'Completada',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `donaciones`
--

LOCK TABLES `donaciones` WRITE;
/*!40000 ALTER TABLE `donaciones` DISABLE KEYS */;
INSERT INTO `donaciones` VALUES (1,'Fundación Caminos de Luz','contacto@caminosluz.org','+57 310 998 7766','Alianza Corporativa',5000000.00,'Transferencia','TRF-982143','Confiamos plenamente en el modelo de Campamento Haven y su impacto en Chocó.',0,'Completada','2026-10-08 20:34:52'),(2,'Dra. Elena Gómez Restrepo','elena.gomez@gmail.com','+57 314 555 1234','Patrocinio Joven 12 Meses',1200000.00,'Bancolombia','BC-881290','Apadrino con orgullo el año académico de un estudiante de bachillerato.',0,'Completada','2026-10-08 20:34:52'),(3,'Juan Camilo Hurtado','juanca.hurtado@outlook.com','+57 318 221 4455','Kit Haven Completo',150000.00,'Nequi','NEQ-449102','¡Por más oportunidades para nuestra juventud!',0,'Completada','2026-10-08 20:34:52'),(4,'Empresa Aliada Pacífico Tech','alianzas@pacificotech.co','+57 300 123 9988','Kit Haven Completo',600000.00,'PSE','PSE-781920','Donación de 4 kits de oportunidades para el piloto de Istmina.',0,'Completada','2026-10-08 20:34:52');
/*!40000 ALTER TABLE `donaciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `encuestas_comunidad`
--

DROP TABLE IF EXISTS `encuestas_comunidad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `encuestas_comunidad` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(220) NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `icono` varchar(50) DEFAULT 'message-square',
  `estado` enum('Activa','Cerrada') DEFAULT 'Activa',
  `destacada` tinyint(1) DEFAULT 1,
  `total_votos` int(11) DEFAULT 0,
  `fecha_cierre` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `encuestas_comunidad`
--

LOCK TABLES `encuestas_comunidad` WRITE;
/*!40000 ALTER TABLE `encuestas_comunidad` DISABLE KEYS */;
INSERT INTO `encuestas_comunidad` VALUES (1,'¿Qué habilidad consideras más urgente desarrollar para tu futuro en el territorio?','Educación','Tu opinión define los nuevos módulos del Campamento Haven y talleres extracurriculares en las comunidades del Chocó.','book','Activa',1,84,NULL,'2026-10-09 19:29:57'),(2,'Conectividad & Herramientas Digitales: ¿Cómo accedes a información formativa?','Tecnología y Conectividad','Evaluamos las barreras tecnológicas en corregimientos rurales para el despliegue de aulas móviles Haven Tech.','cpu','Activa',1,62,NULL,'2026-10-09 19:29:57'),(3,'Bienestar Comunitario: ¿Qué apoyo emocional o vocacional sientes más necesario?','Bienestar y Salud Mental','Impulsando espacios seguros de escucha, orientación psicológica y proyecto de vida para adolescentes.','heart','Activa',0,49,NULL,'2026-10-09 19:29:57');
/*!40000 ALTER TABLE `encuestas_comunidad` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `encuestas_opciones`
--

DROP TABLE IF EXISTS `encuestas_opciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `encuestas_opciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pregunta_id` int(11) NOT NULL,
  `opcion_texto` varchar(255) NOT NULL,
  `votos` int(11) DEFAULT 0,
  `orden` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `pregunta_id` (`pregunta_id`),
  CONSTRAINT `encuestas_opciones_ibfk_1` FOREIGN KEY (`pregunta_id`) REFERENCES `encuestas_preguntas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `encuestas_opciones`
--

LOCK TABLES `encuestas_opciones` WRITE;
/*!40000 ALTER TABLE `encuestas_opciones` DISABLE KEYS */;
INSERT INTO `encuestas_opciones` VALUES (1,1,'Inglés conversacional y funcional aplicado al trabajo',36,1),(2,1,'Programación de software y creación de contenido digital',24,2),(3,1,'Emprendimiento local y formulación de proyectos productivos',15,3),(4,1,'Oratoria, liderazgo público y sustentación de ideas',9,4),(5,2,'Falta de señal o internet constante en la vereda/municipio',38,1),(6,2,'Carencia de computadores o tablets funcionales en el colegio',14,2),(7,2,'Cortes frecuentes de fluido eléctrico',8,3),(8,2,'Falta de guías o material pedagógico actualizado',2,4);
/*!40000 ALTER TABLE `encuestas_opciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `encuestas_preguntas`
--

DROP TABLE IF EXISTS `encuestas_preguntas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `encuestas_preguntas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `encuesta_id` int(11) NOT NULL,
  `pregunta` text NOT NULL,
  `tipo` enum('opcion_unica','escala') DEFAULT 'opcion_unica',
  `orden` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `encuesta_id` (`encuesta_id`),
  CONSTRAINT `encuestas_preguntas_ibfk_1` FOREIGN KEY (`encuesta_id`) REFERENCES `encuestas_comunidad` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `encuestas_preguntas`
--

LOCK TABLES `encuestas_preguntas` WRITE;
/*!40000 ALTER TABLE `encuestas_preguntas` DISABLE KEYS */;
INSERT INTO `encuestas_preguntas` VALUES (1,1,'¿Cuál de estas áreas consideras que te abriría más puertas laborales o académicas?','opcion_unica',1),(2,2,'¿Cuál es la principal dificultad para estudiar o investigar en tu comunidad?','opcion_unica',1);
/*!40000 ALTER TABLE `encuestas_preguntas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `encuestas_respuestas`
--

DROP TABLE IF EXISTS `encuestas_respuestas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `encuestas_respuestas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `encuesta_id` int(11) NOT NULL,
  `pregunta_id` int(11) NOT NULL,
  `opcion_id` int(11) NOT NULL,
  `rango_edad` varchar(50) DEFAULT '14 a 17 años',
  `municipio` varchar(100) DEFAULT 'Quibd¾',
  `zona` enum('Rural','Urbana') DEFAULT 'Rural',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `encuesta_id` (`encuesta_id`),
  KEY `pregunta_id` (`pregunta_id`),
  KEY `opcion_id` (`opcion_id`),
  CONSTRAINT `encuestas_respuestas_ibfk_1` FOREIGN KEY (`encuesta_id`) REFERENCES `encuestas_comunidad` (`id`) ON DELETE CASCADE,
  CONSTRAINT `encuestas_respuestas_ibfk_2` FOREIGN KEY (`pregunta_id`) REFERENCES `encuestas_preguntas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `encuestas_respuestas_ibfk_3` FOREIGN KEY (`opcion_id`) REFERENCES `encuestas_opciones` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `encuestas_respuestas`
--

LOCK TABLES `encuestas_respuestas` WRITE;
/*!40000 ALTER TABLE `encuestas_respuestas` DISABLE KEYS */;
/*!40000 ALTER TABLE `encuestas_respuestas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `iniciativas_seguimiento`
--

DROP TABLE IF EXISTS `iniciativas_seguimiento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `iniciativas_seguimiento` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(220) NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `origen_consulta` varchar(255) NOT NULL,
  `resumen_accion` text NOT NULL,
  `impacto_logrado` text NOT NULL,
  `municipio` varchar(100) NOT NULL,
  `estado_avance` varchar(50) DEFAULT 'En Ejecución',
  `fecha_actualizacion` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `iniciativas_seguimiento`
--

LOCK TABLES `iniciativas_seguimiento` WRITE;
/*!40000 ALTER TABLE `iniciativas_seguimiento` DISABLE KEYS */;
INSERT INTO `iniciativas_seguimiento` VALUES (1,'Despliegue del Kit Haven con Libretas de Metas y Termos','Educación & Identidad','Encuesta Comunitaria Inicial: 89% solicitó útiles de calidad y material de estudio propio.','Entrega personalizada de 30 kits escolares institucionales con agenda pedagógica de metas a niños de primaria y bachillerato.','30 estudiantes en el piloto 12 meses con herramientas completas de trabajo.','Quibdó y Tadó','Culminado','2026-10-01','2026-10-09 19:29:57'),(2,'Piloto de Conectividad Pedagógica Offline','Tecnología','Propuesta comunitaria: falta de internet en corregimientos rurales.','Dotación de memorias y unidades con repositorio educativo de inglés y pensamiento computacional utilizables sin conexión.','Instalación en la primera institución educativa focalizada.','Tadó','','2026-10-05','2026-10-09 19:29:57');
/*!40000 ALTER TABLE `iniciativas_seguimiento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mensajes_contacto`
--

DROP TABLE IF EXISTS `mensajes_contacto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mensajes_contacto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipo` enum('Contacto General','Postulación Institución Rural','Alianza Corporativa','Prensa') NOT NULL DEFAULT 'Contacto General',
  `nombre` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telefono` varchar(40) DEFAULT NULL,
  `institucion_empresa` varchar(200) DEFAULT NULL,
  `municipio_comunidad` varchar(150) DEFAULT NULL,
  `asunto` varchar(200) NOT NULL,
  `mensaje` text NOT NULL,
  `leido` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mensajes_contacto`
--

LOCK TABLES `mensajes_contacto` WRITE;
/*!40000 ALTER TABLE `mensajes_contacto` DISABLE KEYS */;
INSERT INTO `mensajes_contacto` VALUES (1,'Postulación Institución Rural','Rector Luis Carlos Murillo','rectoria.sanfrancisco@educacion.gov.co','+57 311 789 2341','I.E. Rural San Francisco de Asís','Tadó, Chocó','Postulación para la 2da edición de Campamento Haven','Nuestra institución cuenta con 85 jóvenes con inmenso deseo de superación. Quisiéramos ser sede de la ruta móvil de Haven.',1,'2026-10-08 20:34:52'),(2,'Alianza Corporativa','Marcela Duque - RSE Grupo Éxito','mduque@grupoexito.com.co','+57 315 220 1199','Grupo Empresarial','Medellín','Donación de kits de útiles y termos sostenibles','Deseamos apoyar la entrega del Kit Haven de Oportunidades en las comunidades de Chocó con dotación escolar completa.',0,'2026-10-08 20:34:52');
/*!40000 ALTER TABLE `mensajes_contacto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `oportunidades`
--

DROP TABLE IF EXISTS `oportunidades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `oportunidades` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) NOT NULL,
  `tipo` enum('Beca','Convenio SENA','Educación Superior','Formación Técnica','Empleo Joven','Convocatoria') NOT NULL,
  `entidad_aliada` varchar(160) NOT NULL,
  `descripcion` text NOT NULL,
  `requisitos` text NOT NULL,
  `enlace_postulacion` varchar(255) DEFAULT NULL,
  `fecha_limite` date DEFAULT NULL,
  `cupos` int(11) DEFAULT 10,
  `destacada` tinyint(1) DEFAULT 0,
  `estado` enum('Activa','En Proceso','Cerrada') DEFAULT 'Activa',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `oportunidades`
--

LOCK TABLES `oportunidades` WRITE;
/*!40000 ALTER TABLE `oportunidades` DISABLE KEYS */;
INSERT INTO `oportunidades` VALUES (1,'Becas de Excelencia Territorial Chocó 2026','Beca','Ministerio de Educación & Alianza Haven','Cobertura del 100% de matrícula universitaria y subsidio de sostenimiento mensual para jóvenes destacados del programa Campamento Haven.','Estar cursando grado 11°, promedio superior a 4.0, compromiso de retribución comunitaria.','https://haven.org/becas-territoriales','2026-11-30',5,1,'Activa','2026-10-08 20:34:52'),(2,'Técnico en Programación de Software & Bilingüismo','Convenio SENA','SENA Regional Chocó','Formación de 18 meses con etapa productiva remunerada, reforzada con el plan pedagógico de inglés funcional de Haven.','Haber aprobado 9° grado, ser parte de la red Haven o institución rural focalizada.','https://oferta.senasofiaplus.edu.co','2026-12-15',20,1,'Activa','2026-10-08 20:34:52'),(3,'Programa Jóvenes Líderes del Pacífico & Mentores','Convocatoria','Fundación Manos Visibles & Haven','Acompañamiento vocacional intensivo, mentoría con ejecutivos del sector tecnológico y capital semilla para iniciativas de impacto.','Jóvenes entre 15 y 18 años con vocación de liderazgo comunitario.','https://manosvisibles.org','2026-10-31',10,1,'Activa','2026-10-08 20:34:52'),(4,'Beca Vocacional en Desarrollo Sostenible y Agroecología','Educación Superior','Universidad Tecnológica del Chocó (UTCH)','Financiación integral para carreras técnicas y profesionales en preservación de cuencas y producción sostenible.','Graduados de bachillerato con interés probado en medio ambiente.','https://utch.edu.co','2027-01-20',8,0,'Activa','2026-10-08 20:34:52');
/*!40000 ALTER TABLE `oportunidades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `participantes`
--

DROP TABLE IF EXISTS `participantes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `participantes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_completo` varchar(160) NOT NULL,
  `documento` varchar(30) DEFAULT NULL,
  `edad` int(11) NOT NULL,
  `nivel_educativo` enum('Primaria','Bachillerato') NOT NULL,
  `grado` varchar(50) NOT NULL,
  `institucion_educativa` varchar(200) NOT NULL,
  `municipio` varchar(100) NOT NULL DEFAULT 'Quibdó',
  `departamento` varchar(100) NOT NULL DEFAULT 'Chocó',
  `cohorte` varchar(50) DEFAULT 'Piloto 2026-I',
  `progreso_porcentaje` int(11) DEFAULT 10,
  `asistencia_porcentaje` int(11) DEFAULT 95,
  `ruta_vocacional` varchar(255) DEFAULT 'Exploración de intereses y habilidades',
  `kit_entregado` tinyint(1) DEFAULT 1,
  `estado` enum('Activo','Graduado','Pausado') DEFAULT 'Activo',
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `participantes`
--

LOCK TABLES `participantes` WRITE;
/*!40000 ALTER TABLE `participantes` DISABLE KEYS */;
INSERT INTO `participantes` VALUES (1,'Yeison Andrés Palacios Córdoba','TI-1077289101',11,'Primaria','5° Grado','I.E. Rural Antonio María Claret','Quibdó','Chocó','Piloto 2026-I',65,96,'Interés en Robótica y Ciencias Naturales',1,'Activo',NULL,'2026-10-08 20:34:52'),(2,'Danna Valentina Mosquera Rentería','TI-1077289102',10,'Primaria','4° Grado','I.E. Rural San Francisco de Asís','Tadó','Chocó','Piloto 2026-I',70,100,'Expresión Artística y Literatura Infantil',1,'Activo',NULL,'2026-10-08 20:34:52'),(3,'Jhonatan Steven Perea Moreno','TI-1077289103',12,'Primaria','5° Grado','I.E. Rural Antonio María Claret','Quibdó','Chocó','Piloto 2026-I',58,92,'Liderazgo Deportivo y Comunicación',1,'Activo',NULL,'2026-10-08 20:34:52'),(4,'Keila Yurani Hinestroza Cuesta','TI-1077289104',11,'Primaria','5° Grado','I.E. Indígena y Rural Katío','Istmina','Chocó','Piloto 2026-I',80,98,'Inglés Conversacional y Biología Marina',1,'Activo',NULL,'2026-10-08 20:34:52'),(5,'Marlon David Murillo Mena','TI-1077289105',9,'Primaria','4° Grado','I.E. Rural San Francisco de Asís','Tadó','Chocó','Piloto 2026-I',62,94,'Música Tradicional y Pensamiento Lógico',1,'Activo',NULL,'2026-10-08 20:34:52'),(6,'Adriana Lucía Romaña Chaverra','TI-1077289106',10,'Primaria','4° Grado','I.E. Rural Nuquí Esperanza','Cértegui','Chocó','Piloto 2026-I',75,100,'Oratoria y Ciencias Sociales',1,'Activo',NULL,'2026-10-08 20:34:52'),(7,'Brayan Alexis Asprilla Rivas','TI-1077289107',12,'Primaria','5° Grado','I.E. Rural Antonio María Claret','Quibdó','Chocó','Piloto 2026-I',50,90,'Tecnología e Informática',1,'Activo',NULL,'2026-10-08 20:34:52'),(8,'Yuliana Marcela Ibargüen Caicedo','TI-1077289108',11,'Primaria','5° Grado','I.E. Rural San Francisco de Asís','Tadó','Chocó','Piloto 2026-I',85,100,'Idiomas y Diplomacia Infantil',1,'Activo',NULL,'2026-10-08 20:34:52'),(9,'Carlos Mario Córdoba Sánchez','TI-1077289109',10,'Primaria','4° Grado','I.E. Indígena y Rural Katío','Istmina','Chocó','Piloto 2026-I',55,88,'Agroecología Sostenible',1,'Activo',NULL,'2026-10-08 20:34:52'),(10,'Valery Sophia Rentería Mena','TI-1077289110',11,'Primaria','5° Grado','I.E. Rural Nuquí Esperanza','Cértegui','Chocó','Piloto 2026-I',68,95,'Liderazgo Comunitario',1,'Activo',NULL,'2026-10-08 20:34:52'),(11,'Samuel David Perea Córdoba','TI-1077289111',9,'Primaria','4° Grado','I.E. Rural Antonio María Claret','Quibdó','Chocó','Piloto 2026-I',60,93,'Matemáticas y Juegos de Estrategia',1,'Activo',NULL,'2026-10-08 20:34:52'),(12,'Dayana Paola Palacios Mosquera','TI-1077289112',12,'Primaria','5° Grado','I.E. Rural San Francisco de Asís','Tadó','Chocó','Piloto 2026-I',72,97,'Emprendimiento Comunitario',1,'Activo',NULL,'2026-10-08 20:34:52'),(13,'Kevin Andrés Moreno Chaverra','TI-1077289113',10,'Primaria','4° Grado','I.E. Indígena y Rural Katío','Istmina','Chocó','Piloto 2026-I',64,91,'Herramientas Digitales',1,'Activo',NULL,'2026-10-08 20:34:52'),(14,'Angie Daniela Rivas Caicedo','TI-1077289114',11,'Primaria','5° Grado','I.E. Rural Nuquí Esperanza','Cértegui','Chocó','Piloto 2026-I',78,100,'Inglés y Comunicación Asertiva',1,'Activo',NULL,'2026-10-08 20:34:52'),(15,'Emanuel José Mosquera Hinestroza','TI-1077289115',12,'Primaria','5° Grado','I.E. Rural Antonio María Claret','Quibdó','Chocó','Piloto 2026-I',66,95,'Innovación y Construcción',1,'Activo',NULL,'2026-10-08 20:34:52'),(16,'Kelly Johana Palacios Mena','TI-1077289116',16,'Bachillerato','11° Grado','I.E. Técnica Industrial Pascual de Andagoya','Condoto','Chocó','Piloto 2026-I',90,100,'Ingeniería de Sistemas y Desarrollo Web',1,'Activo',NULL,'2026-10-08 20:34:52'),(17,'Jefferson David Córdoba Rentería','TI-1077289117',15,'Bachillerato','10° Grado','I.E. Rural San Francisco de Asís','Tadó','Chocó','Piloto 2026-I',82,98,'Gestión Ambiental y Ecoturismo',1,'Activo',NULL,'2026-10-08 20:34:52'),(18,'Luisa Fernanda Perea Asprilla','TI-1077289118',17,'Bachillerato','11° Grado','I.E. Agropecuaria de Istmina','Istmina','Chocó','Piloto 2026-I',95,100,'Medicina y Salud Pública Comunitaria',1,'Activo',NULL,'2026-10-08 20:34:52'),(19,'Cristian Camilo Mosquera Cuesta','TI-1077289119',16,'Bachillerato','10° Grado','I.E. Técnica Industrial Pascual de Andagoya','Condoto','Chocó','Piloto 2026-I',74,92,'Desarrollo de Software y Bilingüismo',1,'Activo',NULL,'2026-10-08 20:34:52'),(20,'Mariana Sofía Chaverra Córdoba','TI-1077289120',17,'Bachillerato','11° Grado','I.E. Rural San Francisco de Asís','Tadó','Chocó','Piloto 2026-I',88,96,'Derecho y Políticas Públicas',1,'Activo',NULL,'2026-10-08 20:34:52'),(21,'Sebastián Romaña Ibargüen','TI-1077289121',15,'Bachillerato','9° Grado','I.E. Agropecuaria de Istmina','Istmina','Chocó','Piloto 2026-I',76,94,'Producción Audiovisual y Narrativas',1,'Activo',NULL,'2026-10-08 20:34:52'),(22,'Leidy Tatiana Rivas Murillo','TI-1077289122',16,'Bachillerato','10° Grado','I.E. Rural Nuquí Esperanza','Cértegui','Chocó','Piloto 2026-I',84,97,'Administración Financiera y Negocios',1,'Activo',NULL,'2026-10-08 20:34:52'),(23,'Andrés Felipe Mosquera Perea','TI-1077289123',17,'Bachillerato','11° Grado','I.E. Técnica Industrial Pascual de Andagoya','Condoto','Chocó','Piloto 2026-I',92,100,'Ingeniería Mecatrónica / SENA',1,'Activo',NULL,'2026-10-08 20:34:52'),(24,'Karen Liseth Palacios Rentería','TI-1077289124',15,'Bachillerato','9° Grado','I.E. Rural San Francisco de Asís','Tadó','Chocó','Piloto 2026-I',70,93,'Psicología Social y Bienestar',1,'Activo',NULL,'2026-10-08 20:34:52'),(25,'Johan Stiven Cuesta Córdoba','TI-1077289125',16,'Bachillerato','10° Grado','I.E. Agropecuaria de Istmina','Istmina','Chocó','Piloto 2026-I',80,95,'Ciencias Computacionales e Inglés B1',1,'Activo',NULL,'2026-10-08 20:34:52'),(26,'Yessica Marcela Asprilla Mena','TI-1077289126',17,'Bachillerato','11° Grado','I.E. Rural Nuquí Esperanza','Cértegui','Chocó','Piloto 2026-I',91,99,'Licenciatura en Lenguas Extranjeras',1,'Activo',NULL,'2026-10-08 20:34:52'),(27,'Diego Armando Moreno Caicedo','TI-1077289127',15,'Bachillerato','9° Grado','I.E. Técnica Industrial Pascual de Andagoya','Condoto','Chocó','Piloto 2026-I',73,91,'Electricidad y Energías Renovables',1,'Activo',NULL,'2026-10-08 20:34:52'),(28,'María Camila Rentería Hinestroza','TI-1077289128',16,'Bachillerato','10° Grado','I.E. Rural San Francisco de Asís','Tadó','Chocó','Piloto 2026-I',86,98,'Comunicación Social y Periodismo Rural',1,'Activo',NULL,'2026-10-08 20:34:52'),(29,'Víctor Manuel Perea Palacios','TI-1077289129',17,'Bachillerato','11° Grado','I.E. Agropecuaria de Istmina','Istmina','Chocó','Piloto 2026-I',89,97,'Ingeniería Agrícola e Innovación',1,'Activo',NULL,'2026-10-08 20:34:52'),(30,'Zulay Vanessa Córdoba Chaverra','TI-1077289130',16,'Bachillerato','10° Grado','I.E. Rural Nuquí Esperanza','Cértegui','Chocó','Piloto 2026-I',79,95,'Liderazgo Juvenil y Derechos Humanos',1,'Activo',NULL,'2026-10-08 20:34:52');
/*!40000 ALTER TABLE `participantes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `propuestas_ciudadanas`
--

DROP TABLE IF EXISTS `propuestas_ciudadanas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `propuestas_ciudadanas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `problematica` text NOT NULL,
  `solucion_propuesta` text NOT NULL,
  `autor_alias` varchar(100) DEFAULT 'Joven Participante',
  `municipio` varchar(100) NOT NULL DEFAULT 'Quibd¾',
  `zona` enum('Rural','Urbana') DEFAULT 'Rural',
  `votos_apoyo` int(11) DEFAULT 1,
  `estado` varchar(50) DEFAULT 'Recibida',
  `comentario_asociacion` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `propuestas_ciudadanas`
--

LOCK TABLES `propuestas_ciudadanas` WRITE;
/*!40000 ALTER TABLE `propuestas_ciudadanas` DISABLE KEYS */;
INSERT INTO `propuestas_ciudadanas` VALUES (1,'Aulas offline con bibliotecas digitales cargadas en tablets','','En las veredas del río Atrato la señal de internet es casi nula y los estudiantes no pueden consultar información para tareas.','Instalar servidores locales con contenidos de Wikipedia educativa, Khan Academy y cursos de inglés descargados en las tablets del Kit Haven.','Líder Juvenil Tadó','Tadó','Rural',28,'Iniciativa en Marcha','Propuesta aprobada para el piloto Haven Tech Rural en la fase comunitaria 2026.','2026-10-09 19:29:57'),(2,'Círculos de oratoria y debate entre colegios rurales del Chocó','','Muchos jóvenes con excelente talento temen expresarse en público o ante jurados de becas universitarias por timidez.','Realizar olimpiadas intercolegiales de oratoria con mentores de la red Haven para entrenar entrevistas de admisión y becas.','Mariana P.','Quibdó','Rural',19,'','El equipo pedagógico está evaluando incorporar el torneo en el mes 8 del Campamento.','2026-10-09 19:29:57'),(3,'Talleres de primeros auxilios emocionales y salud mental','Bienestar y Salud Mental','La presión académica y el contexto social causan ansiedad y deserción escolar en adolescentes.','Espacios quincenales de escucha guiados por profesionales de psicología voluntaria de la Asociación Haven.','Camilo R.','Istmina','Rural',34,'Implementada','Iniciativa incorporada al Eje de Bienestar Integral con psicólogos voluntarios.','2026-10-09 19:29:57');
/*!40000 ALTER TABLE `propuestas_ciudadanas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','coordinador','mentor') DEFAULT 'coordinador',
  `avatar` varchar(255) DEFAULT 'assets/images/avatar-default.png',
  `ultimo_acceso` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,'Administrador Haven','admin@haven.org','$2y$10$wOq5H4b4eH.u74Z8gJd4re8l2h3G5y3E7uQ1uF7QG4vYwT4K6Zlcy','admin','assets/images/avatar-default.png','2026-10-08 16:39:34','2026-10-08 20:34:52'),(2,'Coordinación Pedagógica Chocó','pedagogia@haven.org','$2y$10$wOq5H4b4eH.u74Z8gJd4re8l2h3G5y3E7uQ1uF7QG4vYwT4K6Zlcy','coordinador','assets/images/avatar-default.png',NULL,'2026-10-08 20:34:52');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `voluntarios`
--

DROP TABLE IF EXISTS `voluntarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `voluntarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_completo` varchar(160) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telefono` varchar(40) NOT NULL,
  `ciudad` varchar(100) NOT NULL,
  `profesion` varchar(150) NOT NULL,
  `area_interes` enum('Inglés funcional','Competencias académicas','Oratoria y liderazgo','Educación financiera','Herramientas TIC y Tecnología','Acompañamiento psicosocial','Logística de Campamento') NOT NULL,
  `modalidad` enum('Presencial en territorio','Virtual','Híbrida') DEFAULT 'Presencial en territorio',
  `disponibilidad_horas` varchar(50) DEFAULT '4 horas/semana',
  `motivacion` text NOT NULL,
  `estado` enum('Pendiente','Aprobado','Contactado','Rechazado') DEFAULT 'Pendiente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `voluntarios`
--

LOCK TABLES `voluntarios` WRITE;
/*!40000 ALTER TABLE `voluntarios` DISABLE KEYS */;
INSERT INTO `voluntarios` VALUES (1,'Dra. Carmen Cecilia Lozano','clozano@mentor.org','+57 312 450 8921','Medellín','Psicóloga Clínica y Educativa','Acompañamiento psicosocial','Híbrida','6 horas/semana','Quiero aportar a la salud emocional de los jóvenes de las zonas rurales para que reconozcan su poder de transformación.','Aprobado','2026-10-08 20:34:52'),(2,'Ing. Carlos Arturo Mena','carlos.mena@tech.co','+57 320 891 2234','Quibdó','Ingeniero de Software Senior','Herramientas TIC y Tecnología','Presencial en territorio','4 horas/semana','Nací en Chocó y el código cambió mi vida. Deseo enseñar programación y TIC a los niños de mi tierra.','Aprobado','2026-10-08 20:34:52'),(3,'Prof. Melissa Andrea Taylor','melissa.t@global.org','+57 301 772 3410','Bogotá','Licenciada en Filología Inglesa','Inglés funcional','Virtual','5 horas/semana','Creo firmemente en el poder del inglés como puente global hacia becas internacionales.','Aprobado','2026-10-08 20:34:52'),(4,'Daniel Felipe Restrepo','daniel.restrepo@empresa.com','+57 315 678 9012','Cali','Consultor Financiero','Educación financiera','Híbrida','3 horas/semana','Deseo capacitar a jóvenes de grado 11 en presupuesto personal, toma de decisiones y ahorro.','Pendiente','2026-10-08 20:34:52');
/*!40000 ALTER TABLE `voluntarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-10-09 14:34:26
