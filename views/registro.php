<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>

    <div class="contenedor">

        <h1>Registro</h1>

        <?php
        if (isset($_SESSION["mensaje"])) {
            echo "<p>" . $_SESSION["mensaje"] . "</p>";
            unset($_SESSION["mensaje"]);
        }
        ?>

        <form action="../controllers/AuthController.php?accion=registrar" method="POST">

            <input
                type="text"
                name="nombre"
                placeholder="Nombre completo"
                required>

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
                Registrarse
            </button>

        </form>

        <p>
            ¿Ya tienes una cuenta?
            <a href="login.php">Iniciar sesión</a>
        </p>

    </div>

</body>

</html>