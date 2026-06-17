<?php

class Medicamento {

    private $con;

    public function __construct($conexion) {
        $this->con = $conexion;
    }

    public function obtenerMedicamentos() {
        $sql = "SELECT 
                    m.*,
                    c.nombre_categoria,
                    p.nombre_empr
                FROM medicamento m
                INNER JOIN categoria c ON m.id_categoria = c.id_categoria
                INNER JOIN proveedor p ON m.id_proveedor = p.id_proveedor
                WHERE m.estado = 1";

        $stmt = $this->con->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerMedicamentoPorId($id) {
        $sql = "SELECT * FROM medicamento WHERE id_medicamento = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerCategorias() {
        $sql = "SELECT * FROM categoria";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerProveedores() {
        $sql = "SELECT * FROM proveedor";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertarMedicamento($tipo, $nombre, $descripcion, $precio, $stock, $fecha, $id_categoria, $id_proveedor) {
        $sql = "INSERT INTO medicamento(
                    tipo_medicamento,
                    nombre_medicamento,
                    descripcion,
                    precio,
                    stock,
                    fecha_vencimiento,
                    id_categoria,
                    id_proveedor
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->con->prepare($sql);

        return $stmt->execute([
            $tipo,
            $nombre,
            $descripcion,
            $precio,
            $stock,
            $fecha,
            $id_categoria,
            $id_proveedor
        ]);
    }

    public function editarMedicamento($id, $tipo, $nombre, $descripcion, $precio, $stock, $fecha, $id_categoria, $id_proveedor) {
        $sql = "UPDATE medicamento SET
                    tipo_medicamento = ?,
                    nombre_medicamento = ?,
                    descripcion = ?,
                    precio = ?,
                    stock = ?,
                    fecha_vencimiento = ?,
                    id_categoria = ?,
                    id_proveedor = ?
                WHERE id_medicamento = ?";

        $stmt = $this->con->prepare($sql);

        return $stmt->execute([
            $tipo,
            $nombre,
            $descripcion,
            $precio,
            $stock,
            $fecha,
            $id_categoria,
            $id_proveedor,
            $id
        ]);
    }

    public function eliminarMedicamento($id) {
        $sql = "UPDATE medicamento SET estado = 0 WHERE id_medicamento = ?";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$id]);
    }
}