<?php
// Modelo que lee los datos de la base de datos bd_pilotos (MySQL).
class ModelPilotosBD {
    private PDO $pdo;

    public function __construct() {
        $host    = 'localhost';
        $bd      = 'bd_pilotos';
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
            "titulo_pagina" => "Parrilla de Pilotos F1",
            "subtitulo"     => "Listado de pilotos oficiales y títulos mundiales conseguidos:",
            "etiqueta_sing" => "título",
            "etiqueta_plur" => "títulos"
        ];
    }

    public function obtenerDatos(): array {
        $datosNormalizados = [];

        $pilotos = $this->pdo->query("SELECT * FROM pilotos ORDER BY id")->fetchAll();

        $consultaTitulos = $this->pdo->prepare(
            "SELECT anio, escuderia FROM titulos WHERE piloto_id = :id ORDER BY anio"
        );

        foreach ($pilotos as $piloto) {
            $consultaTitulos->execute([':id' => $piloto['id']]);
            $titulos = $consultaTitulos->fetchAll();

            $subelementos = [];
            foreach ($titulos as $titulo) {
                $subelementos[] = [
                    "nombre"    => "Campeonato " . $titulo['anio'],
                    "categoria" => $titulo['escuderia'],
                    "detalle"   => "Temporada " . $titulo['anio']
                ];
            }

            $datosNormalizados[] = [
                "nombre"       => $piloto['nombre'],
                "imagen"       => $piloto['foto'],
                "detalle"      => $piloto['escuderia'] . " · " . $piloto['edad'] . " años",
                "subelementos" => $subelementos
            ];
        }

        return $datosNormalizados;
    }
}
