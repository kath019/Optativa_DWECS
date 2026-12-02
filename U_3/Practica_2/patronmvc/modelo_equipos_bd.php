<?php
// Modelo que lee los datos de la base de datos bd_equipos (MySQL).
// Respeta el mismo contrato que los modelos con arrays:
// obtenerConfiguracion() y obtenerDatos()
class ModelEquiposBD {
    private PDO $pdo;

    public function __construct() {
        $host    = 'localhost';
        $bd      = 'bd_equipos';
        $usuario = 'root';   // usuario por defecto de XAMPP
        $clave   = '';       // sin contraseña por defecto en XAMPP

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

    // Metadatos generales de la sección
    public function obtenerConfiguracion(): array {
        return [
            "titulo_pagina" => "Equipos de la Liga",
            "subtitulo"     => "Listado de clubes de fútbol y tamaño de su plantilla:",
            "etiqueta_sing" => "jugador",
            "etiqueta_plur" => "jugadores"
        ];
    }

    // Devuelve los datos normalizados (lo que espera el Controlador)
    public function obtenerDatos(): array {
        $datosNormalizados = [];

        // 1) Todos los equipos
        $equipos = $this->pdo->query("SELECT * FROM equipos ORDER BY id")->fetchAll();

        // 2) Consulta preparada para los jugadores de cada equipo
        $consultaJugadores = $this->pdo->prepare(
            "SELECT nombre, posicion, dorsal FROM jugadores WHERE equipo_id = :id ORDER BY id"
        );

        foreach ($equipos as $equipo) {
            $consultaJugadores->execute([':id' => $equipo['id']]);
            $jugadores = $consultaJugadores->fetchAll();

            $subelementos = [];
            foreach ($jugadores as $jugador) {
                $subelementos[] = [
                    "nombre"    => $jugador['nombre'],
                    "categoria" => $jugador['posicion'],
                    "detalle"   => "Dorsal " . $jugador['dorsal']
                ];
            }

            $datosNormalizados[] = [
                "nombre"       => $equipo['nombre'],
                "imagen"       => $equipo['escudo'],
                "detalle"      => "Fundación: " . $equipo['fundacion'] . " · Entrenador: " . $equipo['entrenador'],
                "subelementos" => $subelementos
            ];
        }

        return $datosNormalizados;
    }
}
