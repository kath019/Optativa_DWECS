CREATE DATABASE IF NOT EXISTS bd_directores CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bd_directores;

CREATE TABLE directores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    foto VARCHAR(255) NOT NULL,
    nacimiento INT NOT NULL,
    nacionalidad VARCHAR(100) NOT NULL
);

CREATE TABLE peliculas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    director_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    genero VARCHAR(50) NOT NULL,
    anio INT NOT NULL,
    FOREIGN KEY (director_id) REFERENCES directores(id) ON DELETE CASCADE
);

INSERT INTO directores (id, nombre, foto, nacimiento, nacionalidad) VALUES
(1, 'Christopher Nolan', 'directores/nolan.jpg', 1970, 'Reino Unido'),
(2, 'Quentin Tarantino', 'directores/tarantino.jpg', 1963, 'Estados Unidos'),
(3, 'Pedro Almodóvar', 'directores/almodovar.jpg', 1949, 'España');

INSERT INTO peliculas (director_id, titulo, genero, anio) VALUES
(1, 'Memento', 'Thriller', 2000),
(1, 'El truco final', 'Thriller', 2006),
(1, 'El caballero oscuro', 'Acción', 2008),
(1, 'Origen', 'Ciencia ficción', 2010),
(1, 'Interstellar', 'Ciencia ficción', 2014),
(1, 'Oppenheimer', 'Drama', 2023),
(2, 'Reservoir Dogs', 'Crimen', 1992),
(2, 'Pulp Fiction', 'Crimen', 1994),
(2, 'Kill Bill: Vol. 1', 'Acción', 2003),
(2, 'Django desencadenado', 'Western', 2012),
(3, 'Mujeres al borde de un ataque de nervios', 'Comedia', 1988),
(3, 'Todo sobre mi madre', 'Drama', 1999),
(3, 'Hable con ella', 'Drama', 2002),
(3, 'Volver', 'Drama', 2006),
(3, 'Dolor y gloria', 'Drama', 2019);
