<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>

    <div class="contenedor">

        <h1>Iniciar sesión</h1>

        <?php
        if (isset($_SESSION["mensaje"])) {
            echo "<p>" . $_SESSION["mensaje"] . "</p>";
            unset($_SESSION["mensaje"]);
        }
        ?>

        <form action="../controllers/AuthController.php?accion=login" method="POST">

            <input
                type="email"
                name="correo"
                placeholder="Correo electrónico"
                required>

            <input
                type="password"
                name="password"
                placeholder="Contraseña"
                required>

            <button type="submit">
                Ingresar
            </button>

        </form>

        <p>
            ¿No tienes cuenta?
            <a href="registro.php">Registrarse</a>
        </p>

    </div>

</body>

</html>