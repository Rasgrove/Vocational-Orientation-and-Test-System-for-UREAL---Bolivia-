-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.0.30 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para urealaca_pov_pad_ureal
CREATE DATABASE IF NOT EXISTS `urealaca_pov_pad_ureal` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `urealaca_pov_pad_ureal`;

-- Volcando estructura para tabla urealaca_pov_pad_ureal.t_admin
CREATE TABLE IF NOT EXISTS `t_admin` (
  `id_admin` int unsigned NOT NULL AUTO_INCREMENT,
  `admin_nombre` varchar(90) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `email` varchar(90) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `adm_nombre_usuario` varchar(90) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `adm_contrasena` varchar(90) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `adm_contacto` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `fecha` date NOT NULL,
  `fecha_act` date DEFAULT NULL,
  `nombre_imagen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `tipo_usuario` enum('superadmin','admin','invitado') CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL DEFAULT 'admin',
  `estado` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_admin`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Volcando datos para la tabla urealaca_pov_pad_ureal.t_admin: ~4 rows (aproximadamente)
INSERT INTO `t_admin` (`id_admin`, `admin_nombre`, `email`, `adm_nombre_usuario`, `adm_contrasena`, `adm_contacto`, `fecha`, `fecha_act`, `nombre_imagen`, `tipo_usuario`, `estado`) VALUES
	(1, 'Yamil Alarcon', 'ejemplo@admin.com', 'admin', '$2y$10$CATNTExBsg662a6GPNLM.OL38OceyP35KVmT.Ua442Qzfu7JWOJ5e', '65688614', '2024-03-06', '2024-10-01', '', 'superadmin', 0),
	(8, 'adminN', 'aedg@gmail.com', 'adminN', '$2y$10$IbczYat0K3IM0MiQbyVGk.guJkuIaPhz3IAckttWE83aZYBECZZ3m', '66666620', '2024-10-02', NULL, 'default.jpg', 'admin', 0),
	(9, 'invitado', 'invitado@gmail.com', 'invitado', '$2y$10$U9m46cYFW.VQJ8I7d6y/AeITBh5EV/Wa2/9bRCYFSOxk86MQd076q', '33366652', '2024-10-02', NULL, 'default.jpg', 'invitado', 0),
	(12, 'Franco Céspedes', 'francoCes1234@gmail.com', 'Franco', '$2y$10$1cwgArJnYJgZpgnMo0Rvqe7Lm0OVl0wf53KLRl604m8lRoXsQphYK', '43124321', '2024-10-02', NULL, 'default.jpg', 'superadmin', 0);

-- Volcando estructura para tabla urealaca_pov_pad_ureal.t_carrera
CREATE TABLE IF NOT EXISTS `t_carrera` (
  `id_carrera` int unsigned NOT NULL AUTO_INCREMENT,
  `nombre_carrera` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `activado` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL DEFAULT 'si',
  `fecha` date NOT NULL,
  `fecha_act` date DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_carrera`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Volcando datos para la tabla urealaca_pov_pad_ureal.t_carrera: ~10 rows (aproximadamente)
INSERT INTO `t_carrera` (`id_carrera`, `nombre_carrera`, `activado`, `fecha`, `fecha_act`, `estado`) VALUES
	(1, 'Administración Financiera', 'si', '2024-10-03', NULL, 0),
	(2, 'Administración de Empresas', 'si', '2024-10-03', NULL, 0),
	(3, 'Comercio Internacional', 'si', '2024-10-03', NULL, 0),
	(4, 'Ingeniería Comercial', 'si', '2024-10-03', NULL, 0),
	(5, 'Mercadotecnia', 'si', '2024-10-03', NULL, 0),
	(6, 'Comunicación Audiovisual', 'si', '2024-10-03', NULL, 0),
	(7, 'Contaduría Pública', 'si', '2024-10-03', NULL, 0),
	(8, 'Administración Turística y Hotelería', 'si', '2024-10-03', NULL, 0),
	(9, 'Ingeniería en Sistemas de Computación Administrativa', 'si', '2024-10-03', NULL, 0),
	(10, 'Derecho', 'si', '2024-10-03', NULL, 0);

-- Volcando estructura para tabla urealaca_pov_pad_ureal.t_estudiante
CREATE TABLE IF NOT EXISTS `t_estudiante` (
  `id_estudiante` int unsigned NOT NULL AUTO_INCREMENT,
  `id_carrera` int(10) unsigned zerofill DEFAULT NULL,
  `est_nombres` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `est_apellidos` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `est_email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `est_nombre_usuario` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `est_contrasena` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `nro_contacto` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `genero` varchar(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `prueba` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `activado` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `fecha` date NOT NULL,
  `fecha_act` date DEFAULT NULL,
  `est_ci` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `est_edad` int DEFAULT NULL,
  `nro_referencia` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `cuenta_instagram` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `colegio_proc` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `ocupacion_padre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `ing_mensual_padre` decimal(10,2) DEFAULT NULL,
  `ocupacion_madre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `ing_mensual_madre` decimal(10,2) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_estudiante`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Volcando datos para la tabla urealaca_pov_pad_ureal.t_estudiante: ~9 rows (aproximadamente)
INSERT INTO `t_estudiante` (`id_estudiante`, `id_carrera`, `est_nombres`, `est_apellidos`, `est_email`, `est_nombre_usuario`, `est_contrasena`, `nro_contacto`, `genero`, `prueba`, `activado`, `fecha`, `fecha_act`, `est_ci`, `est_edad`, `nro_referencia`, `cuenta_instagram`, `colegio_proc`, `ocupacion_padre`, `ing_mensual_padre`, `ocupacion_madre`, `ing_mensual_madre`, `estado`) VALUES
	(10, 0000000002, 'Hina', 'Zwei', 'laodklsoado@gmail.com', 'zxcv', 'zxcv', '76767687', 'femenino', '2', 'no', '2024-09-17', '2024-10-03', '98980909', 19, '63524999', '@zweiiia', 'Ue Ia gera', 'Ingeineiro Astrónomo', 12000.00, 'Ama de casa', 0.00, 0),
	(24, 0000000002, 'Alex', 'fernandez', 'kyokushin.alex@gmail.com', 'kyokuale', '12345', '60533303', NULL, '3', 'no', '2024-10-18', NULL, NULL, NULL, NULL, NULL, 'Inglés Católico', NULL, NULL, NULL, NULL, 0),
	(25, 0000000009, 'Oscar', 'Alarcon', 'oscaralarconapaza@gmail.com', 'Oskr', '12345678', '65119114', NULL, '3', 'si', '2024-10-19', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0),
	(27, 0000000001, 'Esteban', 'Pereira', 'Esasasateban@gmail.com', 'Estebann', '123456', '65655998', NULL, '3', 'si', '2024-10-20', '2024-10-21', NULL, NULL, NULL, NULL, 'UE Ramón Valdéz', NULL, NULL, NULL, NULL, 0),
	(28, 0000000002, 'Flavia Eva', 'Romero Chalia', 'flaviaevaromerochalia@gmail.com', 'Flapy', '123456', '72046984', NULL, '3', 'no', '2024-10-21', '2024-10-21', NULL, NULL, NULL, NULL, 'San Jorge 3ro', NULL, NULL, NULL, NULL, 0),
	(30, 0000000009, 'Gabriel Alejandro', 'Zambrana Cerruto', 'gabrielzambranacerruto8@gmail.com', 'CHUNGO', '62288959', '62288959', NULL, '3', 'no', '2024-10-24', NULL, NULL, NULL, NULL, NULL, 'Ureal', NULL, NULL, NULL, NULL, 0),
	(31, 0000000009, 'Anahy', 'Quispe', 'aniexolmelodi@gmail.com', 'Ani', '12345678', '61104582', NULL, '3', 'si', '2024-10-24', NULL, NULL, NULL, NULL, NULL, 'Luis Espinal Camps Aeropuerto', NULL, NULL, NULL, NULL, 0),
	(32, 0000000009, 'Jorge', 'NItales', 'qwerty@gmail.com', 'Elchefe', '123321', '123123', NULL, '3', 'no', '2024-10-24', NULL, NULL, NULL, NULL, NULL, 'qwerty', NULL, NULL, NULL, NULL, 0),
	(35, 0000000006, 'sss', 'sss', 'sss@gmail.com', 'sss', 'sss', '65435454', NULL, '2', 'si', '2025-01-02', '2025-01-13', NULL, NULL, NULL, NULL, 'UE 7 de Enero', NULL, NULL, NULL, NULL, 0);

-- Volcando estructura para tabla urealaca_pov_pad_ureal.t_pregunta
CREATE TABLE IF NOT EXISTS `t_pregunta` (
  `id_pregunta` int unsigned NOT NULL AUTO_INCREMENT,
  `pregunta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `respuesta_1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `respuesta_2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `respuesta_3` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `respuesta_4` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `respuesta_5` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `respuesta` int NOT NULL,
  `explicacion` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `marcas` decimal(10,0) NOT NULL,
  `categoria` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `prueba` int NOT NULL,
  `activado` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `fecha` date NOT NULL,
  `fecha_act` date DEFAULT NULL,
  `preg_img_nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_pregunta`)
) ENGINE=InnoDB AUTO_INCREMENT=149 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Volcando datos para la tabla urealaca_pov_pad_ureal.t_pregunta: ~42 rows (aproximadamente)
INSERT INTO `t_pregunta` (`id_pregunta`, `pregunta`, `respuesta_1`, `respuesta_2`, `respuesta_3`, `respuesta_4`, `respuesta_5`, `respuesta`, `explicacion`, `marcas`, `categoria`, `prueba`, `activado`, `fecha`, `fecha_act`, `preg_img_nombre`, `estado`) VALUES
	(104, '&lt;p&gt;grewgrewgrew VERBAL 2 puntos&lt;/p&gt;', 't', 'r', 'e', 'CORRECTA', 'f', 4, '&lt;p&gt;porque afmeisoafmersioa vfdsiao rjka&amp;nbsp;&lt;/p&gt;', 2, 'Verbal', 2, 'si', '2024-09-10', '2025-01-10', '', 0),
	(105, '&lt;p&gt;25 *2 * 5 *8*8*74 LOG&lt;/p&gt;', '5432', '2345', '546', '767', '98988765', 3, '&lt;p&gt;trewgtre 25 526 1515 6215&lt;/p&gt;', 1, 'Lógica', 2, 'si', '2024-09-10', '2025-01-10', '', 0),
	(106, '&lt;p&gt;25/0=? LOG&lt;/p&gt;', '4', '7', '8765', 'infinito', '?', 5, '&lt;p&gt;??????????????????????&lt;/p&gt;', 5, 'Lógica', 2, 'si', '2024-09-10', '2025-01-10', '', 0),
	(108, '&lt;p&gt;qqqqqqqqqqqqqqqq&lt;/p&gt;', 'q', 'w', 'e', 'r', 't', 1, '&lt;p&gt;fffqqqqq&lt;/p&gt;', 1, 'Verbal', 2, 'si', '2024-09-17', '2025-01-10', 'PreguntaPAD_UREAL5660e75ef49aae15922373f83e322ef5.gif', 0),
	(110, '&lt;p style=&quot;margin-left:0cm; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Selecciona la palabra cuyo significado sea similar:&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;br /&gt;\r\n&lt;span style=&quot;font-size:12.0pt&quot;&gt;&lt;strong&gt;Solemne&lt;/strong&gt; es similar a:&lt;/span&gt;&lt;/p&gt;', 'Suntuoso', 'Político', 'Grandioso', 'Sincerarse', 'Violento', 1, '', 2, 'Verbal', 3, 'si', '2024-09-27', '2024-10-09', '', 0),
	(112, '&lt;p&gt;ttttttttttttt&lt;strong&gt;ttttttttttttt&lt;/strong&gt;&lt;/p&gt;', 'y', 'h', 'y', 'h', 't', 5, '&lt;p&gt;yt54gy54&lt;/p&gt;', 5, 'Verbal', 2, 'si', '2024-09-27', '2025-01-10', '', 0),
	(113, '&lt;p&gt;grewgrew&lt;/p&gt;', '11CORECTA', '22', '33', '44', '55', 1, '&lt;p&gt;explicacion...&lt;/p&gt;', 1, 'Verbal', 2, 'si', '2024-10-01', '2025-01-10', 'PreguntaPAD_UREAL38d0d623a1f1ae95.jpg', 0),
	(114, '&lt;p&gt;Selecciona la palabra cuyo significado sea similar:&lt;br /&gt;\r\n&lt;strong&gt;Iteraci&amp;oacute;n&amp;nbsp;&lt;/strong&gt;es similar a:&lt;/p&gt;', 'individualizar', 'ratificación', 'repetir', 'ramificación', 'desglose', 3, '', 2, 'Verbal', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(115, '&lt;p&gt;Selecciona la palabra cuyo significado sea similar:&lt;br /&gt;\r\n&lt;strong&gt;Fruici&amp;oacute;n&lt;/strong&gt; es similar a:&lt;/p&gt;', 'alegría', 'emoción', 'júbilo', 'relajado', 'deleitar', 5, '', 2, 'Verbal', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(116, '&lt;p style=&quot;margin-left:0cm; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Selecciona la palabra cuyo significado sea opuesto:&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;br /&gt;\r\n&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;&lt;strong&gt;&amp;Eacute;xodo&lt;/strong&gt; es opuesto a:&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;', 'migrar', 'repatriarlo', 'inmigración', 'genocidio', 'conflictuado', 3, '', 2, 'Verbal', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(117, '&lt;p&gt;Selecciona la palabra cuyo significado sea opuesto:&lt;br /&gt;\r\n&lt;strong&gt;Ego&amp;iacute;smo&lt;/strong&gt;&amp;nbsp;es opuesto a:&lt;/p&gt;', 'buenismo', 'colectivismo', 'altruismo', 'cicaterismo', 'amabilidad', 3, '', 2, 'Verbal', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(118, '&lt;p style=&quot;margin-left:0cm; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;strong&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Selecciona la palabra cuyo significado sea semejante al de la palabra en MAY&amp;Uacute;SCULAS:&lt;/span&gt;&lt;/strong&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;El coronel NECESIT&amp;Oacute; setenta y cinco a&amp;ntilde;os &amp;ndash; los setenta y cinco a&amp;ntilde;os de su vida, minuto a minuto- para llegar a ese instante. (Gabriel Garc&amp;iacute;a M&amp;aacute;rquez):&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;', 'precisó', 'sobró', 'ahorró', 'presintió', 'faltó', 1, '', 2, 'Verbal', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(119, '&lt;p&gt;&lt;strong&gt;Selecciona la palabra cuyo significado sea semejante al de la palabra en MAY&amp;Uacute;SCULAS:&lt;/strong&gt;&lt;br /&gt;\r\n&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Se mostraba muy codicioso y atento a los LANCES del juego (Ram&amp;oacute;n del Valle):&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;', 'jugadores', 'accidentes', 'trampas', 'incidentes', 'contenedores', 4, '', 2, 'Verbal', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(120, '&lt;p&gt;&lt;strong&gt;Selecciona la palabra cuyo significado sea semejante al de la palabra en MAY&amp;Uacute;SCULAS:&lt;/strong&gt;&lt;br /&gt;\r\n&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;El principito CUBRE la flor con su fanal todas las noches y vigila a su cordero. Entonces me siento dichoso y todas las estrellas r&amp;iacute;en dulcemente. (Antoine de Saint-Exup&amp;eacute;ry):&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p&gt;&amp;nbsp;&lt;/p&gt;', 'descubrió', 'destapó', 'revistió', 'despejó', 'desnudó', 3, '', 2, 'Verbal', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(121, '&lt;p style=&quot;margin-left:0cm; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;strong&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Elija la alternativa que presenta la secuencia correcta que deben seguir los enunciados para que el sentido global del texto sea coherente.&lt;/span&gt;&lt;/strong&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;strong&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;La planificaci&amp;oacute;n nutricional para los deportistas&lt;/span&gt;&lt;/strong&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;. &lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p style=&quot;margin-left:36pt; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;I. Las dietas de los deportistas que realizan esfuerzos exigentes, por ejemplo, son ricas en prote&amp;iacute;nas y en hidratos de carbono. &lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p style=&quot;margin-left:36pt; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;II. La planificaci&amp;oacute;n nutricional es un aspecto esencial en la preparaci&amp;oacute;n de un deportista de alto nivel. &lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p style=&quot;margin-left:36pt; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;III. El conocimiento de las bases bioqu&amp;iacute;micas y fisiol&amp;oacute;gicas del ejercicio permite conocer las rutas de utilizaci&amp;oacute;n de los nutrientes. &lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p style=&quot;margin-left:36pt; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;IV. La gran variedad de disciplinas deportivas hace que la nutrici&amp;oacute;n requiera cierto grado de especializaci&amp;oacute;n. &lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p style=&quot;margin-left:36pt; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;V. Dicho conocimiento, desde luego, ayuda a entender la suplementaci&amp;oacute;n m&amp;aacute;s adecuada para el periodo de entrenamiento, pre-competici&amp;oacute;n, competici&amp;oacute;n y recuperaci&amp;oacute;n.&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;', 'IV - II - I - V - III', 'III - IV - I - II - V', 'I - V - II - III - IV', 'II - IV - III - V - I', 'V - III - I - IV - I', 4, '', 3, 'Verbal', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(122, '&lt;p style=&quot;margin-left:0cm; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;strong&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Elija la alternativa que presenta la secuencia correcta que deben seguir los enunciados para que el sentido global del texto sea coherente.&lt;/span&gt;&lt;/strong&gt;&lt;/span&gt;&lt;/span&gt;&lt;br /&gt;\r\n&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;A la lucha contra la muerte &lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p style=&quot;margin-left:36pt; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;I. Duplicaci&amp;oacute;n de la vida de algunos gusanos y moscas: un avance prometedor. &lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p style=&quot;margin-left:36pt; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;II. El ADN: centro de atenci&amp;oacute;n de la comunidad cient&amp;iacute;fica. &lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p style=&quot;margin-left:36pt; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;III. Proyecci&amp;oacute;n de posibles t&amp;eacute;cnicas para ser aplicadas en el caso humano. &lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p style=&quot;margin-left:36pt; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;IV. Constante preocupaci&amp;oacute;n del ser humano ante la certeza de la muerte. &lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p style=&quot;margin-left:36pt; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;V. Primeros logros, en el incremento de la esperanza de la vida humana.&amp;nbsp; &lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;', 'IV - II - I - III - V', 'V - IV - II - I - III', 'V - IV - I - II - III', 'IV - V - III - II - I', 'IV - I - II - III – V', 1, '', 3, 'Verbal', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(123, '&lt;p style=&quot;margin-left:0cm; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;strong&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Indique la alternativa que completa adecuadamente el significado de las siguientes oraciones:&lt;/span&gt;&lt;/strong&gt;&lt;/span&gt;&lt;/span&gt;&lt;br /&gt;\r\n&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Qued&amp;oacute; completamente _______ con la imagen que se presentaba ante sus ojos. Desde lo alto de aquella colina, pod&amp;iacute;a _________ la llanura en toda su ________.&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;', 'sorprendido-instaurar-proporción.', 'comprometido-integrar-proyección.', 'impresionado-coludir-amplitud.', 'maravilloso-contemplar-vastedad.', 'ilusionado-descifrar-conjunción.', 4, '', 2, 'Verbal', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(124, '&lt;p style=&quot;margin-left:0cm; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;strong&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Indique la alternativa que completa adecuadamente el significado de las siguientes oraciones:&lt;/span&gt;&lt;/strong&gt;&lt;/span&gt;&lt;/span&gt;&lt;br /&gt;\r\n&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;La lucha por la vida es &amp;aacute;spera, ..............&amp;nbsp; debemos esforzarnos ............... sobrellevarla, incluso con alegr&amp;iacute;a. &lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;', 'pero - por', 'hasta - en', 'y - con', 'por ello - hasta', 'sin embargo - para', 5, '', 2, 'Verbal', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(125, '&lt;p style=&quot;margin-left:0cm; margin-right:0cm&quot;&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;strong&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;COMPRENSI&amp;Oacute;N DE LECTURA&lt;/span&gt;&lt;/strong&gt;&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;\r\n\r\n&lt;p style=&quot;margin-left:0cm; margin-right:0cm&quot;&gt;&lt;em&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;A continuaci&amp;oacute;n, elige la opci&amp;oacute;n que resume mejor el contenido del texto y marca la letra que en el texto se destaca:&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/em&gt;&lt;/p&gt;\r\n\r\n&lt;p&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;&lt;span style=&quot;font-family:&amp;quot;Calibri&amp;quot;,sans-serif&quot;&gt;La racionalidad, seg&amp;uacute;n Popper, no requiere de puntos de partida infalibles &amp;ndash;pues no los hay&amp;ndash;, se trata solamente de una cuesti&amp;oacute;n de m&amp;eacute;todo: la ciencia es una empresa racional porque la racionalidad reside en el proceso por el cual sometemos a cr&amp;iacute;tica y reemplazamos nuestras creencias. Frente al fracaso de diversos intentos para encontrar un algoritmo que nos permita decidir cu&amp;aacute;ndo debemos aceptar una hip&amp;oacute;tesis, Popper propone una serie de reglas metodol&amp;oacute;gicas que &amp;ndash;a su juicio&amp;ndash; nos permiten decidir cu&amp;aacute;ndo debemos rechazarla.&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;', 'Sin método no habría ciencia porque la racionalidad por sí sola es irrelevante.', 'La hipótesis que se rechaza racionalmente debe ser cotejada con la realidad empírica.', 'Popper es uno de los filósofos que condena la vigencia de la racionalidad en la ciencia.', 'Según Popper, en ciencia, la racionalidad nos permite evaluar la validez de una hipótesis.', 'La racionalidad, según Popper, actualmente, carece de vigencia en la teoría científica.', 4, '', 3, 'Verbal', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(126, '&lt;p&gt;&lt;strong&gt;COMPRENSI&amp;Oacute;N DE LECTURA&lt;/strong&gt;&lt;/p&gt;\r\n\r\n&lt;p&gt;&lt;em&gt;A continuaci&amp;oacute;n, elige la opci&amp;oacute;n que resume mejor el contenido del texto y marca la letra que en el texto se destaca:&lt;/em&gt;&lt;br /&gt;\r\n&lt;span style=&quot;font-size:12.0pt&quot;&gt;&lt;span style=&quot;font-family:&amp;quot;Calibri&amp;quot;,sans-serif&quot;&gt;Unos ladrones armados entran en un banco, ponen a los clientes y al personal contra la pared y empiezan a quitarles las carteras, los relojes y las joyas que llevan encima. Hay dos contadores del banco entre los que esperan para que les quiten sus posesiones. De pronto, el primero de ellos le pasa algo a hurtadillas al segundo. Este susurra: &amp;ndash; &amp;iquest;Qu&amp;eacute; es esto? El primero responde tambi&amp;eacute;n en susurro.&amp;ndash; Los cien bolivianos que te deb&amp;iacute;a.&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;', 'Hablan en voz baja los contadores para no ser oídos.', 'El primer contador tenía previsto pagar su deuda.', 'El segundo contador carecía de objetos de valor.', 'Los cien bolivianos salvarían la vida del segundo contador.', 'El segundo contador tendría doble pérdida.', 5, '', 3, 'Verbal', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(127, '&lt;p&gt;&lt;strong&gt;COMPRENSI&amp;Oacute;N DE LECTURA&lt;/strong&gt;&lt;/p&gt;\r\n\r\n&lt;p&gt;&lt;em&gt;A continuaci&amp;oacute;n, elige la opci&amp;oacute;n que resume mejor el contenido del texto y marca la letra que en el texto se destaca:&lt;/em&gt;&lt;br /&gt;\r\n&lt;span style=&quot;font-size:12.0pt&quot;&gt;&lt;span style=&quot;font-family:&amp;quot;Calibri&amp;quot;,sans-serif&quot;&gt;A partir de la primera mitad del siglo VI a.C. los fil&amp;oacute;sofos de la Escuela de Mileto empezaron a preocuparse por el origen del cosmos. Tales de Mileto fue uno de los fil&amp;oacute;sofos destacados de esta escuela y defend&amp;iacute;a que el principio de todo era el agua, fundamentando su teor&amp;iacute;a en el hecho de que el agua era el &amp;uacute;nico elemento que podr&amp;iacute;a encontrarse en los tres estados de la materia: s&amp;oacute;lido, l&amp;iacute;quido y gaseoso. Con respecto a la Tierra, defend&amp;iacute;a que esta flotaba sobre el agua, fuente de todas las cosas.&lt;/span&gt;&lt;/span&gt;&lt;/p&gt;', 'La preocupación de los filósofos griegos por el conocimiento.', 'La vigencia de las ideas de Tales de Mileto en la modernidad.', 'La evolución de la Tierra a partir de la transformación del agua.', 'La posición de Tales de Mileto respecto al origen del cosmos.', 'Los tres estados del agua y la base para dar vida a la naturaleza.', 4, '', 3, 'Verbal', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(128, '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;&lt;span style=&quot;font-family:&amp;quot;Calibri&amp;quot;,sans-serif&quot;&gt;&amp;iquest;Cu&amp;aacute;ntas veces multiplicar&amp;eacute; el 3 por s&amp;iacute; mismo para obtener 243?&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', '3', '4', '5', '6', '7', 3, '', 2, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(129, '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Todos los &amp;ldquo;A&amp;rdquo; son &amp;ldquo;B&amp;rdquo;. Todos los &amp;ldquo;B&amp;rdquo; son &amp;ldquo;C&amp;rdquo;. Hay 20 &amp;ldquo;A&amp;rdquo; y hay 71 &amp;ldquo;C&amp;rdquo;. Un total de 28 &amp;ldquo;C&amp;rdquo; no son &amp;ldquo;B&amp;rdquo;. &amp;iquest;Cu&amp;aacute;ntos &amp;ldquo;B&amp;rdquo; no son &amp;ldquo;A&amp;rdquo;?&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', '24', '51', '23', '37', '71', 3, '', 3, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', 'PreguntaPAD_UREAL3fc788e0efc04cea.png', 0),
	(130, '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Si un tren viaja a 90 km/h y otro tren viaja en la direcci&amp;oacute;n opuesta a 60 km/h, &amp;iquest;cu&amp;aacute;nto tiempo tardar&amp;aacute;n en encontrarse si la distancia entre ellos es de 300 km?&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', '2 horas', '3 horas', '4 horas', '5 horas', '6 horas', 1, '', 3, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(131, '&lt;p&gt;&lt;strong&gt;Determina el tama&amp;ntilde;o del b&amp;uacute;ho&lt;/strong&gt;&lt;/p&gt;', '25', '20', '15', '30', '5', 3, '&lt;p&gt;Supongamos que la altura del &amp;aacute;rbol es X y la del b&amp;uacute;ho es Y.&lt;/p&gt;\r\n\r\n&lt;p&gt;Entonces, X + Y = 230, seg&amp;uacute;n la primera imagen.&lt;/p&gt;\r\n\r\n&lt;p&gt;Ahora, la segunda imagen dice 200 + Y = X.&lt;/p&gt;\r\n\r\n&lt;p&gt;Si colocamos el valor de X en la primera ecuaci&amp;oacute;n, obtenemos 200 + Y + Y = 230.&lt;/p&gt;\r\n\r\n&lt;p&gt;2Y = 30, Y = 15.&lt;/p&gt;\r\n\r\n&lt;p&gt;Ahora, X + Y = 230, X = 215.&lt;/p&gt;\r\n\r\n&lt;p&gt;Por lo tanto, la altura del b&amp;uacute;ho es 15 y la del &amp;aacute;rbol es 215.&lt;/p&gt;', 3, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', 'PreguntaPAD_UREALe729a5dca6ab91a5.png', 0),
	(132, '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Si x, y, z, t son n&amp;uacute;meros naturales no nulos y x = yz + t​, entonces se puede deducir que:&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', 'x es menor que y', 't es menor que y', 'x es mayor que y', 'x es divisible por y', 'y es divisible por t', 3, '', 2, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(133, '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Si de un conjunto se pueden obtener 256 subconjuntos, entonces: &amp;iquest;por cu&amp;aacute;ntos elementos est&amp;aacute; formado el conjunto?&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', '128', '8', '12', '25.6', '80', 2, '', 2, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(134, '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;&lt;span style=&quot;font-family:&amp;quot;Calibri&amp;quot;,sans-serif&quot;&gt;Si se tiene siete n&amp;uacute;meros diferentes, cada uno de los cuales es mayor que 10, el promedio resultante de los siete n&amp;uacute;meros es siempre mayor que:&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', '15', '10', '8', '12', '14', 5, '', 2, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(135, '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Al lanzar dos dados, &amp;iquest;cu&amp;aacute;l es la probabilidad de que las caras orientadas hacia arriba sumen un total de 7 en dos ocasiones consecutivas?&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', '3/1775', '1/998', '1/36', '1/65', '5/88', 3, '', 3, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(136, '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;&lt;span style=&quot;font-family:&amp;quot;Calibri&amp;quot;,sans-serif&quot;&gt;En una hilera de cuatro casas, los Murillo viven al lado de los P&amp;eacute;rez pero no al lado de los Baptista. Si los Baptista no viven al lado de los Gonzales, &amp;iquest;qui&amp;eacute;nes son los vecinos inmediatos de los Gonzales?&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', 'Los Murillo', 'Los Pérez', 'Los Murillo y los Pérez', 'Ninguno', 'No se puede saber', 1, '', 2, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(137, '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;En una gasolinera se han colocado botes de aceite en un exhibidor de tres estantes, como muestra el gr&amp;aacute;fico,d e tal forma que tiene catorce litros de aceite en cada estante. Los botes son de 3 tama&amp;Ntilde;os diferentes: a,b y c. &amp;iquest;Cu&amp;aacute;ntos litros de aceite contiene cada tama&amp;ntilde;o?&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', 'a: 3l; b: 2l; c: 1l', 'a: 4l; b: 3l; c: 2l', 'a: 5l; b: 1.5l; c: 0.5l', 'a: 4l; b: 2l; c: 1l', 'a: 5l; b: 2l; c: 1l', 4, '', 3, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', 'PreguntaPAD_UREAL1e454bcd4b145425.png', 0),
	(138, '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;&amp;iquest;Cu&amp;aacute;les son los factores primos resultantes de la descomposici&amp;oacute;n de 150?&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', '5*5*3*2', '5*5*3*3', '25*6', '25*6*2', '25*6*3', 1, '', 2, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', '', 0),
	(139, '&lt;p style=&quot;margin-left:0cm; margin-right:0cm&quot;&gt;&lt;strong&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;A continuaci&amp;oacute;n, descubra la l&amp;oacute;gica en cada una de las relaciones gr&amp;aacute;ficas, ya sea en la matriz, en la serie o en la analog&amp;iacute;a, y deduzca la figura que se le pide:&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', 'a', 'b', 'c', 'd', 'e', 4, '', 2, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', 'PreguntaPAD_UREALfe4567467ff8555d.png', 0),
	(140, '&lt;p style=&quot;margin-left:0cm; margin-right:0cm&quot;&gt;&lt;strong&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;A continuaci&amp;oacute;n, descubra la l&amp;oacute;gica en cada una de las relaciones gr&amp;aacute;ficas, ya sea en la matriz, en la serie o en la analog&amp;iacute;a, y deduzca la figura que se le pide:&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', 'e', 'd', 'c', 'b', 'a', 3, '', 2, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', 'PreguntaPAD_UREAL09d2480a747e140f.png', 0),
	(141, '&lt;p style=&quot;margin-left:0cm; margin-right:0cm&quot;&gt;&lt;strong&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;A continuaci&amp;oacute;n, descubra la l&amp;oacute;gica en cada una de las relaciones gr&amp;aacute;ficas, ya sea en la matriz, en la serie o en la analog&amp;iacute;a, y deduzca la figura que se le pide:&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', 'a', 'b', 'c', 'd', 'e', 3, '', 2, 'Lógica', 3, 'si', '2024-10-09', '2024-10-24', 'PreguntaPAD_UREAL67e29c3a128e2360.png', 0),
	(142, '&lt;p&gt;&lt;strong&gt;A continuaci&amp;oacute;n, descubra la l&amp;oacute;gica en cada una de las relaciones gr&amp;aacute;ficas, ya sea en la matriz, en la serie o en la analog&amp;iacute;a, y deduzca la figura que se le pide:&lt;/strong&gt;&lt;/p&gt;', 'a', 'b', 'c', 'd', 'e', 1, '', 2, 'Lógica', 3, 'si', '2024-10-09', '2024-10-24', 'PreguntaPAD_UREAL247e4fc55bb162e6.png', 0),
	(143, '&lt;p&gt;&lt;strong&gt;A continuaci&amp;oacute;n, descubra la l&amp;oacute;gica en cada una de las relaciones gr&amp;aacute;ficas, ya sea en la matriz, en la serie o en la analog&amp;iacute;a, y deduzca la figura que se le pide:&lt;/strong&gt;&lt;/p&gt;', 'a', 'b', 'c', 'd', 'e', 4, '', 2, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', 'PreguntaPAD_UREALaf138cfa96c1ea30.png', 0),
	(144, '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;En la figura de 18 planchas &amp;iquest;Cu&amp;aacute;ntas planchas est&amp;aacute;n en contacto, de cara, con otras 3?&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', '4', '10', '8', '6', '12', 3, '', 3, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', 'PreguntaPAD_UREALcd5aee3e13c069a4.png', 0),
	(145, '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Si se sumerge todo el s&amp;oacute;lido en un recipiente de pintura, &amp;iquest;cu&amp;aacute;ntas secciones de la figura &amp;nbsp;resultan pintadas?&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', '38', '40', '42', '48', '50', 3, '', 2, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', 'PreguntaPAD_UREAL9c02a3e8619cd916.png', 0),
	(146, '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Indique cu&amp;aacute;l&amp;nbsp;figura debe ir en el signo de interrogaci&amp;oacute;n.&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', 'a', 'b', 'c', 'd', 'ninguna', 3, '', 2, 'Lógica', 3, 'si', '2024-10-09', '2025-01-06', 'PreguntaPAD_UREAL40f65e06b5e5b0b2.png', 0),
	(147, '&lt;p&gt;&lt;strong&gt;&lt;span style=&quot;font-size:11pt&quot;&gt;&lt;span style=&quot;font-family:Calibri,sans-serif&quot;&gt;&lt;span style=&quot;font-size:12.0pt&quot;&gt;Indique cu&amp;aacute;l de las alternativas corresponde a la analog&amp;iacute;a gr&amp;aacute;fica.&lt;/span&gt;&lt;/span&gt;&lt;/span&gt;&lt;/strong&gt;&lt;/p&gt;', 'A', 'B', 'C', 'D', 'E', 3, '&lt;p&gt;???&lt;/p&gt;', 3, 'Lógica', 3, 'si', '2024-10-09', '2024-10-09', 'PreguntaPAD_UREAL57777c4cbdbcfea2.png', 0),
	(148, '&lt;p&gt;uyfuygfuy&lt;/p&gt;', '1', '2', '3', '4', '5', 3, '&lt;p&gt;ujhvikjbkjbkjb&lt;/p&gt;', 3, 'Lógica', 2, 'si', '2024-10-16', '2025-01-10', '', 0);

-- Volcando estructura para tabla urealaca_pov_pad_ureal.t_prueba
CREATE TABLE IF NOT EXISTS `t_prueba` (
  `id_prueba` int unsigned NOT NULL AUTO_INCREMENT,
  `id_semestre` int unsigned NOT NULL,
  `prueba_nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `duracion` int NOT NULL,
  `preguntasxset` int NOT NULL,
  `total_verbal` int unsigned NOT NULL,
  `total_logica` int unsigned NOT NULL,
  `activado` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `fecha` date NOT NULL,
  `fecha_act` date DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_prueba`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Volcando datos para la tabla urealaca_pov_pad_ureal.t_prueba: ~3 rows (aproximadamente)
INSERT INTO `t_prueba` (`id_prueba`, `id_semestre`, `prueba_nombre`, `duracion`, `preguntasxset`, `total_verbal`, `total_logica`, `activado`, `fecha`, `fecha_act`, `estado`) VALUES
	(2, 2, 'TEST', 1, 6, 3, 3, 'si', '2024-04-04', '2025-01-10', 0),
	(3, 3, 'Prueba de Aptitud y Destrezas 1-2025', 40, 35, 15, 20, 'no', '2024-09-09', '2025-01-06', 0),
	(8, 3, 'Prueba de Aptitud y Destrezas 2', 60, 50, 15, 35, 'no', '2025-01-06', '2025-01-06', 1);

-- Volcando estructura para tabla urealaca_pov_pad_ureal.t_rangos_becas
CREATE TABLE IF NOT EXISTS `t_rangos_becas` (
  `id_beca` int unsigned NOT NULL AUTO_INCREMENT,
  `id_semestre` int unsigned NOT NULL,
  `punt_min` int unsigned NOT NULL,
  `punt_max` int unsigned NOT NULL,
  `porcentaje_beca` decimal(5,2) unsigned NOT NULL DEFAULT '0.00',
  `fecha` datetime NOT NULL,
  `fecha_modif` datetime NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_beca`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Volcando datos para la tabla urealaca_pov_pad_ureal.t_rangos_becas: ~6 rows (aproximadamente)
INSERT INTO `t_rangos_becas` (`id_beca`, `id_semestre`, `punt_min`, `punt_max`, `porcentaje_beca`, `fecha`, `fecha_modif`, `estado`) VALUES
	(1, 1, 0, 30, 25.00, '2024-10-01 18:51:55', '2024-10-03 17:56:09', 0),
	(3, 1, 31, 80, 45.00, '2024-10-03 17:08:47', '2024-10-03 17:56:02', 0),
	(4, 1, 81, 100, 80.00, '2024-10-03 17:56:33', '2024-10-03 17:56:33', 0),
	(5, 3, 0, 50, 5.00, '2024-10-09 16:08:14', '2024-10-09 16:08:14', 0),
	(6, 3, 51, 80, 30.00, '2024-10-09 16:08:34', '2024-10-09 16:08:34', 0),
	(7, 3, 81, 100, 50.00, '2024-10-09 16:09:03', '2024-10-09 16:09:03', 0);

-- Volcando estructura para tabla urealaca_pov_pad_ureal.t_respuesta
CREATE TABLE IF NOT EXISTS `t_respuesta` (
  `id_respuesta` int NOT NULL AUTO_INCREMENT,
  `id_pregunta` int DEFAULT NULL,
  `es_correcta` int DEFAULT NULL,
  `texto_respuesta` text COLLATE utf8mb4_spanish_ci,
  `estado` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_respuesta`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Volcando datos para la tabla urealaca_pov_pad_ureal.t_respuesta: ~0 rows (aproximadamente)

-- Volcando estructura para tabla urealaca_pov_pad_ureal.t_resultado
CREATE TABLE IF NOT EXISTS `t_resultado` (
  `id_resultado` int unsigned NOT NULL AUTO_INCREMENT,
  `id_estudiante` int unsigned NOT NULL,
  `id_pregunta` int unsigned NOT NULL,
  `id_semestre` int unsigned NOT NULL,
  `id_beca` int unsigned NOT NULL,
  `respuesta_usuario` int unsigned NOT NULL,
  `respuesta_correcta` int unsigned NOT NULL,
  `fecha` date NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_resultado`)
) ENGINE=InnoDB AUTO_INCREMENT=1426 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Volcando datos para la tabla urealaca_pov_pad_ureal.t_resultado: ~300 rows (aproximadamente)
INSERT INTO `t_resultado` (`id_resultado`, `id_estudiante`, `id_pregunta`, `id_semestre`, `id_beca`, `respuesta_usuario`, `respuesta_correcta`, `fecha`, `estado`) VALUES
	(747, 25, 114, 2, 0, 4, 3, '2024-10-19', 0),
	(748, 25, 110, 2, 0, 4, 1, '2024-10-19', 0),
	(749, 25, 115, 2, 0, 4, 5, '2024-10-19', 0),
	(750, 25, 116, 2, 0, 5, 3, '2024-10-19', 0),
	(751, 25, 125, 2, 0, 4, 4, '2024-10-19', 0),
	(752, 25, 120, 2, 0, 3, 3, '2024-10-19', 0),
	(753, 25, 121, 2, 0, 1, 4, '2024-10-19', 0),
	(754, 25, 123, 2, 0, 4, 4, '2024-10-19', 0),
	(755, 25, 127, 2, 0, 2, 4, '2024-10-19', 0),
	(756, 25, 118, 2, 0, 3, 1, '2024-10-19', 0),
	(757, 25, 122, 2, 0, 4, 1, '2024-10-19', 0),
	(758, 25, 124, 2, 0, 4, 5, '2024-10-19', 0),
	(759, 25, 119, 2, 0, 1, 4, '2024-10-19', 0),
	(760, 25, 117, 2, 0, 3, 3, '2024-10-19', 0),
	(761, 25, 126, 2, 0, 3, 5, '2024-10-19', 0),
	(762, 25, 130, 2, 0, 2, 1, '2024-10-19', 0),
	(763, 25, 141, 2, 0, 2, 3, '2024-10-19', 0),
	(764, 25, 145, 2, 0, 3, 3, '2024-10-19', 0),
	(765, 25, 132, 2, 0, 2, 3, '2024-10-19', 0),
	(766, 25, 143, 2, 0, 3, 4, '2024-10-19', 0),
	(767, 25, 144, 2, 0, 5, 3, '2024-10-19', 0),
	(768, 25, 147, 2, 0, 4, 3, '2024-10-19', 0),
	(769, 25, 140, 2, 0, 5, 3, '2024-10-19', 0),
	(770, 25, 131, 2, 0, 4, 3, '2024-10-19', 0),
	(771, 25, 146, 2, 0, 4, 3, '2024-10-19', 0),
	(772, 25, 142, 2, 0, 2, 1, '2024-10-19', 0),
	(773, 25, 135, 2, 0, 4, 3, '2024-10-19', 0),
	(774, 25, 138, 2, 0, 5, 1, '2024-10-19', 0),
	(775, 25, 136, 2, 0, 1, 1, '2024-10-19', 0),
	(776, 25, 134, 2, 0, 4, 5, '2024-10-19', 0),
	(777, 25, 128, 2, 0, 3, 3, '2024-10-19', 0),
	(778, 25, 133, 2, 0, 2, 2, '2024-10-19', 0),
	(779, 25, 137, 2, 0, 2, 4, '2024-10-19', 0),
	(780, 25, 139, 2, 0, 3, 4, '2024-10-19', 0),
	(781, 25, 129, 2, 0, 1, 3, '2024-10-19', 0),
	(858, 27, 127, 2, 0, 5, 4, '2024-10-21', 0),
	(859, 27, 117, 2, 0, 4, 3, '2024-10-21', 0),
	(860, 27, 122, 2, 0, 4, 1, '2024-10-21', 0),
	(861, 27, 119, 2, 0, 4, 4, '2024-10-21', 0),
	(862, 27, 124, 2, 0, 4, 5, '2024-10-21', 0),
	(863, 27, 114, 2, 0, 4, 3, '2024-10-21', 0),
	(864, 27, 125, 2, 0, 4, 4, '2024-10-21', 0),
	(865, 27, 115, 2, 0, 4, 5, '2024-10-21', 0),
	(866, 27, 123, 2, 0, 4, 4, '2024-10-21', 0),
	(867, 27, 110, 2, 0, 4, 1, '2024-10-21', 0),
	(868, 27, 120, 2, 0, 3, 3, '2024-10-21', 0),
	(869, 27, 118, 2, 0, 3, 1, '2024-10-21', 0),
	(870, 27, 121, 2, 0, 3, 4, '2024-10-21', 0),
	(871, 27, 126, 2, 0, 3, 5, '2024-10-21', 0),
	(872, 27, 116, 2, 0, 2, 3, '2024-10-21', 0),
	(873, 27, 130, 2, 0, 1, 1, '2024-10-21', 0),
	(874, 27, 143, 2, 0, 2, 4, '2024-10-21', 0),
	(875, 27, 133, 2, 0, 1, 2, '2024-10-21', 0),
	(876, 27, 145, 2, 0, 2, 3, '2024-10-21', 0),
	(877, 27, 134, 2, 0, 2, 5, '2024-10-21', 0),
	(878, 27, 128, 2, 0, 1, 3, '2024-10-21', 0),
	(879, 27, 132, 2, 0, 3, 3, '2024-10-21', 0),
	(880, 27, 136, 2, 0, 2, 1, '2024-10-21', 0),
	(881, 27, 139, 2, 0, 1, 4, '2024-10-21', 0),
	(882, 27, 142, 2, 0, 2, 1, '2024-10-21', 0),
	(883, 27, 138, 2, 0, 3, 1, '2024-10-21', 0),
	(884, 27, 135, 2, 0, 1, 3, '2024-10-21', 0),
	(885, 27, 137, 2, 0, 2, 4, '2024-10-21', 0),
	(886, 27, 140, 2, 0, 3, 3, '2024-10-21', 0),
	(887, 27, 144, 2, 0, 2, 3, '2024-10-21', 0),
	(888, 27, 129, 2, 0, 1, 3, '2024-10-21', 0),
	(889, 27, 131, 2, 0, 2, 3, '2024-10-21', 0),
	(890, 27, 146, 2, 0, 2, 3, '2024-10-21', 0),
	(891, 27, 147, 2, 0, 1, 3, '2024-10-21', 0),
	(892, 27, 141, 2, 0, 2, 3, '2024-10-21', 0),
	(1033, 28, 123, 2, 0, 4, 4, '2024-10-21', 0),
	(1034, 28, 121, 2, 0, 4, 4, '2024-10-21', 0),
	(1035, 28, 114, 2, 0, 2, 3, '2024-10-21', 0),
	(1036, 28, 110, 2, 0, 3, 1, '2024-10-21', 0),
	(1037, 28, 115, 2, 0, 5, 5, '2024-10-21', 0),
	(1038, 28, 124, 2, 0, 5, 5, '2024-10-21', 0),
	(1039, 28, 120, 2, 0, 3, 3, '2024-10-21', 0),
	(1040, 28, 122, 2, 0, 1, 1, '2024-10-21', 0),
	(1041, 28, 117, 2, 0, 3, 3, '2024-10-21', 0),
	(1042, 28, 125, 2, 0, 4, 4, '2024-10-21', 0),
	(1043, 28, 126, 2, 0, 5, 5, '2024-10-21', 0),
	(1044, 28, 118, 2, 0, 1, 1, '2024-10-21', 0),
	(1045, 28, 116, 2, 0, 3, 3, '2024-10-21', 0),
	(1046, 28, 119, 2, 0, 4, 4, '2024-10-21', 0),
	(1047, 28, 127, 2, 0, 4, 4, '2024-10-21', 0),
	(1048, 28, 135, 2, 0, 3, 3, '2024-10-21', 0),
	(1049, 28, 129, 2, 0, 3, 3, '2024-10-21', 0),
	(1050, 28, 143, 2, 0, 4, 4, '2024-10-21', 0),
	(1051, 28, 132, 2, 0, 3, 3, '2024-10-21', 0),
	(1052, 28, 130, 2, 0, 1, 1, '2024-10-21', 0),
	(1053, 28, 144, 2, 0, 3, 3, '2024-10-21', 0),
	(1054, 28, 131, 2, 0, 3, 3, '2024-10-21', 0),
	(1055, 28, 136, 2, 0, 2, 1, '2024-10-21', 0),
	(1056, 28, 140, 2, 0, 1, 3, '2024-10-21', 0),
	(1057, 28, 137, 2, 0, 1, 4, '2024-10-21', 0),
	(1058, 28, 139, 2, 0, 4, 4, '2024-10-21', 0),
	(1059, 28, 138, 2, 0, 1, 1, '2024-10-21', 0),
	(1060, 28, 142, 2, 0, 4, 1, '2024-10-21', 0),
	(1061, 28, 128, 2, 0, 1, 3, '2024-10-21', 0),
	(1062, 28, 134, 2, 0, 5, 5, '2024-10-21', 0),
	(1063, 28, 145, 2, 0, 3, 3, '2024-10-21', 0),
	(1064, 28, 141, 2, 0, 4, 3, '2024-10-21', 0),
	(1065, 28, 146, 2, 0, 3, 3, '2024-10-21', 0),
	(1066, 28, 147, 2, 0, 3, 3, '2024-10-21', 0),
	(1067, 28, 133, 2, 0, 2, 2, '2024-10-21', 0),
	(1068, 30, 118, 2, 0, 3, 1, '2024-10-24', 0),
	(1069, 32, 118, 2, 0, 3, 1, '2024-10-24', 0),
	(1070, 32, 127, 2, 0, 3, 4, '2024-10-24', 0),
	(1071, 30, 119, 2, 0, 4, 4, '2024-10-24', 0),
	(1072, 32, 125, 2, 0, 2, 4, '2024-10-24', 0),
	(1073, 32, 117, 2, 0, 2, 3, '2024-10-24', 0),
	(1074, 32, 124, 2, 0, 3, 5, '2024-10-24', 0),
	(1075, 32, 120, 2, 0, 2, 3, '2024-10-24', 0),
	(1076, 32, 121, 2, 0, 2, 4, '2024-10-24', 0),
	(1077, 32, 110, 2, 0, 3, 1, '2024-10-24', 0),
	(1078, 32, 116, 2, 0, 2, 3, '2024-10-24', 0),
	(1079, 32, 122, 2, 0, 4, 1, '2024-10-24', 0),
	(1080, 32, 126, 2, 0, 2, 5, '2024-10-24', 0),
	(1081, 32, 123, 2, 0, 1, 4, '2024-10-24', 0),
	(1083, 32, 114, 2, 0, 2, 3, '2024-10-24', 0),
	(1084, 32, 115, 2, 0, 3, 5, '2024-10-24', 0),
	(1085, 32, 119, 2, 0, 3, 4, '2024-10-24', 0),
	(1086, 30, 127, 2, 0, 5, 4, '2024-10-24', 0),
	(1087, 30, 114, 2, 0, 1, 3, '2024-10-24', 0),
	(1088, 32, 135, 2, 0, 3, 3, '2024-10-24', 0),
	(1089, 30, 123, 2, 0, 3, 4, '2024-10-24', 0),
	(1094, 30, 124, 2, 0, 5, 5, '2024-10-24', 0),
	(1098, 30, 121, 2, 0, 1, 4, '2024-10-24', 0),
	(1101, 30, 120, 2, 0, 3, 3, '2024-10-24', 0),
	(1103, 30, 125, 2, 0, 4, 4, '2024-10-24', 0),
	(1107, 30, 122, 2, 0, 3, 1, '2024-10-24', 0),
	(1108, 30, 117, 2, 0, 5, 3, '2024-10-24', 0),
	(1113, 30, 126, 2, 0, 5, 5, '2024-10-24', 0),
	(1114, 30, 116, 2, 0, 4, 3, '2024-10-24', 0),
	(1116, 30, 110, 2, 0, 5, 1, '2024-10-24', 0),
	(1117, 30, 115, 2, 0, 4, 5, '2024-10-24', 0),
	(1123, 30, 144, 2, 0, 4, 3, '2024-10-24', 0),
	(1125, 30, 136, 2, 0, 1, 1, '2024-10-24', 0),
	(1131, 30, 129, 2, 0, 1, 3, '2024-10-24', 0),
	(1134, 32, 142, 2, 0, 3, 1, '2024-10-24', 0),
	(1138, 32, 141, 2, 0, 5, 3, '2024-10-24', 0),
	(1139, 32, 137, 2, 0, 3, 4, '2024-10-24', 0),
	(1140, 32, 128, 2, 0, 4, 3, '2024-10-24', 0),
	(1141, 30, 137, 2, 0, 4, 4, '2024-10-24', 0),
	(1142, 32, 129, 2, 0, 2, 3, '2024-10-24', 0),
	(1143, 32, 138, 2, 0, 2, 1, '2024-10-24', 0),
	(1144, 32, 144, 2, 0, 4, 3, '2024-10-24', 0),
	(1145, 32, 147, 2, 0, 4, 3, '2024-10-24', 0),
	(1146, 30, 133, 2, 0, 2, 2, '2024-10-24', 0),
	(1147, 32, 131, 2, 0, 3, 3, '2024-10-24', 0),
	(1148, 32, 140, 2, 0, 2, 3, '2024-10-24', 0),
	(1149, 32, 143, 2, 0, 4, 4, '2024-10-24', 0),
	(1150, 32, 136, 2, 0, 3, 1, '2024-10-24', 0),
	(1151, 32, 134, 2, 0, 3, 5, '2024-10-24', 0),
	(1152, 30, 142, 2, 0, 3, 1, '2024-10-24', 0),
	(1153, 32, 132, 2, 0, 1, 3, '2024-10-24', 0),
	(1154, 32, 139, 2, 0, 2, 4, '2024-10-24', 0),
	(1155, 32, 133, 2, 0, 4, 2, '2024-10-24', 0),
	(1156, 32, 130, 2, 0, 1, 1, '2024-10-24', 0),
	(1157, 32, 146, 2, 0, 3, 3, '2024-10-24', 0),
	(1158, 32, 145, 2, 0, 1, 3, '2024-10-24', 0),
	(1159, 30, 147, 2, 0, 4, 3, '2024-10-24', 0),
	(1160, 30, 131, 2, 0, 4, 3, '2024-10-24', 0),
	(1161, 30, 132, 2, 0, 3, 3, '2024-10-24', 0),
	(1162, 30, 130, 2, 0, 1, 1, '2024-10-24', 0),
	(1163, 31, 124, 2, 0, 1, 5, '2024-10-24', 0),
	(1164, 31, 115, 2, 0, 4, 5, '2024-10-24', 0),
	(1165, 31, 116, 2, 0, 2, 3, '2024-10-24', 0),
	(1166, 31, 114, 2, 0, 2, 3, '2024-10-24', 0),
	(1167, 31, 125, 2, 0, 2, 4, '2024-10-24', 0),
	(1168, 31, 123, 2, 0, 4, 4, '2024-10-24', 0),
	(1169, 31, 119, 2, 0, 3, 4, '2024-10-24', 0),
	(1170, 31, 121, 2, 0, 2, 4, '2024-10-24', 0),
	(1171, 31, 126, 2, 0, 2, 5, '2024-10-24', 0),
	(1172, 31, 117, 2, 0, 3, 3, '2024-10-24', 0),
	(1173, 31, 118, 2, 0, 3, 1, '2024-10-24', 0),
	(1174, 31, 110, 2, 0, 1, 1, '2024-10-24', 0),
	(1175, 31, 122, 2, 0, 1, 1, '2024-10-24', 0),
	(1176, 31, 120, 2, 0, 3, 3, '2024-10-24', 0),
	(1177, 31, 127, 2, 0, 2, 4, '2024-10-24', 0),
	(1178, 31, 144, 2, 0, 5, 3, '2024-10-24', 0),
	(1179, 31, 139, 2, 0, 5, 4, '2024-10-24', 0),
	(1180, 31, 141, 2, 0, 5, 3, '2024-10-24', 0),
	(1181, 31, 138, 2, 0, 3, 1, '2024-10-24', 0),
	(1182, 31, 134, 2, 0, 4, 5, '2024-10-24', 0),
	(1183, 31, 137, 2, 0, 4, 4, '2024-10-24', 0),
	(1184, 31, 129, 2, 0, 4, 3, '2024-10-24', 0),
	(1185, 31, 133, 2, 0, 4, 2, '2024-10-24', 0),
	(1186, 30, 140, 2, 0, 3, 3, '2024-10-24', 0),
	(1187, 31, 136, 2, 0, 3, 1, '2024-10-24', 0),
	(1188, 31, 146, 2, 0, 4, 3, '2024-10-24', 0),
	(1189, 31, 147, 2, 0, 2, 3, '2024-10-24', 0),
	(1190, 31, 128, 2, 0, 2, 3, '2024-10-24', 0),
	(1191, 31, 143, 2, 0, 3, 4, '2024-10-24', 0),
	(1192, 31, 142, 2, 0, 5, 1, '2024-10-24', 0),
	(1193, 31, 140, 2, 0, 2, 3, '2024-10-24', 0),
	(1194, 30, 134, 2, 0, 2, 5, '2024-10-24', 0),
	(1195, 31, 145, 2, 0, 3, 3, '2024-10-24', 0),
	(1196, 31, 135, 2, 0, 4, 3, '2024-10-24', 0),
	(1197, 31, 130, 2, 0, 1, 1, '2024-10-24', 0),
	(1198, 31, 132, 2, 0, 3, 3, '2024-10-24', 0),
	(1199, 31, 131, 2, 0, 3, 3, '2024-10-24', 0),
	(1200, 30, 135, 2, 0, 3, 3, '2024-10-24', 0),
	(1201, 30, 143, 2, 0, 5, 4, '2024-10-24', 0),
	(1202, 30, 145, 2, 0, 3, 3, '2024-10-24', 0),
	(1203, 30, 141, 2, 0, 4, 3, '2024-10-24', 0),
	(1204, 30, 146, 2, 0, 4, 3, '2024-10-24', 0),
	(1205, 30, 128, 2, 0, 4, 3, '2024-10-24', 0),
	(1206, 30, 138, 2, 0, 1, 1, '2024-10-24', 0),
	(1207, 30, 139, 2, 0, 5, 4, '2024-10-24', 0),
	(1336, 35, 104, 3, 5, 2, 2, '2025-01-10', 1),
	(1337, 35, 108, 3, 5, 3, 3, '2025-01-10', 1),
	(1338, 35, 113, 3, 5, 1, 1, '2025-01-10', 1),
	(1339, 35, 148, 3, 5, 5, 2, '2025-01-10', 1),
	(1340, 35, 104, 3, 5, 2, 2, '2025-01-10', 1),
	(1341, 35, 108, 3, 5, 4, 4, '2025-01-10', 1),
	(1342, 35, 112, 3, 5, 1, 1, '2025-01-10', 1),
	(1343, 35, 106, 3, 5, 4, 4, '2025-01-10', 1),
	(1344, 35, 148, 3, 5, 5, 5, '2025-01-10', 1),
	(1345, 35, 105, 3, 5, 4, 2, '2025-01-10', 1),
	(1346, 35, 104, 3, 5, 2, 2, '2025-01-10', 1),
	(1347, 35, 113, 3, 5, 5, 4, '2025-01-10', 1),
	(1348, 35, 108, 3, 5, 3, 4, '2025-01-10', 1),
	(1349, 35, 105, 3, 5, 3, 2, '2025-01-10', 1),
	(1350, 35, 148, 3, 5, 4, 4, '2025-01-10', 1),
	(1351, 35, 106, 3, 5, 2, 1, '2025-01-10', 1),
	(1352, 35, 113, 3, 5, 3, 3, '2025-01-10', 1),
	(1353, 35, 108, 3, 5, 4, 4, '2025-01-10', 1),
	(1354, 35, 104, 3, 5, 3, 3, '2025-01-10', 1),
	(1355, 35, 105, 3, 5, 3, 4, '2025-01-10', 1),
	(1356, 35, 108, 3, 5, 2, 2, '2025-01-10', 1),
	(1357, 35, 112, 3, 5, 5, 5, '2025-01-10', 1),
	(1358, 35, 104, 3, 5, 2, 2, '2025-01-10', 1),
	(1359, 35, 105, 3, 5, 1, 2, '2025-01-10', 1),
	(1360, 35, 113, 3, 5, 5, 5, '2025-01-10', 1),
	(1361, 35, 104, 3, 5, 5, 5, '2025-01-10', 1),
	(1362, 35, 108, 3, 5, 5, 5, '2025-01-10', 1),
	(1363, 35, 106, 3, 5, 5, 4, '2025-01-10', 1),
	(1364, 35, 104, 3, 5, 3, 3, '2025-01-10', 1),
	(1365, 35, 112, 3, 5, 2, 2, '2025-01-10', 1),
	(1366, 35, 108, 3, 5, 5, 3, '2025-01-10', 1),
	(1367, 35, 106, 3, 5, 1, 3, '2025-01-10', 1),
	(1368, 35, 105, 3, 5, 2, 1, '2025-01-10', 1),
	(1369, 35, 112, 3, 5, 4, 4, '2025-01-10', 1),
	(1370, 35, 104, 3, 5, 4, 4, '2025-01-10', 1),
	(1371, 35, 113, 3, 5, 1, 1, '2025-01-10', 1),
	(1372, 35, 106, 3, 5, 4, 1, '2025-01-10', 1),
	(1373, 35, 108, 3, 5, 3, 3, '2025-01-10', 1),
	(1374, 35, 104, 3, 5, 3, 2, '2025-01-10', 1),
	(1375, 35, 112, 3, 5, 3, 2, '2025-01-10', 1),
	(1376, 35, 106, 3, 5, 5, 5, '2025-01-10', 1),
	(1377, 35, 104, 3, 5, 5, 5, '2025-01-10', 1),
	(1378, 35, 108, 3, 5, 5, 5, '2025-01-10', 1),
	(1379, 35, 113, 3, 5, 4, 4, '2025-01-10', 1),
	(1380, 35, 105, 3, 5, 3, 4, '2025-01-10', 1),
	(1381, 35, 148, 3, 5, 4, 5, '2025-01-10', 1),
	(1382, 35, 106, 3, 5, 3, 3, '2025-01-10', 1),
	(1383, 35, 113, 3, 5, 1, 1, '2025-01-10', 1),
	(1384, 35, 112, 3, 5, 5, 5, '2025-01-10', 1),
	(1385, 35, 104, 3, 5, 3, 3, '2025-01-10', 1),
	(1386, 35, 106, 3, 5, 1, 1, '2025-01-10', 1),
	(1387, 35, 148, 3, 5, 3, 5, '2025-01-10', 1),
	(1388, 35, 105, 3, 5, 3, 1, '2025-01-10', 1),
	(1389, 35, 104, 3, 5, 2, 2, '2025-01-10', 1),
	(1390, 35, 108, 3, 5, 5, 5, '2025-01-10', 1),
	(1391, 35, 112, 3, 5, 4, 3, '2025-01-10', 1),
	(1392, 35, 112, 3, 5, 1, 1, '2025-01-10', 1),
	(1393, 35, 108, 3, 5, 3, 4, '2025-01-10', 1),
	(1394, 35, 113, 3, 5, 3, 4, '2025-01-10', 1),
	(1395, 35, 106, 3, 5, 1, 3, '2025-01-10', 1),
	(1396, 35, 104, 3, 5, 1, 1, '2025-01-10', 1),
	(1397, 35, 112, 3, 5, 3, 3, '2025-01-10', 1),
	(1398, 35, 112, 3, 5, 1, 1, '2025-01-12', 1),
	(1399, 35, 113, 3, 5, 2, 2, '2025-01-12', 1),
	(1400, 35, 104, 3, 5, 4, 5, '2025-01-12', 1),
	(1401, 35, 105, 3, 5, 2, 2, '2025-01-12', 1),
	(1402, 35, 148, 3, 5, 4, 1, '2025-01-12', 1),
	(1403, 35, 106, 3, 5, 2, 4, '2025-01-12', 1),
	(1404, 35, 108, 3, 5, 1, 1, '2025-01-12', 1),
	(1405, 35, 113, 3, 5, 4, 4, '2025-01-12', 1),
	(1406, 35, 104, 3, 5, 5, 5, '2025-01-12', 1),
	(1407, 35, 106, 3, 5, 3, 4, '2025-01-12', 1),
	(1408, 35, 105, 3, 5, 3, 3, '2025-01-12', 1),
	(1409, 35, 148, 3, 5, 2, 2, '2025-01-12', 1),
	(1410, 35, 113, 3, 5, 4, 4, '2025-01-12', 1),
	(1411, 35, 108, 3, 5, 1, 1, '2025-01-12', 1),
	(1412, 35, 104, 3, 5, 4, 4, '2025-01-12', 1),
	(1413, 35, 105, 3, 5, 3, 5, '2025-01-13', 1),
	(1414, 35, 148, 3, 5, 5, 2, '2025-01-13', 1),
	(1415, 35, 106, 3, 5, 3, 1, '2025-01-13', 1),
	(1416, 35, 113, 3, 5, 4, 4, '2025-01-13', 1),
	(1417, 35, 108, 3, 5, 5, 5, '2025-01-13', 1),
	(1418, 35, 104, 3, 5, 3, 3, '2025-01-13', 1),
	(1419, 35, 113, 3, 5, 5, 5, '2025-01-13', 1),
	(1420, 35, 104, 3, 5, 4, 4, '2025-01-13', 1),
	(1421, 35, 112, 3, 5, 5, 1, '2025-01-13', 1),
	(1422, 35, 105, 3, 5, 3, 2, '2025-01-13', 1),
	(1423, 35, 108, 3, 5, 5, 5, '2025-01-13', 0),
	(1424, 35, 104, 3, 5, 2, 2, '2025-01-13', 0),
	(1425, 35, 113, 3, 5, 2, 2, '2025-01-13', 0);

-- Volcando estructura para tabla urealaca_pov_pad_ureal.t_resultados_pov
CREATE TABLE IF NOT EXISTS `t_resultados_pov` (
  `id_res_pov` int unsigned NOT NULL AUTO_INCREMENT,
  `id_estudiante` int unsigned NOT NULL,
  `codigo_sugerido` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci,
  `fecha` datetime DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_res_pov`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Volcando datos para la tabla urealaca_pov_pad_ureal.t_resultados_pov: ~1 rows (aproximadamente)
INSERT INTO `t_resultados_pov` (`id_res_pov`, `id_estudiante`, `codigo_sugerido`, `fecha`, `estado`) VALUES
	(11, 35, 'ISR', '2025-01-13 12:13:50', 0);

-- Volcando estructura para tabla urealaca_pov_pad_ureal.t_resultado_resumen
CREATE TABLE IF NOT EXISTS `t_resultado_resumen` (
  `id_resumen` int unsigned NOT NULL AUTO_INCREMENT,
  `id_estudiante` int unsigned NOT NULL,
  `id_semestre` int unsigned NOT NULL,
  `id_beca` int unsigned NOT NULL,
  `marcas` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_resumen`)
) ENGINE=InnoDB AUTO_INCREMENT=234 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Volcando datos para la tabla urealaca_pov_pad_ureal.t_resultado_resumen: ~9 rows (aproximadamente)
INSERT INTO `t_resultado_resumen` (`id_resumen`, `id_estudiante`, `id_semestre`, `id_beca`, `marcas`, `fecha`, `estado`) VALUES
	(208, 25, 2, 0, 21.00, '2024-10-19', 0),
	(210, 27, 2, 0, 20.00, '2024-10-20', 0),
	(213, 27, 2, 0, 20.00, '2024-10-21', 0),
	(214, 28, 2, 0, 79.00, '2024-10-21', 0),
	(216, 31, 2, 0, 29.00, '2024-10-24', 0),
	(217, 32, 2, 0, 16.00, '2024-10-24', 0),
	(218, 30, 2, 0, 40.00, '2024-10-24', 0),
	(232, 35, 3, 6, 62.00, '2025-01-12', 0),
	(233, 35, 3, 5, 31.00, '2025-01-13', 0);

-- Volcando estructura para tabla urealaca_pov_pad_ureal.t_semestres
CREATE TABLE IF NOT EXISTS `t_semestres` (
  `id_semestre` int NOT NULL AUTO_INCREMENT,
  `nombre` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `gestion` int NOT NULL DEFAULT '0',
  `estado` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_semestre`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Volcando datos para la tabla urealaca_pov_pad_ureal.t_semestres: ~3 rows (aproximadamente)
INSERT INTO `t_semestres` (`id_semestre`, `nombre`, `fecha_inicio`, `fecha_fin`, `gestion`, `estado`) VALUES
	(1, '1-2024', '2024-01-28', '2024-06-25', 2024, 0),
	(2, '2-2024', '2024-06-26', '2024-12-31', 2024, 0),
	(3, '1-2025', '2025-01-01', '2025-06-30', 2025, 0);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
