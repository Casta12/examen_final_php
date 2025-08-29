-- Crea la base de datos y la tabla de usuarios
CREATE DATABASE IF NOT EXISTS gestion_usuarios CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE gestion_usuarios;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(150) NOT NULL UNIQUE,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Datos de ejemplo como en la imagen
INSERT INTO usuarios (nombre, correo) VALUES
('carlos', 'carlos@gmail.com'),
('diego',  'diego@gmail.com'),
('jose',   'jose@gmail.com');