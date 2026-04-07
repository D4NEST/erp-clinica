-- Backup ERP Clínica Salud
-- Generado: 2026-04-07 21:11:12

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','recepcionista','visualizador') NOT NULL DEFAULT 'visualizador',
  `activo` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`, `activo`, `fecha_creacion`) VALUES
('1', 'Administrador', 'admin@clinica.com', '123456', 'admin', '1', '2026-04-07 15:04:46'),
('2', 'Recepcionista', 'recepcion@clinica.com', '123456', 'recepcionista', '1', '2026-04-07 15:04:46'),
('3', 'Visualizador', 'viewer@clinica.com', '123456', 'visualizador', '1', '2026-04-07 15:04:46');

DROP TABLE IF EXISTS `medicos`;
CREATE TABLE `medicos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `especialidad` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `numero_licencia` varchar(50) DEFAULT NULL,
  `horario_atencion` text DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero_licencia` (`numero_licencia`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `medicos` (`id`, `nombre`, `especialidad`, `telefono`, `email`, `numero_licencia`, `horario_atencion`, `activo`, `fecha_registro`) VALUES
('1', 'Dr. Carlos Ramírez', 'Medicina General', '555-0101', 'cramirez@clinica.com', 'MED-001', 'Lunes a Viernes 8:00-16:00', '1', '2026-04-07 15:04:46'),
('2', 'Dra. María González', 'Pediatría', '555-0102', 'mgonzalez@clinica.com', 'MED-002', 'Lunes a Viernes 9:00-17:00', '1', '2026-04-07 15:04:46'),
('3', 'Dr. Juan Pérez', 'Cardiología', '555-0103', 'jperez@clinica.com', 'MED-003', 'Martes y Jueves 10:00-18:00', '1', '2026-04-07 15:04:46');

DROP TABLE IF EXISTS `pacientes`;
CREATE TABLE `pacientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_completo` varchar(150) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `genero` enum('M','F','Otro') NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `tipo_sangre` varchar(5) DEFAULT NULL,
  `alergias` text DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pacientes` (`id`, `nombre_completo`, `fecha_nacimiento`, `genero`, `telefono`, `email`, `direccion`, `tipo_sangre`, `alergias`, `activo`, `fecha_registro`) VALUES
('1', 'Juan Pérez López', '1985-03-15', 'M', '555-1001', 'juan@email.com', 'Calle Principal 123', 'O+', NULL, '1', '2026-04-07 15:04:46'),
('2', 'María García Rodríguez', '1990-07-22', 'F', '555-1003', 'maria@email.com', 'Avenida Central 456', 'A+', NULL, '1', '2026-04-07 15:04:46'),
('3', 'Carlos Sánchez Díaz', '1978-11-30', 'M', '555-1005', 'carlos@email.com', 'Boulevard Norte 789', 'B+', NULL, '1', '2026-04-07 15:04:46');

DROP TABLE IF EXISTS `citas`;
CREATE TABLE `citas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha_cita` date NOT NULL,
  `hora_cita` time NOT NULL,
  `motivo` text DEFAULT NULL,
  `estado` enum('pendiente','confirmada','completada','cancelada') DEFAULT 'pendiente',
  `notas` text DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `paciente_id` (`paciente_id`),
  KEY `medico_id` (`medico_id`),
  CONSTRAINT `citas_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `citas_ibfk_2` FOREIGN KEY (`medico_id`) REFERENCES `medicos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `citas` (`id`, `paciente_id`, `medico_id`, `fecha_cita`, `hora_cita`, `motivo`, `estado`, `notas`, `fecha_creacion`) VALUES
('1', '1', '1', '2026-04-07', '10:00:00', 'Consulta general', 'confirmada', NULL, '2026-04-07 15:04:46'),
('2', '2', '2', '2026-04-07', '11:30:00', 'Control pediátrico', 'pendiente', NULL, '2026-04-07 15:04:46'),
('3', '3', '3', '2026-04-08', '14:00:00', 'Revisión cardiológica', 'confirmada', NULL, '2026-04-07 15:04:46');

DROP TABLE IF EXISTS `historial_medico`;
CREATE TABLE `historial_medico` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `cita_id` int(11) DEFAULT NULL,
  `fecha_consulta` date NOT NULL,
  `diagnostico` text DEFAULT NULL,
  `tratamiento` text DEFAULT NULL,
  `medicamentos` text DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `paciente_id` (`paciente_id`),
  KEY `medico_id` (`medico_id`),
  KEY `cita_id` (`cita_id`),
  CONSTRAINT `historial_medico_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `historial_medico_ibfk_2` FOREIGN KEY (`medico_id`) REFERENCES `medicos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `historial_medico_ibfk_3` FOREIGN KEY (`cita_id`) REFERENCES `citas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS=1;
