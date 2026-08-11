<?php

session_start();

header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . '/../models/Taller.php';
require_once __DIR__ . '/../models/Solicitud.php';

class TallerController
{
    private $taller;
    private $solicitud;

    public function __construct()
    {
        $this->taller = new Taller();
        $this->solicitud = new Solicitud();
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

    private function verificarUsuario()
    {
        if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] != "usuario") {
            $this->responder(false, "No autorizado.");
        }
    }

    public function listar()
    {
        $this->verificarUsuario();

        $talleres = $this->taller->listarDisponibles();

        $this->responder(true, "Talleres disponibles.", $talleres);
    }

    public function solicitar()
    {
        $this->verificarUsuario();

        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            $this->responder(false, "Método no permitido.");
        }

        $input = json_decode(file_get_contents("php://input"), true);

        if (!is_array($input)) {
            $input = $_POST;
        }

        $tallerId = isset($input["taller_id"]) ? intval($input["taller_id"]) : 0;
        $usuarioId = intval($_SESSION["usuario_id"]);

        if ($tallerId <= 0) {
            $this->responder(false, "Taller inválido.");
        }

        $taller = $this->taller->buscarPorId($tallerId);

        if (!$taller) {
            $this->responder(false, "El taller no existe.");
        }

        if (!$this->taller->tieneCupo($tallerId)) {
            $this->responder(false, "El taller no tiene cupos disponibles.");
        }

        if ($this->solicitud->existeSolicitudActiva($usuarioId, $tallerId)) {
            $this->responder(false, "Ya tienes una solicitud activa o aprobada para este taller.");
        }

        if ($this->solicitud->crear($usuarioId, $tallerId)) {
            $this->responder(true, "Solicitud enviada correctamente.");
        }

        $this->responder(false, "No se pudo crear la solicitud.");
    }
}

$controller = new TallerController();

if (isset($_GET["accion"])) {

    if ($_GET["accion"] == "listar") {
        $controller->listar();
    }

    if ($_GET["accion"] == "solicitar") {
        $controller->solicitar();
    }
}

$controller->responder(false, "Acción no válida.");
