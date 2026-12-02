CREATE DATABASE IF NOT EXISTS bd_pilotos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bd_pilotos;

CREATE TABLE pilotos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    escuderia VARCHAR(100) NOT NULL,
    edad INT NOT NULL,
    foto VARCHAR(255) NOT NULL
);

CREATE TABLE titulos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    piloto_id INT NOT NULL,
    anio INT NOT NULL,
    escuderia VARCHAR(100) NOT NULL,
    FOREIGN KEY (piloto_id) REFERENCES pilotos(id) ON DELETE CASCADE
);

INSERT INTO pilotos (id, nombre, escuderia, edad, foto) VALUES
(1, 'George Russell', 'Mercedes', 28, 'fotos/russell.png'),
(2, 'Kimi Antonelli', 'Mercedes', 20, 'fotos/antonelli.png'),
(3, 'Fernando Alonso', 'Aston Martin', 45, 'fotos/alonso.png'),
(4, 'Carlos Sainz', 'Williams', 32, 'fotos/sainz.png'),
(5, 'Max Verstappen', 'Red Bull Racing', 29, 'fotos/verstappen.png'),
(6, 'Lewis Hamilton', 'Ferrari', 41, 'fotos/hamilton.png'),
(7, 'Charles Leclerc', 'Ferrari', 29, 'fotos/leclerc.png');

INSERT INTO titulos (piloto_id, anio, escuderia) VALUES
(3, 2005, 'Renault'),
(3, 2006, 'Renault'),
(5, 2021, 'Red Bull Racing'),
(5, 2022, 'Red Bull Racing'),
(5, 2023, 'Red Bull Racing'),
(5, 2024, 'Red Bull Racing'),
(6, 2008, 'McLaren'),
(6, 2014, 'Mercedes'),
(6, 2015, 'Mercedes'),
(6, 2017, 'Mercedes'),
(6, 2018, 'Mercedes'),
(6, 2019, 'Mercedes'),
(6, 2020, 'Mercedes');