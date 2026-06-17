<?php

require_once "models/Usuario.php";

class AuthController {

    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new Usuario($conexion);
    }

    public function login() {
        require_once "views/auth/login.php";
    }

    public function registro() {
        require_once "views/auth/registro.php";
    }

    public function guardarRegistro() {

            $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];
            $password = $_POST['password'];

            $usuarioExistente = $this->modelo->buscarPorCorreo($correo);
        

            if ($usuarioExistente){
                header("Location: index.php?controller=auth&action=registro&error=correo");
                exit();
            }

            $this->modelo->registrarUsuario(
                $nombre,
                $correo,
                $password
            );
            header("Locatio: index.php?controller=auth&action=login&registro=ok");
            exit();

        header("Location: index.php?controller=auth&action=login");
    }

    public function validarLogin() {

        $correo = $_POST['correo'];
        $password = $_POST['password'];

        $usuario = $this->modelo->buscarPorCorreo($correo);

        if ($usuario && password_verify($password, $usuario['password'])) {

            $_SESSION['usuario'] = $usuario['nombre'];
            $_SESSION['correo'] = $usuario['correo'];
            $_SESSION['rol'] = $usuario['rol'];

            header("Location: index.php");

        } else {
            header("Location: index.php?controller=auth&action=login&error=1");
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?controller=auth&action=login");
    }
}