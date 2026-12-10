<?php

// Incluimos el archivo que contiene la conexión con MySQL
require_once "conexion.php";


//funcion para obtener todos los alumnos
function obtenerAlumnos() {
    global $conexion; //global para variables declaradas fuera de una funcion

    //consulta sql para obtener los alumnos y sus cursos
    $sql = "SELECT alumno.id_alumno, alumno.nombre, alumno.email, alumno.isMayorEdad, curso.nivel, curso.nombre AS nombre_curso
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


// Función para obtener todos los cursos
function obtenerCursos() {

    global $conexion;

    // Consulta para obtener los cursos
    $sql = "SELECT * FROM curso ORDER BY nivel, abreviatura";

    // Ejecutamos la consulta
    $resultado = mysqli_query($conexion, $sql);

    // Creamos un array vacío
    $cursos = [];

    // Guardamos cada curso en el array
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $cursos[] = $fila;
    }

    // Devolvemos los cursos
    return $cursos;
}



// Función para obtener alumnos de un curso específico
function obtenerAlumnosPorCurso($id_curso) {

    global $conexion;

    // Preparamos la consulta SQL
    $sql = "SELECT alumno.id_alumno, alumno.nombre, alumno.email, alumno.isMayorEdad,
                   curso.nivel, curso.nombre AS nombre_curso
            FROM alumno
            INNER JOIN curso ON alumno.id_curso = curso.id_curso
            WHERE alumno.id_curso = ?";

    // Preparamos la consulta
    $consulta = mysqli_prepare($conexion, $sql);

    // Indicamos que el parámetro es un número entero
    mysqli_stmt_bind_param($consulta, "i", $id_curso);

    // Ejecutamos la consulta
    mysqli_stmt_execute($consulta);

    // Obtenemos los resultados
    $resultado = mysqli_stmt_get_result($consulta);

    // Guardamos los alumnos
    $alumnos = [];

    while ($fila = mysqli_fetch_assoc($resultado)) {
        $alumnos[] = $fila;
    }

    // Cerramos la consulta
    mysqli_stmt_close($consulta);

    return $alumnos;
}



// Función para obtener un alumno por su ID
function obtenerAlumnoPorId($id_alumno) {

    global $conexion;

    // Consulta para buscar un alumno concreto
    $sql = "SELECT * FROM alumno WHERE id_alumno = ?";

    // Preparamos la consulta
    $consulta = mysqli_prepare($conexion, $sql);

    // Vinculamos el ID
    mysqli_stmt_bind_param($consulta, "i", $id_alumno);

    // Ejecutamos la consulta
    mysqli_stmt_execute($consulta);

    // Obtenemos el resultado
    $resultado = mysqli_stmt_get_result($consulta);

    // Recuperamos el alumno
    $alumno = mysqli_fetch_assoc($resultado);

    // Cerramos la consulta
    mysqli_stmt_close($consulta);

    return $alumno;
}


// Función para insertar un alumno nuevo
function insertarAlumno($nombre, $email, $mayorEdad, $id_curso) {

    global $conexion;

    // Consulta SQL para insertar un alumno
    $sql = "INSERT INTO alumno (nombre, email, isMayorEdad, id_curso)
            VALUES (?, ?, ?, ?)";

    // Preparamos la consulta
    $consulta = mysqli_prepare($conexion, $sql);

    // Vinculamos los valores
    mysqli_stmt_bind_param(
        $consulta,
        "ssii",
        $nombre,
        $email,
        $mayorEdad,
        $id_curso
    );

    // Ejecutamos la inserción
    mysqli_stmt_execute($consulta);

    // Cerramos la consulta
    mysqli_stmt_close($consulta);
}


// Función para actualizar un alumno
function actualizarAlumno($id_alumno, $nombre, $email, $mayorEdad, $id_curso) {

    global $conexion;

    // Consulta SQL para actualizar los datos
    $sql = "UPDATE alumno
            SET nombre = ?, email = ?, isMayorEdad = ?, id_curso = ?
            WHERE id_alumno = ?";

    // Preparamos la consulta
    $consulta = mysqli_prepare($conexion, $sql);

    // Vinculamos los valores
    mysqli_stmt_bind_param(
        $consulta,
        "ssiii",
        $nombre,
        $email,
        $mayorEdad,
        $id_curso,
        $id_alumno
    );

    // Ejecutamos la actualización
    mysqli_stmt_execute($consulta);

    // Cerramos la consulta
    mysqli_stmt_close($consulta);
}

?>