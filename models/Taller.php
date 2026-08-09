<?php

require_once __DIR__ . '/../config/Conexion.php';

class Taller
{
    private $conexion;

    public function __construct()
    {
        $db = new Conexion();
        $this->conexion = $db->conectar();
    }

    // Solo se muestran los talleres que todavia tienen cupo, tal como pide el enunciado
    public function listarDisponibles()
    {
        $sql = "SELECT id, nombre, descripcion, cupos FROM talleres WHERE cupos > 0";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT id, nombre, descripcion, cupos FROM talleres WHERE id = ?";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc();
    }

    // Se valida cupos > 0 en el mismo UPDATE para que nunca quede en negativo
    // aunque lleguen dos aprobaciones casi al mismo tiempo
    public function descontarCupo($id)
    {
        $sql = "UPDATE talleres SET cupos = cupos - 1 WHERE id = ? AND cupos > 0";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->affected_rows > 0;
    }

    public function tieneCupo($id)
    {
        $taller = $this->buscarPorId($id);

        return $taller && $taller["cupos"] > 0;
    }
}
