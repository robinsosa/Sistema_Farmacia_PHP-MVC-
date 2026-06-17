<?php

class Proveedor {
    private $con;

    public function __construct($conexion) {
        $this->con = $conexion;
    }

    public function obtenerProveedores() {
        $sql = "SELECT * FROM proveedor
        WHERE estado = 1";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerProveedorPorId($id) {
        $sql = "SELECT * FROM proveedor WHERE id_proveedor = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertarProveedor($nombre, $telefono, $direccion) {
        $sql = "INSERT INTO proveedor(nombre_empr, telefono_prove, direccion)
                VALUES (?, ?, ?)";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$nombre, $telefono, $direccion]);
    }

    public function editarProveedor($id, $nombre, $telefono, $direccion) {
        $sql = "UPDATE proveedor 
                SET nombre_empr = ?, telefono_prove = ?, direccion = ?
                WHERE id_proveedor = ?";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$nombre, $telefono, $direccion, $id]);
    }

    public function eliminarProveedor($id) {
        $sql = "UPDATE proveedor SET estado = 0 WHERE id_proveedor = ?";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$id]);
    }
}