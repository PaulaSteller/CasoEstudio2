<?php
session_start();

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] != "administrador") {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitudes pendientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">Panel administrador</span>
            <div class="d-flex align-items-center text-white">
                <span class="me-3"><?php echo htmlspecialchars($_SESSION["nombre"]); ?></span>
                <a href="../logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">

        <h1 class="h3 mb-3">Solicitudes pendientes</h1>

        <div id="mensaje" class="alert d-none mensaje-alerta"></div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover bg-white">
                <thead class="table-light">
                    <tr>
                        <th>Usuario</th>
                        <th>Taller</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="lista-solicitudes"></tbody>
            </table>
        </div>

    </div>

    <script src="../js/solicitudes.js"></script>

</body>

</html>
