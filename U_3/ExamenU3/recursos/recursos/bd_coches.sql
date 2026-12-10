DROP DATABASE IF EXISTS bd_alquiler_coches;
CREATE DATABASE bd_alquiler_coches CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bd_alquiler_coches;

-- =========================
-- TABLA VEHICULOS
-- =========================
CREATE TABLE vehiculos (
    id_vehiculo INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(15) UNIQUE NOT NULL,
    marca VARCHAR(60) NOT NULL,
    modelo VARCHAR(80) NOT NULL,
    anio INT NOT NULL,
    precio_dia DECIMAL(6, 2) NOT NULL,
    imagen VARCHAR(255) NOT NULL,
    disponible TINYINT(1) NOT NULL DEFAULT 1
);

-- =========================
-- TABLA ALQUILERES
-- =========================
CREATE TABLE alquileres (
    id_alquiler INT AUTO_INCREMENT PRIMARY KEY,
    id_vehiculo INT NOT NULL,
    nombre_cliente VARCHAR(120) NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE DEFAULT NULL,
    FOREIGN KEY (id_vehiculo) REFERENCES vehiculos(id_vehiculo) ON DELETE CASCADE
);

-- Datos iniciales de vehículos
INSERT INTO vehiculos (id_vehiculo, matricula, marca, modelo, anio, precio_dia, imagen, disponible) VALUES
(1, '4821-LMP', 'Toyota', 'Corolla Hybrid', 2023, 45.00, 'imagenes/toyota_corolla.png', 1),
(2, '9104-MKR', 'Seat', 'León FR', 2022, 42.50, 'imagenes/seat_leon.png', 0),
(3, '3319-KST', 'Hyundai', 'Tucson', 2024, 58.00, 'imagenes/hyundai_tucson.png', 1),
(4, '7750-JBC', 'Volkswagen', 'Golf GTI', 2021, 65.00, 'imagenes/vw_golf.png', 0),
(5, '1209-NDF', 'Renault', 'Clio E-Tech', 2024, 38.00, 'imagenes/renault_clio.png', 1),
(6, '6543-LRT', 'Toyota', 'RAV4', 2023, 62.00, 'imagenes/toyota_rav4.png', 1),
(7, '8892-MNV', 'Peugeot', '3008 GT', 2022, 54.00, 'imagenes/peugeot_3008.png', 0);

-- Alquileres activos (correspondientes a los vehículos con disponible = 0)
INSERT INTO alquileres (id_vehiculo, nombre_cliente, fecha_inicio, fecha_fin) VALUES
(2, 'Carlos Mendoza Ruiz', '2026-12-05', NULL),
(4, 'Laura Gómez Navarro', '2026-12-08', NULL),
(7, 'Javier Ortega Castillo', '2026-12-09', NULL);