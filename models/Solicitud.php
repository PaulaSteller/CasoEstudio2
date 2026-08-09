<?php

require_once __DIR__ . '/../config/Conexion.php';

class Solicitud
{
    private $conexion;

    public function __construct()
    {
        $db = new Conexion();
        $this->conexion = $db->conectar();
    }

    // Revisa si el usuario ya tiene una solicitud pendiente o aprobada para ese taller,
    // asi se cumple la regla de no permitir doble inscripcion
    public function existeSolicitudActiva($usuarioId, $tallerId)
    {
        $sql = "SELECT id FROM solicitudes
                WHERE usuario_id = ? AND taller_id = ?
                AND estado IN ('pendiente', 'aprobada')";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("ii", $usuarioId, $tallerId);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->num_rows > 0;
    }

    public function crear($usuarioId, $tallerId)
    {
        $sql = "INSERT INTO solicitudes (usuario_id, taller_id, estado)
                VALUES (?, ?, 'pendiente')";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("ii", $usuarioId, $tallerId);

        return $stmt->execute();
    }

    // Trae las solicitudes pendientes con el nombre del usuario y del taller
    // para que el admin no tenga que andar buscando por id
    public function listarPendientes()
    {
        $sql = "SELECT s.id, s.estado, u.nombre AS usuario, t.id AS taller_id, t.nombre AS taller
                FROM solicitudes s
                INNER JOIN usuarios u ON u.id = s.usuario_id
                INNER JOIN talleres t ON t.id = s.taller_id
                WHERE s.estado = 'pendiente'";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM solicitudes WHERE id = ?";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc();
    }

    public function actualizarEstado($id, $estado)
    {
        $sql = "UPDATE solicitudes SET estado = ? WHERE id = ?";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("si", $estado, $id);

        return $stmt->execute();
    }
}
