<?php

session_start();

header("Content-Type: application/json; charset=utf-8");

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

    private function responder($ok, $mensaje, $data = null)
    {
        $respuesta = [
            "ok" => $ok,
            "mensaje" => $mensaje
        ];

        if ($data !== null) {
            $respuesta["data"] = $data;
        }

        echo json_encode($respuesta);
        exit;
    }

    private function verificarAdmin()
    {
        if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] != "administrador") {
            $this->responder(false, "No autorizado.");
        }
    }

    private function leerEntrada()
    {
        $input = json_decode(file_get_contents("php://input"), true);

        if (!is_array($input)) {
            $input = $_POST;
        }

        return $input;
    }

    public function listarPendientes()
    {
        $this->verificarAdmin();

        $pendientes = $this->solicitud->listarPendientes();

        $this->responder(true, "Solicitudes pendientes.", $pendientes);
    }

    public function aprobar()
    {
        $this->verificarAdmin();

        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            $this->responder(false, "Método no permitido.");
        }

        $input = $this->leerEntrada();
        $solicitudId = isset($input["solicitud_id"]) ? intval($input["solicitud_id"]) : 0;

        if ($solicitudId <= 0) {
            $this->responder(false, "Solicitud inválida.");
        }

        $solicitud = $this->solicitud->buscarPorId($solicitudId);

        if (!$solicitud) {
            $this->responder(false, "La solicitud no existe.");
        }

        if ($solicitud["estado"] != "pendiente") {
            $this->responder(false, "La solicitud ya fue procesada.");
        }

        if (!$this->taller->tieneCupo($solicitud["taller_id"])) {
            $this->responder(false, "No hay cupos disponibles para este taller.");
        }

        if (!$this->taller->descontarCupo($solicitud["taller_id"])) {
            $this->responder(false, "No hay cupos disponibles para este taller.");
        }

        if ($this->solicitud->actualizarEstado($solicitudId, "aprobada")) {
            $this->responder(true, "Solicitud aprobada correctamente.");
        }

        $this->responder(false, "No se pudo aprobar la solicitud.");
    }

    public function rechazar()
    {
        $this->verificarAdmin();

        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            $this->responder(false, "Método no permitido.");
        }

        $input = $this->leerEntrada();
        $solicitudId = isset($input["solicitud_id"]) ? intval($input["solicitud_id"]) : 0;

        if ($solicitudId <= 0) {
            $this->responder(false, "Solicitud inválida.");
        }

        $solicitud = $this->solicitud->buscarPorId($solicitudId);

        if (!$solicitud) {
            $this->responder(false, "La solicitud no existe.");
        }

        if ($solicitud["estado"] != "pendiente") {
            $this->responder(false, "La solicitud ya fue procesada.");
        }

        if ($this->solicitud->actualizarEstado($solicitudId, "rechazada")) {
            $this->responder(true, "Solicitud rechazada correctamente.");
        }

        $this->responder(false, "No se pudo rechazar la solicitud.");
    }
}

$controller = new SolicitudController();

if (isset($_GET["accion"])) {

    if ($_GET["accion"] == "listarPendientes") {
        $controller->listarPendientes();
    }

    if ($_GET["accion"] == "aprobar") {
        $controller->aprobar();
    }

    if ($_GET["accion"] == "rechazar") {
        $controller->rechazar();
    }
}

$controller->responder(false, "Acción no válida.");
