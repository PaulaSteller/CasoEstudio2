<?php

session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../models/Taller.php';

class TallerController
{
    private $taller;

    public function __construct()
    {
        $this->taller = new Taller();
    }

    private function responder($success, $message, $extra = [])
    {
        echo json_encode(array_merge(['success' => $success, 'message' => $message], $extra));
        exit;
    }

    private function requiereSesion()
    {
        if (!isset($_SESSION['usuario_id'])) {
            $this->responder(false, 'Debe iniciar sesión.');
        }
    }

    public function listar()
    {
        $this->requiereSesion();

        if (($_SESSION['rol'] ?? '') !== 'usuario') {
            $this->responder(false, 'No autorizado.');
        }

        $talleres = $this->taller->listarDisponibles();

        $this->responder(true, '', ['data' => $talleres]);
    }
}

$controller = new TallerController();

$accion = $_GET['accion'] ?? '';

switch ($accion) {
    case 'listar':
        $controller->listar();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida.']);
}
