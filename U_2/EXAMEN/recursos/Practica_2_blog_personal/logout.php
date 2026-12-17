<?php
session_start();      // hay que abrir la sesión para poder cerrarla
session_unset();      // vacía las variables (nombre, hobby)
session_destroy();    // destruye la sesión
header("Location: login.php");
exit;