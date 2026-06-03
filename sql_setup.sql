-- Base usada por el archivo config.bd.php
CREATE DATABASE IF NOT EXISTS expedientes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE expedientes;

-- Tabla de usuarios para el laboratorio
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Apellido VARCHAR(100) NOT NULL,
    Correo VARCHAR(150) NOT NULL UNIQUE,
    HashMagic VARCHAR(255) NOT NULL,
    Sexo CHAR(1) NOT NULL,
    secret_2fa VARCHAR(255) NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Si ya tenía la tabla usuarios y solo falta el campo 2FA, use esto:
-- ALTER TABLE usuarios ADD secret_2fa VARCHAR(255) NULL AFTER HashMagic;

-- Usuario de base de datos con privilegios limitados.
-- Esto debe ejecutarlo un usuario administrador de MySQL una sola vez.
CREATE USER IF NOT EXISTS 'auth_app'@'localhost' IDENTIFIED BY 'AuthApp_2026!';

-- Privilegios mínimos para la aplicación:
-- SELECT: consultar usuario
-- INSERT: registrar usuario
-- UPDATE: guardar secret_2fa
-- No se otorga DROP, ALTER, CREATE ni GRANT.
GRANT SELECT, INSERT, UPDATE ON expedientes.usuarios TO 'auth_app'@'localhost';
FLUSH PRIVILEGES;
