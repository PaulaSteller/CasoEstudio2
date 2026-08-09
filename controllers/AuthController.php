<?php

session_start();

require_once __DIR__ . '/../models/Usuario.php';

class AuthController
{
    private $usuario;

    public function __construct()
    {
        $this->usuario = new Usuario();
    }

    public function registrar()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $nombre = trim($_POST["nombre"]);
            $correo = trim($_POST["correo"]);
            $password = $_POST["password"];

            if ($nombre == "" || $correo == "" || $password == "") {
                $_SESSION["mensaje"] = "Todos los campos son obligatorios.";
                header("Location: ../views/registro.php");
                exit;
            }

            $usuarioExistente = $this->usuario->buscarPorCorreo($correo);

            if ($usuarioExistente) {
                $_SESSION["mensaje"] = "El correo ya está registrado.";
                header("Location: ../views/registro.php");
                exit;
            }

            $passwordCifrada = password_hash($password, PASSWORD_DEFAULT);

            if ($this->usuario->registrar($nombre, $correo, $passwordCifrada)) {

                $_SESSION["mensaje"] = "Usuario registrado correctamente.";

                header("Location: ../views/login.php");
                exit;
            }

            $_SESSION["mensaje"] = "Error al registrar el usuario.";

            header("Location: ../views/registro.php");
            exit;
        }
    }

    public function login()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $correo = trim($_POST["correo"]);
            $password = $_POST["password"];

            $usuario = $this->usuario->buscarPorCorreo($correo);

            if ($usuario && password_verify($password, $usuario["password"])) {

                $_SESSION["usuario_id"] = $usuario["id"];
                $_SESSION["nombre"] = $usuario["nombre"];
                $_SESSION["rol"] = $usuario["rol"];

                if ($usuario["rol"] == "administrador") {

                    header("Location: ../views/solicitudes.php");

                } else {

                    header("Location: ../views/talleres.php");
                }

                exit;
            }

            $_SESSION["mensaje"] = "Correo o contraseña incorrectos.";

            header("Location: ../views/login.php");
            exit;
        }
    }
}

$auth = new AuthController();

if (isset($_GET["accion"])) {

    if ($_GET["accion"] == "registrar") {
        $auth->registrar();
    }

    if ($_GET["accion"] == "login") {
        $auth->login();
    }
}