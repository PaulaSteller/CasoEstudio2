<?php

require_once __DIR__ . '/../config/Conexion.php';

class Usuario
{
    private $conexion;

    public function __construct()
    {
        $db = new Conexion();
        $this->conexion = $db->conectar();
    }

    public function registrar($nombre, $correo, $password)
    {
        $sql = "INSERT INTO usuarios (nombre, correo, password, rol)
                VALUES (?, ?, ?, 'usuario')";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("sss", $nombre, $correo, $password);

        return $stmt->execute();
    }

    public function buscarPorCorreo($correo)
    {
        $sql = "SELECT * FROM usuarios WHERE correo = ?";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("s", $correo);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc();
    }
}