<?php
require_once "conexion.php";
    global $conexion;

//obtener todos los coches
class obtenerCoches {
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
            "titulo_pagina" => "Flota de alquiler de vehículos",
            "subtitulo" => "Listado de coches registrados:",
            "etiqueta_sing" => "coche",
            "etiqueta_plur" => "coches"
        ];
    }

    public function obtenerDatos(): array {
        $datosNormalizados = [];
        $coches = $this->pdo->query("SELECT imagen, matricula, modelo, anio, precio_dia, disponible FROM vehiculos ORDER BY id_vehiculo")->fetchAll();

        foreach($coches as $coche) {
            $detalle = $coche->fetchAll();

            $subelementos = [];
        }
        
        return $datosNormalizados;
    }
}
?>