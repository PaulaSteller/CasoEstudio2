<?php
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'usuario') {
    header('Location: login.php');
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
            <span class="navbar-brand">Inscripción a Talleres</span>
            <div class="d-flex align-items-center">
                <span class="text-light me-3">Hola, <?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
                <a href="../logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">

        <h1 class="h3 mb-4">Talleres disponibles</h1>

        <div id="mensaje-container"></div>

        <div id="talleres-container" class="row">
            <p class="text-center text-muted">Cargando talleres...</p>
        </div>

    </div>

    <script src="../js/talleres.js"></script>

</body>

</html>
