<?php

$servidor = "localhost";
$usuario = "root";
$password = "";
$base_datos = "bd_coches";

$conexion = new mysqli($servidor, $usuario, $password, $base_datos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

echo "Conexión realizada correctamente";
?>