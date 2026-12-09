<?php

// Datos necesarios para conectarnos a MySQL
$servidor = "localhost";
$usuario = "root";
$password = "";
$base_datos = "centro_educativo";

// Creamos la conexión con MySQL
$conexion = new mysqli($servidor, $usuario, $password, $base_datos);

// Comprobamos si ha ocurrido algún error
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Indicamos que la conexión se ha realizado correctamente
echo "Conexión realizada correctamente"; //comprobar entrando a http://localhost/Examen_PHP/conexion.php

?>