<?php

class Cliente {
    private $con;

    public function __construct($conexion) {
        $this->con = $conexion;
    }

    public function obtenerClientes() {
        $sql = "SELECT * FROM cliente
        WHERE estado = 1";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerClientePorId($id) {
        $sql = "SELECT * FROM cliente WHERE id_cliente = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertarCliente($nombre, $apellido, $dni, $telefono, $correo) {
        $sql = "INSERT INTO cliente(nombre_cli, apellido_cli, dni, telefono_cli, correo_cli)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$nombre, $apellido, $dni, $telefono, $correo]);
    }

    public function editarCliente($id, $nombre, $apellido, $dni, $telefono, $correo) {
        $sql = "UPDATE cliente 
                SET nombre_cli = ?, apellido_cli = ?, dni = ?, telefono_cli = ?, correo_cli = ?
                WHERE id_cliente = ?";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$nombre, $apellido, $dni, $telefono, $correo, $id]);
    }

    public function eliminarCliente($id) {
        $sql = "UPDATE cliente SET estado = 0 WHERE id_cliente = ?";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$id]);
    }
}