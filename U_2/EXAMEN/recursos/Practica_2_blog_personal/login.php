<?php
session_start(); //IMPORTANTE BASE PARA SESIONES
include "datos_hobies.php";
/** @var array $hobbies */

//echo "<pre>"; print_r($_POST); echo "</pre>";   // PARA VER DATOS INTRODUCIDOS
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre   = trim($_POST['nombre'] ?? "");
    $password = trim($_POST['password'] ?? "");
    $hobby    = $_POST['eleccion'] ?? "";

    if ($nombre == "" || $password == "" || !array_key_exists($hobby, $hobbies)) {
        $error = "Rellena todos los campos y elige un hobby.";
    } else {
        $_SESSION['nombre'] = $nombre;
        $_SESSION['hobby']  = $hobby; //se usa tambien en hobies.php

        //echo "<pre>"; print_r($_SESSION); echo "</pre>";   // TEMPORAL
        header("Location: index.php");
        exit;
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="../../../../tailwind.js"></script>
</head>

<body class="bg-blue-100">

<main class="min-h-screen flex flex-col items-center justify-center p-8">

    <div class="bg-pink-100 rounded-lg shadow-lg p-6 w-full max-w-md border border-white">

        <h1 class="text-3xl font-bold text-center mb-4">Iniciar sesión</h1>

        <form action="login.php" method="POST">
            <?php if ($error != "") { ?>
            <p class="bg-red-200 text-red-800 p-2 rounded mb-4"><?php echo $error; ?></p>
            <?php } ?>

            <label class="font-semibold" for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="w-full p-2 mb-4 rounded border" required>

            <label class="font-semibold" for="password">Contraseña</label>
            <input type="password" name="password" id="password" class="w-full p-2 mb-4 rounded border" required>

            <p class="font-semibold mb-2">Elige tu hobby favorito:</p>

            <?php foreach ($hobbies as $nombreHobby => $datos) { ?>
                <label class="block mb-1">
                    <input type="radio" name="eleccion" value="<?php echo $nombreHobby; ?>" required> <!--IMPORTANTE EL REQUIRED-->
                    <?php echo $nombreHobby; ?>
                </label>
            <?php } ?>

            <button type="submit" class="bg-rose-400 text-white px-4 py-2 rounded-lg mt-4 w-full">
                Acceder
            </button>

        </form>

    </div>

</main>

</body>
</html>