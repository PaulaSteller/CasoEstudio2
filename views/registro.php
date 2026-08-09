<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>

    <div class="container contenedor-form">

        <div class="card shadow-sm p-4">

            <h1 class="h3 mb-3 text-center">Registro</h1>

            <?php
            if (isset($_SESSION["mensaje"])) {
                echo '<div class="alert alert-info mensaje-alerta">' . $_SESSION["mensaje"] . '</div>';
                unset($_SESSION["mensaje"]);
            }
            ?>

            <form action="../controllers/AuthController.php?accion=registrar" method="POST">

                <div class="mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="nombre"
                        placeholder="Nombre completo"
                        required>
                </div>

                <div class="mb-3">
                    <input
                        type="email"
                        class="form-control"
                        name="correo"
                        placeholder="Correo electrónico"
                        required>
                </div>

                <div class="mb-3">
                    <input
                        type="password"
                        class="form-control"
                        name="password"
                        placeholder="Contraseña"
                        required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Registrarse
                </button>

            </form>

            <p class="text-center mt-3 mb-0">
                ¿Ya tienes una cuenta?
                <a href="login.php">Iniciar sesión</a>
            </p>

        </div>

    </div>

</body>

</html>