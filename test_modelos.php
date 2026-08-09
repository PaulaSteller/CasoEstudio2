<?php
// Archivo temporal solo para probar que los modelos funcionan.
// Borrarlo antes de la entrega final.

require_once __DIR__ . '/models/Taller.php';
require_once __DIR__ . '/models/Solicitud.php';

echo "<h3>Talleres disponibles</h3>";
$taller = new Taller();
$disponibles = $taller->listarDisponibles();
echo "<pre>";
print_r($disponibles);
echo "</pre>";

echo "<h3>Prueba: tiene cupo el taller id 1?</h3>";
var_dump($taller->tieneCupo(1));

echo "<h3>Prueba: crear solicitud usuario 1, taller 1</h3>";
$solicitud = new Solicitud();

if ($solicitud->existeSolicitudActiva(1, 1)) {
    echo "Ya existe una solicitud activa para ese usuario y taller.";
} else {
    $creada = $solicitud->crear(1, 1);
    var_dump($creada);
}

echo "<h3>Solicitudes pendientes</h3>";
echo "<pre>";
print_r($solicitud->listarPendientes());
echo "</pre>";
