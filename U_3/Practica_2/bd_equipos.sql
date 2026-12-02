CREATE DATABASE IF NOT EXISTS bd_equipos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bd_equipos;

CREATE TABLE equipos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    escudo VARCHAR(255) NOT NULL,
    fundacion INT NOT NULL,
    entrenador VARCHAR(100) NOT NULL
);

CREATE TABLE jugadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    equipo_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    posicion VARCHAR(50) NOT NULL,
    dorsal INT NOT NULL,
    FOREIGN KEY (equipo_id) REFERENCES equipos(id) ON DELETE CASCADE
);

INSERT INTO equipos (id, nombre, escudo, fundacion, entrenador) VALUES
(1, 'Real Betis', 'escudos/betis.png', 1907, 'Manuel Pellegrini'),
(2, 'Sevilla FC', 'escudos/sevilla.png', 1890, 'Matías Almeyda'),
(3, 'Villarreal CF', 'escudos/villarreal.png', 1923, 'Marcelino García Toral');

INSERT INTO jugadores (equipo_id, nombre, posicion, dorsal) VALUES
(1, 'Isco Alarcón', 'Centrocampista', 22),
(1, 'Ayoze Pérez', 'Delantero', 10),
(1, 'Marc Bartra', 'Defensa', 15),
(1, 'Rui Silva', 'Portero', 13),
(2, 'Youssef En-Nesyri', 'Delantero', 15),
(2, 'Jesús Navas', 'Defensa', 16),
(2, 'Örjan Nyland', 'Portero', 13),
(3, 'Gerard Moreno', 'Delantero', 7),
(3, 'Dani Parejo', 'Centrocampista', 10),
(3, 'Raúl Albiol', 'Defensa', 3),
(3, 'Alex Baena', 'Centrocampista', 16),
(3, 'Yeremy Pino', 'Delantero', 21);