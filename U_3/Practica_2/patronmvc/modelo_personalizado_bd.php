<?php
// Modelo propio con base de datos: directores de cine y sus películas (bd_directores).
class ModelPersonalizadoBD {
    private PDO $pdo;

    public function __construct() {
        $host    = 'localhost';
        $bd      = 'bd_directores';
        $usuario = 'root';
        $clave   = '';

        try {
            $this->pdo = new PDO(
                "mysql:host=$host;dbname=$bd;charset=utf8mb4",
                $usuario,
                $clave,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            die("Error de conexión con la base de datos: " . $e->getMessage());
        }
    }

    public function obtenerConfiguracion(): array {
        return [
            "titulo_pagina" => "Directores de Cine",
            "subtitulo"     => "Listado de directores y número de películas destacadas:",
            "etiqueta_sing" => "película",
            "etiqueta_plur" => "películas"
        ];
    }

    public function obtenerDatos(): array {
        $datosNormalizados = [];

        $directores = $this->pdo->query("SELECT * FROM directores ORDER BY id")->fetchAll();

        $consultaPeliculas = $this->pdo->prepare(
            "SELECT titulo, genero, anio FROM peliculas WHERE director_id = :id ORDER BY anio"
        );

        foreach ($directores as $director) {
            $consultaPeliculas->execute([':id' => $director['id']]);
            $peliculas = $consultaPeliculas->fetchAll();

            $subelementos = [];
            foreach ($peliculas as $pelicula) {
                $subelementos[] = [
                    "nombre"    => $pelicula['titulo'],
                    "categoria" => $pelicula['genero'],
                    "detalle"   => "Estreno: " . $pelicula['anio']
                ];
            }

            $datosNormalizados[] = [
                "nombre"       => $director['nombre'],
                "imagen"       => $director['foto'],
                "detalle"      => "Nacimiento: " . $director['nacimiento'] . " · Nacionalidad: " . $director['nacionalidad'],
                "subelementos" => $subelementos
            ];
        }

        return $datosNormalizados;
    }
}
