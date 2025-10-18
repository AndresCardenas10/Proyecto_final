-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.4.3 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para db_barberia22
CREATE DATABASE IF NOT EXISTS `db_barberia22` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_barberia22`;

-- Volcando estructura para procedimiento db_barberia22.configurar_barbero
DELIMITER //
CREATE PROCEDURE `configurar_barbero`(
    IN p_barbero_id INT,
    IN p_usa_horario_base BOOLEAN,
    IN p_activo_barbero BOOLEAN
)
BEGIN
    UPDATE usuarios 
    SET usa_horario_base = p_usa_horario_base,
        activo_barbero = p_activo_barbero
    WHERE id = p_barbero_id AND rol = 'barbero';
END//
DELIMITER ;

-- Volcando estructura para tabla db_barberia22.dias_especiales
CREATE TABLE IF NOT EXISTS `dias_especiales` (
  `id` int NOT NULL AUTO_INCREMENT,
  `barbero_id` int DEFAULT NULL,
  `fecha` date NOT NULL,
  `tipo` enum('vacaciones','feriado','enfermedad') NOT NULL,
  `descripcion` text,
  `todo_el_dia` tinyint(1) DEFAULT '1',
  `hora_inicio` time DEFAULT NULL,
  `hora_fin` time DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `barbero_id` (`barbero_id`),
  CONSTRAINT `dias_especiales_ibfk_1` FOREIGN KEY (`barbero_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db_barberia22.dias_especiales: ~0 rows (aproximadamente)

-- Volcando estructura para tabla db_barberia22.horarios_barberos
CREATE TABLE IF NOT EXISTS `horarios_barberos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `barbero_id` int NOT NULL,
  `dia_semana` enum('lunes','martes','miercoles','jueves','viernes','sabado','domingo') NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `barbero_id` (`barbero_id`),
  CONSTRAINT `horarios_barberos_ibfk_1` FOREIGN KEY (`barbero_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db_barberia22.horarios_barberos: ~18 rows (aproximadamente)
INSERT IGNORE INTO `horarios_barberos` (`id`, `barbero_id`, `dia_semana`, `hora_inicio`, `hora_fin`, `activo`) VALUES
	(1, 2, 'lunes', '09:00:00', '20:00:00', 1),
	(2, 2, 'martes', '09:00:00', '20:00:00', 1),
	(3, 2, 'miercoles', '09:00:00', '20:00:00', 1),
	(4, 2, 'jueves', '09:00:00', '20:00:00', 1),
	(5, 2, 'viernes', '09:00:00', '20:00:00', 1),
	(6, 2, 'sabado', '09:00:00', '18:00:00', 1),
	(7, 3, 'lunes', '09:00:00', '20:00:00', 1),
	(8, 3, 'martes', '09:00:00', '20:00:00', 1),
	(9, 3, 'miercoles', '09:00:00', '20:00:00', 1),
	(10, 3, 'jueves', '09:00:00', '20:00:00', 1),
	(11, 3, 'viernes', '09:00:00', '20:00:00', 1),
	(12, 3, 'sabado', '09:00:00', '18:00:00', 1),
	(13, 4, 'lunes', '09:00:00', '20:00:00', 1),
	(14, 4, 'martes', '09:00:00', '20:00:00', 1),
	(15, 4, 'miercoles', '09:00:00', '20:00:00', 1),
	(16, 4, 'jueves', '09:00:00', '20:00:00', 1),
	(17, 4, 'viernes', '09:00:00', '20:00:00', 1),
	(18, 4, 'sabado', '09:00:00', '18:00:00', 1);

-- Volcando estructura para tabla db_barberia22.horarios_base
CREATE TABLE IF NOT EXISTS `horarios_base` (
  `id` int NOT NULL AUTO_INCREMENT,
  `dia_semana` enum('lunes','martes','miercoles','jueves','viernes','sabado','domingo') NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db_barberia22.horarios_base: ~6 rows (aproximadamente)
INSERT IGNORE INTO `horarios_base` (`id`, `dia_semana`, `hora_inicio`, `hora_fin`, `activo`) VALUES
	(1, 'lunes', '09:00:00', '20:00:00', 1),
	(2, 'martes', '09:00:00', '20:00:00', 1),
	(3, 'miercoles', '09:00:00', '20:00:00', 1),
	(4, 'jueves', '09:00:00', '20:00:00', 1),
	(5, 'viernes', '09:00:00', '20:00:00', 1),
	(6, 'sabado', '09:00:00', '18:00:00', 1);

-- Volcando estructura para procedimiento db_barberia22.obtener_barberos_disponibles
DELIMITER //
CREATE PROCEDURE `obtener_barberos_disponibles`(
    IN p_fecha DATE,
    IN p_hora TIME
)
BEGIN
    SELECT 
        u.id,
        u.nombre,
        u.foto_perfil,
        u.email,
        u.telefono,
        CASE 
            WHEN u.usa_horario_base = 1 THEN 'Horario Estándar'
            ELSE 'Horario Personalizado'
        END as tipo_horario
    FROM usuarios u
    WHERE u.rol = 'barbero' 
    AND u.activo_barbero = 1
    AND verificar_disponibilidad_barbero(u.id, p_fecha, p_hora) = TRUE
    ORDER BY u.nombre;
END//
DELIMITER ;

-- Volcando estructura para tabla db_barberia22.reservas
CREATE TABLE IF NOT EXISTS `reservas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `cliente_id` int DEFAULT NULL,
  `barbero_id` int DEFAULT NULL,
  `servicio_id` int DEFAULT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `estado` enum('pendiente','confirmada','en_progreso','completada','cancelada','no_show') DEFAULT 'pendiente',
  `notas` text,
  `duracion_real` int DEFAULT NULL,
  `precio_final` decimal(8,2) DEFAULT NULL,
  `calificacion` int DEFAULT NULL,
  `comentario_calificacion` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`),
  KEY `barbero_id` (`barbero_id`),
  KEY `servicio_id` (`servicio_id`),
  CONSTRAINT `reservas_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `usuarios` (`id`),
  CONSTRAINT `reservas_ibfk_2` FOREIGN KEY (`barbero_id`) REFERENCES `usuarios` (`id`),
  CONSTRAINT `reservas_ibfk_3` FOREIGN KEY (`servicio_id`) REFERENCES `servicios` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db_barberia22.reservas: ~2 rows (aproximadamente)
INSERT IGNORE INTO `reservas` (`id`, `cliente_id`, `barbero_id`, `servicio_id`, `fecha`, `hora`, `estado`, `notas`, `duracion_real`, `precio_final`, `calificacion`, `comentario_calificacion`, `created_at`, `updated_at`) VALUES
	(1, 1, 4, 1, '2025-10-09', '11:44:00', 'completada', '', NULL, NULL, NULL, NULL, '2025-10-08 21:44:00', '2025-10-17 17:00:22'),
	(2, 7, 2, 14, '2025-10-10', '16:40:00', 'completada', '', NULL, NULL, NULL, NULL, '2025-10-09 15:40:59', '2025-10-17 17:00:22'),
	(3, 9, 4, 6, '2025-10-20', '10:00:00', 'completada', '', NULL, NULL, 1, 'buen trato al cliente', '2025-10-17 21:44:44', '2025-10-17 17:34:58'),
	(4, 10, 3, 3, '2025-10-18', '09:00:00', 'completada', '', NULL, NULL, 1, 'buen servicio\n', '2025-10-17 21:54:41', '2025-10-17 17:01:07');

-- Volcando estructura para tabla db_barberia22.servicios
CREATE TABLE IF NOT EXISTS `servicios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text,
  `precio` decimal(8,2) NOT NULL,
  `duracion` int NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db_barberia22.servicios: ~15 rows (aproximadamente)
INSERT IGNORE INTO `servicios` (`id`, `nombre`, `descripcion`, `precio`, `duracion`, `imagen`, `activo`) VALUES
	(1, 'Corte Clásico / Taper', 'Servicio esencial con asesoría profesional, corte de tu elección (clásico, taper cut, crew cut), lavado con shampoo de primera y peinado final con productos de alta calidad.', 30.00, 45, NULL, 1),
	(2, 'Corte Fade Experto', 'Perfeccionamos los estilos más populares (High, Mid o Low Fade) con técnica de degradado a máquina y navaja. Incluye lavado, masaje capilar relajante y peinado con el estilo más actual.', 35.00, 50, NULL, 1),
	(3, 'Corte VIP + Masaje', 'La experiencia de corte definitiva. Incluye asesoría de imagen detallada, corte de tu elección, masaje relajante de hombros y cuello, lavado, peinado con productos premium y bebida de cortesía.', 50.00, 60, NULL, 1),
	(4, 'Corte para Niños/Jóvenes', 'Servicio especial para menores de 12 años. Incluye corte moderno o clásico a su gusto, peinado sencillo y ambiente cómodo.', 25.00, 35, NULL, 1),
	(5, 'Arreglo y Perfilado de Barba', 'Mantén tu barba impecable. Incluye recorte y delineado con máquina y tijera, perfilado de contornos con navaja, aplicación de aceites hidratantes y aftershave para acabado profesional.', 25.00, 30, NULL, 1),
	(6, 'Afeitado Tradicional con Ritual', 'Clásico que no pasa de moda. Disfruta de técnica de toallas calientes para abrir poros, afeitado a navaja con espuma o gel especial, y toalla fría con aftershave para cierre de poros suave.', 40.00, 45, NULL, 1),
	(7, 'Tratamiento de Barba Premium', 'Ideal para barbas largas o secas. Incluye lavado profundo con shampoo especial para barba, vaporización para suavizar el vello, aplicación de mascarilla nutritiva y bálsamo hidratante para brillo saludable.', 35.00, 40, NULL, 1),
	(8, 'Combo "Look Completo"', 'Combina tu Corte Clásico/Fade con el Arreglo y Perfilado de Barba en una sola cita. Opción perfecta para salir con cambio de imagen total y coherente. (¡Recomendado!)', 60.00, 75, NULL, 1),
	(9, 'Mascarilla Facial Purificante', 'Tratamiento enfocado en limpieza. Incluye vapor para abrir poros y aplicación de mascarilla de carbón o arcilla que ayuda a remover puntos negros y espinillas, dejando piel fresca y limpia.', 30.00, 35, NULL, 1),
	(10, 'Exfoliación Facial Revitalizante', 'Limpia tu rostro en profundidad. Usamos crema exfoliante y masajeadores para eliminar células muertas, reducir brillos y aumentar suavidad facial.', 25.00, 30, NULL, 1),
	(11, 'Diseño y Perfilado de Cejas', 'Complementa tu corte con servicio que define tu mirada. Incluye limpieza, recorte y perfilado de cejas para armonizar tu rostro, realizado con tijera y/o navaja.', 20.00, 25, NULL, 1),
	(12, 'Corte Clásico', 'Corte de cabello tradicional', 25.00, 30, NULL, 1),
	(13, 'Corte Moderno', 'Corte con técnicas actuales', 30.00, 45, NULL, 1),
	(14, 'Arreglo de Barba', 'Arreglo y perfilado de barba', 20.00, 25, NULL, 1),
	(15, 'Corte y Barba', 'Combo completo', 40.00, 60, NULL, 1);

-- Volcando estructura para tabla db_barberia22.testimonios
CREATE TABLE IF NOT EXISTS `testimonios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `cliente_id` int DEFAULT NULL,
  `barbero_id` int DEFAULT NULL,
  `comentario` text NOT NULL,
  `calificacion` int DEFAULT '5',
  `fecha_creacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` enum('pendiente','aprobado','rechazado') DEFAULT 'pendiente',
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`),
  CONSTRAINT `testimonios_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db_barberia22.testimonios: ~0 rows (aproximadamente)
INSERT IGNORE INTO `testimonios` (`id`, `cliente_id`, `barbero_id`, `comentario`, `calificacion`, `fecha_creacion`, `estado`) VALUES
	(1, 9, 4, 'buen trato al cliente', 1, '2025-10-17 22:34:58', 'pendiente');

-- Volcando estructura para tabla db_barberia22.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `rol` enum('cliente','barbero','admin') DEFAULT 'cliente',
  `foto_perfil` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT '1',
  `fecha_registro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `usa_horario_base` tinyint(1) DEFAULT '1',
  `activo_barbero` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db_barberia22.usuarios: ~9 rows (aproximadamente)
INSERT IGNORE INTO `usuarios` (`id`, `nombre`, `email`, `password`, `telefono`, `rol`, `foto_perfil`, `activo`, `fecha_registro`, `usa_horario_base`, `activo_barbero`) VALUES
	(1, 'Andres Cardenas', 'andrescardenas10@gmail.com', '$2y$10$tBXEKr43ALVjA9AYFqiP4eIXv1Lh949CY10zZ/e5OZ09bbEDkirZO', '3046331111', 'cliente', NULL, 1, '2025-10-08 20:52:58', 1, 1),
	(2, 'Juan Perez', 'juan.perez@barberia.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '311-111-1111', 'barbero', NULL, 1, '2025-10-08 21:24:22', 1, 1),
	(3, 'Pedro Gonzales', 'pedro.gonzales@barberia.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '311-222-2222', 'barbero', NULL, 1, '2025-10-08 21:24:22', 1, 1),
	(4, 'Camilo Zuñiga', 'camilo.zuniga@barberia.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '311-333-3333', 'barbero', NULL, 1, '2025-10-08 21:24:22', 1, 1),
	(5, 'Juan Ruiz', 'juan.ruiz@barberia.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '311-444-4444', 'admin', NULL, 1, '2025-10-08 21:24:23', 1, 1),
	(6, 'Felipe Arroyo', 'felipe.arroyo@barberia.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '311-555-5555', 'admin', NULL, 1, '2025-10-08 21:24:23', 1, 1),
	(7, 'Carlos Ugarte', 'carlosugarte@gmail.com', '$2y$10$Duh3AssvwcTxtLVaTmbns.1DzUYns34ltVVHcDg85IbmV7NRsULYq', '2020333666', 'cliente', NULL, 1, '2025-10-09 15:39:09', 1, 1),
	(8, 'Oscar montilla', 'oscarmontilla@gmail.com', '$2y$10$Ksm9qw0il/zh25Ef8BqDzu7cvqI0I/Cm7SLwLssscWobtEfp1qo86', '3026559988', 'cliente', NULL, 1, '2025-10-12 17:14:03', 1, 1),
	(9, 'Jesus Ramos', 'jesusr15@gmail.com', '$2y$10$U/xEwgYjNUMPb80IxPCaguXDGumb.Q0BpF3q/CNQh8dRO0Y.NLkiK', '3004556688', 'cliente', NULL, 1, '2025-10-13 22:36:48', 1, 1),
	(10, 'Sebastian Ruiz', 'sebastianruiz@gmail.com', '$2y$10$1EUq9BO2ZPi5b52HrOQJpOcj1yynM00dxj0oFm3IqwEjEWlP5vPEi', '3005667722', 'cliente', NULL, 1, '2025-10-17 21:53:24', 1, 1);

-- Volcando estructura para función db_barberia22.verificar_disponibilidad_barbero
DELIMITER //
CREATE FUNCTION `verificar_disponibilidad_barbero`(
    p_barbero_id INT,
    p_fecha DATE,
    p_hora TIME
) RETURNS tinyint(1)
    READS SQL DATA
    DETERMINISTIC
BEGIN
    DECLARE v_dia_semana VARCHAR(10);
    DECLARE v_disponible BOOLEAN DEFAULT FALSE;

    -- Obtener el nombre del día de la semana y traducirlo al español
    SET v_dia_semana = LOWER(DAYNAME(p_fecha));
    SET v_dia_semana = CASE v_dia_semana
        WHEN 'monday' THEN 'lunes'
        WHEN 'tuesday' THEN 'martes'
        WHEN 'wednesday' THEN 'miercoles'
        WHEN 'thursday' THEN 'jueves'
        WHEN 'friday' THEN 'viernes'
        WHEN 'saturday' THEN 'sabado'
        WHEN 'sunday' THEN 'domingo'
        ELSE v_dia_semana
    END;

    -- Verificar si existe un horario activo para el barbero ese día
    IF EXISTS (
        SELECT 1
        FROM horarios_barberos
        WHERE barbero_id = p_barbero_id
          AND dia_semana = v_dia_semana
          AND p_hora BETWEEN hora_inicio AND hora_fin
          AND activo = 1
    ) THEN
        SET v_disponible = TRUE;
    END IF;

    RETURN v_disponible;
END//
DELIMITER ;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
