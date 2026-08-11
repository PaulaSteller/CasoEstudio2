<?php
session_start();

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] != "usuario") {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Talleres disponibles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">Talleres académicos</span>
            <div class="d-flex align-items-center text-white">
                <span class="me-3"><?php echo htmlspecialchars($_SESSION["nombre"]); ?></span>
                <a href="../logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">

        <h1 class="h3 mb-3">Talleres disponibles</h1>

        <div id="mensaje" class="alert d-none mensaje-alerta"></div>

        <div id="lista-talleres" class="row g-3"></div>

    </div>

    <script src="../js/talleres.js"></script>

</body>

</html>
