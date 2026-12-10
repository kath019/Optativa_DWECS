<?php
require_once "modelo_bd.php";
require_once "controller.php";

$modelo = new obtenerCoches();

$criterioOrden = $_POST['orden'] ?? 'nombre_asc';

$controlador = new Controller($modelo);

if(isset($_POST['elemento'])) {
    $controlador->ejecutarDetalle($_POST['elemento']);
} else {
    $controlador->ejecutar($criterioOrden);
}


