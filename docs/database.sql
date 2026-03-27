-- ============================================
-- Base de Datos: ERP Clínica Salud
-- Sistema de Gestión Clínica
-- ============================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS erp_clinica CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE erp_clinica;

-- ============================================
-- Tabla: usuarios
-- ============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'medico', 'recepcionista') NOT NULL DEFAULT 'recepcionista',
    activo TINYINT(1) DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_rol (rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: pacientes
-- ============================================
CREATE TABLE IF NOT EXISTS pacientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(150) NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    genero ENUM('M', 'F', 'Otro') NOT NULL,
    telefono VARCHAR(20),
    email VARCHAR(100),
    direccion TEXT,
    numero_seguro VARCHAR(50),
    tipo_sangre VARCHAR(5),
    alergias TEXT,
    condiciones_preexistentes TEXT,
    contacto_emergencia_nombre VARCHAR(100),
    contacto_emergencia_telefono VARCHAR(20),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    activo TINYINT(1) DEFAULT 1,
    INDEX idx_nombre (nombre_completo),
    INDEX idx_telefono (telefono),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: medicos
-- ============================================
CREATE TABLE IF NOT EXISTS medicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    email VARCHAR(100),
    numero_licencia VARCHAR(50) UNIQUE,
    horario_atencion TEXT,
    activo TINYINT(1) DEFAULT 1,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre),
    INDEX idx_especialidad (especialidad)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: citas
-- ============================================
CREATE TABLE IF NOT EXISTS citas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT NOT NULL,
    medico_id INT NOT NULL,
    fecha_cita DATE NOT NULL,
    hora_cita TIME NOT NULL,
    motivo TEXT,
    estado ENUM('pendiente', 'confirmada', 'completada', 'cancelada') DEFAULT 'pendiente',
    notas TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE,
    FOREIGN KEY (medico_id) REFERENCES medicos(id) ON DELETE CASCADE,
    INDEX idx_fecha (fecha_cita),
    INDEX idx_paciente (paciente_id),
    INDEX idx_medico (medico_id),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: historial_medico
-- ============================================
CREATE TABLE IF NOT EXISTS historial_medico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT NOT NULL,
    medico_id INT NOT NULL,
    cita_id INT,
    fecha_consulta DATE NOT NULL,
    diagnostico TEXT,
    tratamiento TEXT,
    medicamentos TEXT,
    examenes_solicitados TEXT,
    observaciones TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE,
    FOREIGN KEY (medico_id) REFERENCES medicos(id) ON DELETE CASCADE,
    FOREIGN KEY (cita_id) REFERENCES citas(id) ON DELETE SET NULL,
    INDEX idx_paciente (paciente_id),
    INDEX idx_fecha (fecha_consulta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- DATOS INICIALES
-- ============================================

-- Insertar usuarios del sistema
-- Contraseña para Admin: 123456!
-- Contraseña para Pasante: 02120212
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Admin', 'admin@clinica.com', '$2y$10$YGx5vZ8qJ9K3L7mN4pQ6r.XzH8wF5tV2uB9cD1eE3fF4gG5hH6iI7', 'admin'),
('Pasante', 'pasante@clinica.com', '$2y$10$aB2cD3eF4gH5iJ6kL7mN8o.P9qR0sT1uV2wX3yZ4aB5cD6eF7gH8i', 'recepcionista');

-- Insertar médicos de ejemplo
INSERT INTO medicos (nombre, especialidad, telefono, email, numero_licencia, horario_atencion) VALUES
('Dr. Carlos Ramírez', 'Medicina General', '555-0101', 'cramirez@clinica.com', 'MED-001', 'Lunes a Viernes: 8:00 AM - 4:00 PM'),
('Dra. María González', 'Pediatría', '555-0102', 'mgonzalez@clinica.com', 'MED-002', 'Lunes a Viernes: 9:00 AM - 5:00 PM'),
('Dr. Juan Pérez', 'Cardiología', '555-0103', 'jperez@clinica.com', 'MED-003', 'Martes y Jueves: 10:00 AM - 6:00 PM'),
('Dra. Ana Martínez', 'Dermatología', '555-0104', 'amartinez@clinica.com', 'MED-004', 'Lunes, Miércoles, Viernes: 8:00 AM - 2:00 PM');

-- Insertar pacientes de ejemplo
INSERT INTO pacientes (nombre_completo, fecha_nacimiento, genero, telefono, email, direccion, tipo_sangre, contacto_emergencia_nombre, contacto_emergencia_telefono) VALUES
('Juan Pérez López', '1985-03-15', 'M', '555-1001', 'juan.perez@email.com', 'Calle Principal 123', 'O+', 'María Pérez', '555-1002'),
('María García Rodríguez', '1990-07-22', 'F', '555-1003', 'maria.garcia@email.com', 'Avenida Central 456', 'A+', 'Pedro García', '555-1004'),
('Carlos Sánchez Díaz', '1978-11-30', 'M', '555-1005', 'carlos.sanchez@email.com', 'Boulevard Norte 789', 'B+', 'Ana Sánchez', '555-1006');

-- Insertar citas de ejemplo
INSERT INTO citas (paciente_id, medico_id, fecha_cita, hora_cita, motivo, estado) VALUES
(1, 1, CURDATE(), '10:00:00', 'Consulta general', 'confirmada'),
(2, 2, CURDATE(), '11:30:00', 'Control pediátrico', 'pendiente'),
(3, 3, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '14:00:00', 'Revisión cardiológica', 'confirmada'),
(1, 4, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '09:00:00', 'Consulta dermatológica', 'pendiente');

-- ============================================
-- SCRIPT PARA GENERAR HASHES DE CONTRASEÑAS
-- ============================================
-- Para generar los hashes correctos, ejecuta este código PHP:
-- 
-- <?php
-- echo "Admin (123456!): " . password_hash('123456!', PASSWORD_DEFAULT) . "\n";
-- echo "Pasante (02120212): " . password_hash('02120212', PASSWORD_DEFAULT) . "\n";
-- ?>
--
-- Luego actualiza los hashes en la tabla usuarios con:
-- UPDATE usuarios SET password = '[hash_generado]' WHERE email = 'admin@clinica.com';
-- UPDATE usuarios SET password = '[hash_generado]' WHERE email = 'pasante@clinica.com';

-- ============================================
-- FIN DEL SCRIPT
-- ============================================
