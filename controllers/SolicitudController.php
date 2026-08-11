<?php

session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../models/Solicitud.php';
require_once __DIR__ . '/../models/Taller.php';

class SolicitudController
{
    private $solicitud;
    private $taller;

    public function __construct()
    {
        $this->solicitud = new Solicitud();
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

    private function requiereRol($rol)
    {
        if (($_SESSION['rol'] ?? '') !== $rol) {
            $this->responder(false, 'No autorizado.');
        }
    }

    public function crear()
    {
        $this->requiereSesion();
        $this->requiereRol('usuario');

        $tallerId = isset($_POST['taller_id']) ? (int) $_POST['taller_id'] : 0;

        if ($tallerId <= 0) {
            $this->responder(false, 'Taller no válido.');
        }

        $taller = $this->taller->buscarPorId($tallerId);

        if (!$taller) {
            $this->responder(false, 'El taller no existe.');
        }

        if (!$this->taller->tieneCupo($tallerId)) {
            $this->responder(false, 'Este taller ya no tiene cupos disponibles.');
        }

        if ($this->solicitud->existeSolicitudActiva($_SESSION['usuario_id'], $tallerId)) {
            $this->responder(false, 'Ya tienes una solicitud activa o aprobada para este taller.');
        }

        if ($this->solicitud->crear($_SESSION['usuario_id'], $tallerId)) {
            $this->responder(true, 'Solicitud enviada correctamente. Queda pendiente de aprobación.');
        }

        $this->responder(false, 'Ocurrió un error al crear la solicitud.');
    }

    public function listar()
    {
        $this->requiereSesion();
        $this->requiereRol('administrador');

        $pendientes = $this->solicitud->listarPendientes();

        $this->responder(true, '', ['data' => $pendientes]);
    }

    public function aprobar()
    {
        $this->requiereSesion();
        $this->requiereRol('administrador');

        $id = isset($_POST['solicitud_id']) ? (int) $_POST['solicitud_id'] : 0;

        $solicitud = $this->solicitud->buscarPorId($id);

        if (!$solicitud) {
            $this->responder(false, 'La solicitud no existe.');
        }

        if ($solicitud['estado'] !== 'pendiente') {
            $this->responder(false, 'Esta solicitud ya fue procesada.');
        }

        // Verificación de disponibilidad en tiempo real antes de descontar el cupo.
        if (!$this->taller->tieneCupo($solicitud['taller_id'])) {
            $this->responder(false, 'No hay cupos disponibles para este taller.');
        }

        // descontarCupo solo afecta filas con cupos > 0, evitando cupos negativos
        // en caso de solicitudes concurrentes.
        if (!$this->taller->descontarCupo($solicitud['taller_id'])) {
            $this->responder(false, 'No hay cupos disponibles para este taller.');
        }

        $this->solicitud->actualizarEstado($id, 'aprobada');

        $this->responder(true, 'Solicitud aprobada correctamente.');
    }

    public function rechazar()
    {
        $this->requiereSesion();
        $this->requiereRol('administrador');

        $id = isset($_POST['solicitud_id']) ? (int) $_POST['solicitud_id'] : 0;

        $solicitud = $this->solicitud->buscarPorId($id);

        if (!$solicitud) {
            $this->responder(false, 'La solicitud no existe.');
        }

        if ($solicitud['estado'] !== 'pendiente') {
            $this->responder(false, 'Esta solicitud ya fue procesada.');
        }

        $this->solicitud->actualizarEstado($id, 'rechazada');

        $this->responder(true, 'Solicitud rechazada.');
    }
}

$controller = new SolicitudController();

$accion = $_GET['accion'] ?? '';

switch ($accion) {
    case 'crear':
        $controller->crear();
        break;
    case 'listar':
        $controller->listar();
        break;
    case 'aprobar':
        $controller->aprobar();
        break;
    case 'rechazar':
        $controller->rechazar();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida.']);
}
