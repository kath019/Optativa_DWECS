<?php

// Incluimos el archivo que contiene las funciones
require_once "modelo.php";



// Obtenemos todos los cursos
$cursos = obtenerCursos();

// Comprobamos si se ha seleccionado algún curso
$id_curso = $_GET["id_curso"] ?? "";

// Si se ha seleccionado un curso, filtramos los alumnos
if ($id_curso != "") {

    $alumnos = obtenerAlumnosPorCurso($id_curso);

} else {

    // Si no se ha seleccionado ningún curso, mostramos todos
    $alumnos = obtenerAlumnos();

}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Listado de Alumnos</title>
</head>

<body>
    <h1>Listado de Alumnos</h1> 
    <form method="GET" action="index.php">

        <label>Filtrar por curso:</label>

        <select name="id_curso"> <!--Crea el desplegable-->

            <option value="">Todos los cursos</option>

            <?php foreach ($cursos as $curso) { ?>
            
                <option value="<?php echo $curso['id_curso']; ?>"

                    <?php if ($id_curso == $curso['id_curso']) echo "selected"; ?>>

                    <?php echo $curso['nivel'] . " " . $curso['abreviatura']; ?>

                </option>

            <?php } ?>

        </select>

        <button type="submit">Refrescar</button>
    </form>

    <p>
        <a href="alumno.php">Añadir alumno</a> <!--enlace a otra página-->
    </p>



    <table border="1">

        <tr><!--crea la fila-->
            <th>Nombre</th><!--crea celda de encabezado-->
            <th>Email</th>
            <th>Mayor de edad</th>
            <th>Curso</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($alumnos as $alumno) { ?>

            <tr>

                <td><?php echo $alumno['nombre']; ?></td> <!--crea celda normal-->

                <td><?php echo $alumno['email']; ?></td>

                <td>
                    <?php
                    if ($alumno['isMayorEdad'] == 1) {
                        echo "Sí";
                    } else {
                        echo "No";
                    }
                    ?>
                </td>

                <td>
                    <?php echo $alumno['nivel'] . " " . $alumno['nombre_curso']; ?>
                </td>

                <td>
                    <a href="alumno.php?id_alumno=<?php echo $alumno['id_alumno']; ?>">
                        Editar
                    </a>
                </td>

            </tr>

        <?php } ?>

    </table>

</body>

</html>