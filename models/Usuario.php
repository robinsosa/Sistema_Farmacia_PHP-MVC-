<?php

class Usuario {

    private $con;

    public function __construct($conexion) {
        $this->con = $conexion;
    }

    public function registrarUsuario($nombre, $correo, $password) {

        $passwordSeguro = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios(nombre, correo, password, rol)
                VALUES (?, ?, ?, 'admin')";

        $stmt = $this->con->prepare($sql);

        return $stmt->execute([
            $nombre,
            $correo,
            $passwordSeguro
        ]);
    }

    public function buscarPorCorreo($correo) {

        $sql = "SELECT * FROM usuarios WHERE correo = ?";

        $stmt = $this->con->prepare($sql);
        $stmt->execute([$correo]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}