<?php
include "datos_equipos.php";
/** @var array $liga */

// PARA VER DE QUÉ ELEMENTO DEL ARRAY VIENEN LOS DATOS
//< ? php echo "<pre>"; print_r($_POST); echo "</pre>"; ? >

// 1. ¿Ha llegado algo y es un equipo que existe?
if (!isset($_POST['seleccion']) || !array_key_exists($_POST['seleccion'], $liga)) {
    header("Location: equipos.php"); //header redirige a...
    exit;
}

//2. guardo el nombre y busco los datos de ESE equipo
$nombre = $_POST['seleccion'];
$equipo = $liga[$nombre];
$posiciones = array_unique(array_column($equipo['jugadores'], 'posicion'));
?>
<!-- Variable posiciones para el filtrado por categoria/posicion-->
<!-- para ver en pantalla las opciones de filtrado< ?php print_r($posiciones); ?>-->

<?php 
$filtro = $_POST['posicion'] ?? "Todas";

?>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Elemento</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .cabecera-detalle {
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .cabecera-imagen {
            width: 60px;
            height: 60px;
            object-fit: contain;
            border-radius: 8px;
        }

        .cabecera-detalle h1 {
            margin: 0;
            font-size: 24px;
            color: #1a252f;
        }

        .panel-info {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: flex;
            gap: 25px;
            font-size: 14px;
            color: #334155;
        }

        /* Estilo preparado para el contenedor del formulario de filtrado */
        .caja-filtro {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .caja-filtro label {
            font-weight: 600;
            color: #334155;
            font-size: 14px;
        }

        .caja-filtro select {
            padding: 8px 12px;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            outline: none;
            background-color: #ffffff;
            cursor: pointer;
        }

        .caja-filtro select:focus {
            border-color: #007bff;
        }

        h2.subtitulo-seccion {
            font-size: 18px;
            color: #1a252f;
            margin-bottom: 12px;
        }

        /* Estilos para presentación en tabla */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background-color: #f1f5f9;
            color: #475569;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background-color: #f8fafc;
        }

        /* Estilos para presentación en lista */
        .lista-detalle {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .lista-detalle li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid #e2e8f0;
            background-color: #ffffff;
        }

        .lista-detalle li:hover {
            background-color: #f8fafc;
        }

        .etiqueta-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            background-color: #e0f2fe;
            color: #0369a1;
        }

        .mensaje-vacio {
            padding: 15px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            color: #64748b;
            font-size: 14px;
            text-align: center;
        }

        .btn-volver {
            display: inline-block;
            margin-top: 25px;
            color: #007bff;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-volver:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- CABECERA DEL ELEMENTO SELECCIONADO -->
    <div class="cabecera-detalle">
        <img src="<?php echo $equipo['escudo']; ?>" alt="Imagen" class="cabecera-imagen">
        <h1><?php echo $nombre; ?></h1>
    </div>

    <!-- PANEL DE METADATOS -->
    <div class="panel-info">
        <div><strong>Año fundación: </strong><?php echo $equipo['fundacion']; ?></div>
        <div><strong>Entrenador:</strong> <?php echo $equipo['entrenador']; ?></div>
    </div>

    <!--FILTRADO BLOQUE HECHO-->
    <div >
        <form action= "detalle.php" method="POST" class="caja-filtro">
            
            <input type="hidden" name="seleccion" value="<?php echo $nombre; ?>">
            
            <label for="posicion">Posición:</label>
            
            <select name="posicion" id="posicion">
               
                <option value="Todas">Todas</option>

                <?php foreach ($posiciones as $pos) { ?> <!-- $filtro esta declarado arriba, despues de esta parte, ve a la tabla-->
                    <option value="<?php echo $pos; ?>" <?php if($filtro == $pos) {echo "selected"; } ?>><?php echo $pos; ?></option>
                <?php } ?>
                
            </select>

            <button type="submit">Filtrar</button>

        </form>
    </div>

    <h2 class="subtitulo-seccion">Jugadores</h2>


    <!-- OPCIÓN A DE PRESENTACIÓN: TABLA -->
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Posición</th>
                <th>Dorsal</th>
            </tr>
        </thead>
        <tbody>                
            <?php 
            $hayJugadores = false;
            foreach($equipo['jugadores'] as $jugador => $datosJugador ) { 
                    if ($filtro == "Todas" || $filtro == $datosJugador['posicion']) {
                        $hayJugadores = true;
                    ?>
            <tr>
                <td><?php echo $jugador; ?></td>
                <td><span class="etiqueta-badge"><?php echo $datosJugador['posicion']; ?></span></td>
                <td><?php echo $datosJugador['dorsal']; ?></td>
            </tr>                
            <?php }} ?>
        </tbody>
    </table>
    <?php if (!$hayJugadores) { ?>
        <p class="mensaje-vacio">No hay jugadores en esa posición.</p>
    <?php } ?>
    <!-- OPCIÓN B DE PRESENTACIÓN: LISTA
    <ul class="lista-detalle">
        <li>
            <span>Elemento de la lista <strong>Detalle</strong></span>
            <span class="etiqueta-badge">Etiqueta</span>
        </li>
    </ul>
    -->

    <a class="btn-volver" href="equipos.php">← Volver al listado</a>
</div>

</body>
</html>
<!--para que filtre sin pulsar el botón, se añade onchange="this.form.submit()" al <select> -->