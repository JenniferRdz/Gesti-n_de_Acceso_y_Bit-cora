-- =====================================================
-- Base de Datos: gestion_accesos
-- Sistema de Gestión de Acceso y Bitácora Institucional
-- =====================================================

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS gestion_accesos
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE gestion_accesos;

-- =====================================================
-- Tabla: tipo_usuario
-- Almacena los roles/tipos de usuario del sistema
-- =====================================================
CREATE TABLE IF NOT EXISTS tipo_usuario (
    id_tipo INT AUTO_INCREMENT PRIMARY KEY,
    nombre_tipo VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: usuario
-- Almacena la información de los usuarios registrados
-- =====================================================
CREATE TABLE IF NOT EXISTS usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    id_tipo INT NOT NULL,
    CONSTRAINT fk_usuario_tipo FOREIGN KEY (id_tipo)
        REFERENCES tipo_usuario(id_tipo)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: bitacora
-- Registra cada intento de acceso al sistema
-- =====================================================
CREATE TABLE IF NOT EXISTS bitacora (
    id_registro INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    fecha_acceso DATETIME DEFAULT CURRENT_TIMESTAMP,
    direccion_ip VARCHAR(45) NOT NULL,
    exito BOOLEAN NOT NULL DEFAULT 0,
    CONSTRAINT fk_bitacora_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Datos iniciales: Tipos de usuario (mínimo 3)
-- =====================================================
INSERT INTO tipo_usuario (nombre_tipo) VALUES
('Administrador'),
('Operador'),
('Invitado');

-- =====================================================
-- Datos iniciales: Usuarios de prueba (mínimo 2)
-- Contraseñas hasheadas con password_hash() de PHP
-- Password para admin@sistema.com: admin123
-- Password para operador@sistema.com: operador123
-- =====================================================
INSERT INTO usuario (nombre_completo, correo, password, id_tipo) VALUES
('Carlos Administrador', 'admin@sistema.com', '$2y$10$PYCx.Ma.r5yU7uTE5qIM/.BC8kz7gbRx.3/xnqCmN9G6q6SHuHv.C', 1),
('María Operadora', 'operador@sistema.com', '$2y$10$ZjmeKdXvl51hIyDdU8BEsuPVj6ETWZsF6PQOe43vFJ8/cqnPNoMtC', 2);

-- =====================================================
-- Datos de ejemplo: Registros en la bitácora
-- =====================================================
INSERT INTO bitacora (id_usuario, fecha_acceso, direccion_ip, exito) VALUES
(1, '2026-03-05 08:30:00', '192.168.1.100', 1),
(1, '2026-03-05 09:15:00', '192.168.1.100', 1),
(2, '2026-03-05 10:00:00', '192.168.1.105', 0),
(2, '2026-03-05 10:02:00', '192.168.1.105', 1),
(1, '2026-03-05 11:45:00', '10.0.0.50', 1);
