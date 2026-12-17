<?php
include "datos_equipos.php";
/** @var array $liga */

$orden = $_POST['orden'] ?? "nombre_asc";

if($orden == "nombre_asc") {
    ksort($liga); //ksort
} elseif ($orden =="nombre_desc" ) {
    krsort($liga); //krsort
} elseif($orden =="jug_desc"){
    uasort($liga, function($a, $b) {
        return count($b['jugadores']) <=> count($a['jugadores']);
    });
} elseif($orden == "jug_asc") {
    uasort($liga, function($a, $b) {
        return count($a['jugadores']) <=> count($b['jugadores']);
    });
} elseif($orden == "fund_asc") {
    uasort($liga, function($a, $b) {
        return $a['fundacion'] <=> $b['fundacion'];
    });
} elseif($orden == "fund_desc") {
    uasort($liga, function($a, $b) {
        return $b['fundacion'] <=> $a['fundacion'];
    });
}
 ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado Principal</title>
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

        h1 {
            color: #1a252f;
            margin-top: 0;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            font-size: 24px;
        }

        p.descripcion {
            color: #6c757d;
            margin-bottom: 20px;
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

        .tarjeta-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            margin-bottom: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background-color: #ffffff;
            transition: transform 0.1s ease, box-shadow 0.1s ease;
        }

        .tarjeta-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            border-color: #cbd5e1;
        }

        .item-imagen {
            width: 45px;
            height: 45px;
            object-fit: contain;
            border-radius: 6px;
            margin-right: 15px;
        }

        .item-form {
            flex-grow: 1;
        }

        .item-titulo-btn {
            background: none;
            border: none;
            color: #0f172a;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            padding: 0;
            text-align: left;
            width: 100%;
        }

        .item-titulo-btn:hover {
            color: #007bff;
            text-decoration: underline;
        }

        .item-subtitulo {
            font-size: 13px;
            color: #64748b;
            margin-top: 3px;
        }

        .item-contador {
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            background-color: #f1f5f9;
            padding: 5px 12px;
            border-radius: 20px;
            white-space: nowrap;
            border: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Listado de equipos</h1>
    <p class="descripcion">Equipos de la liga</p>

    <!-- Si tu ejercicio requiere un filtro en esta página, inclúyelo aquí dentro de <div class="caja-filtro"> -->
        <!--ORDENACIÓN BLOQUE HECHO-->
    <div >
        <form action= "equipos.php" method="POST" class="caja-filtro">
                        
            <label for="orden">Criterio de ordenación:</label>
            
            <select name="orden" id="orden" onchange="this.form.submit()">
               
                <option value="nombre_asc" <?php if($orden == "nombre_asc") {echo "selected";} ?> >Nombre (A-Z)</option>
                <option value="nombre_desc" <?php if($orden == "nombre_desc"){ echo "selected";} ?> >Nombre (Z-A)</option>
                <option value="jug_desc" <?php if($orden == "jug_desc") { echo "selected";} ?> >Mayor cantidad primero</option>
                <option value="jug_asc" <?php if($orden == "jug_asc"){ echo "selected";} ?> >Menor cantidad primero</option>
                <option value="fund_asc" <?php if($orden == "fund_asc"){ echo "selected";} ?> >Año fundación ASC</option>
                <option value="fund_desc" <?php if($orden == "fund_desc"){ echo "selected";} ?> >Año fundación DESC</option>

            </select>

            <button type="submit">Filtrar</button>

        </form>
    </div>


    <?php foreach ($liga as $nombre => $datos) { ?>
    <div class="tarjeta-item">
        <img src="<?php echo $datos['escudo']; ?>" alt="Imagen del equipo <?php echo $nombre; ?>" class="item-imagen">
        
        <form action="detalle.php" method="POST" class="item-form">
            
            <input type="hidden" name="seleccion" value="<?php echo $nombre; ?>"> <!--A detalle.php se manda $_POST['seleccion']-->
            <button type="submit" class="item-titulo-btn"> <?php echo $nombre; ?> </button>
            <div class="item-subtitulo"> Año de fundación: <?php echo $datos['fundacion']; ?> · Entrenador: <?php echo $datos['entrenador']; ?> </div>
        
        </form>
        
        <span class="item-contador"><?php echo count($datos['jugadores']); ?> Jugadores</span><!--Contar-->
    </div>
    <?php } ?>
   
</div>

</body>
</html>