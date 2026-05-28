-- Base de datos: usuarios_mvc
-- Ejecutar este archivo en phpMyAdmin o MySQL

CREATE DATABASE IF NOT EXISTS usuarios_mvc;
USE usuarios_mvc;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'user') DEFAULT 'user',
    activo BOOLEAN DEFAULT TRUE,
    ultimo_acceso DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Contraseña: 'password' (encriptada con bcrypt)
INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Administrador', 'admin@sistema.com', '$2y$10$92IXUNPkj0r0Q5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Agregar columna avatar
ALTER TABLE usuarios ADD COLUMN avatar VARCHAR(255) DEFAULT NULL;