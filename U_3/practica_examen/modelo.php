<?php

// Incluimos el archivo que contiene la conexión con MySQL
require_once "conexion.php";


//funcion para obtener todos los alumnos
function obtenerAlumnos() {
    global $conexion; //global para variables declaradas fuera de una funcion

    //consulta sql para obtener los alumnos y sus cursos
    $sql = "SELECT alumno.nombre, alumno.email, alumno.isMayorEdad, curso.nivel, curso.nombre AS nombre_curso
    FROM alumno INNER JOIN curso ON alumno.id_curso = curso.id_curso";

    //ejecutar consulta
    $resultado = mysqli_query($conexion, $sql);

     // Creamos un array vacío para guardar los alumnos
    $alumnos = [];

    // Recorremos los resultados y guardamos cada alumno
    while ($fila = mysqli_fetch_assoc($resultado)) {//obtiene una fila de la consulta y la convierte en un array asociativo
        $alumnos[] = $fila;
    }

    // Devolvemos el array con todos los alumnos
    return $alumnos;
}

?>