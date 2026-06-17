<?php

class DetalleVenta {

    private $con;

    public function __construct($conexion) {
        $this->con = $conexion;
    }

    public function obtenerDetalles() {
        $sql = "SELECT 
                    d.*,
                    m.nombre_medicamento,
                    v.fecha_ventas
                FROM detalle_venta d
                INNER JOIN medicamento m ON d.id_medicamento = m.id_medicamento
                INNER JOIN ventas v ON d.id_ventas = v.id_ventas";

        $stmt = $this->con->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerDetallePorId($id) {
        $sql = "SELECT * FROM detalle_venta WHERE id_detalle = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerVentas() {
        $sql = "SELECT * FROM ventas";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerMedicamentos() {
        $sql = "SELECT * FROM medicamento";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertarDetalle($id_ventas, $id_medicamento, $cantidad, $subtotal) {
        $sql = "INSERT INTO detalle_venta(
                    id_ventas,
                    id_medicamento,
                    cantidad,
                    subtotal
                ) VALUES (?, ?, ?, ?)";

        $stmt = $this->con->prepare($sql);

        return $stmt->execute([
            $id_ventas,
            $id_medicamento,
            $cantidad,
            $subtotal
        ]);
    }

    public function editarDetalle($id_detalle, $id_ventas, $id_medicamento, $cantidad, $subtotal) {
        $sql = "UPDATE detalle_venta SET
                    id_ventas = ?,
                    id_medicamento = ?,
                    cantidad = ?,
                    subtotal = ?
                WHERE id_detalle = ?";

        $stmt = $this->con->prepare($sql);

        return $stmt->execute([
            $id_ventas,
            $id_medicamento,
            $cantidad,
            $subtotal,
            $id_detalle
        ]);
    }

    public function eliminarDetalle($id) {
        $sql = "DELETE FROM detalle_venta WHERE id_detalle = ?";
        $stmt = $this->con->prepare($sql);

        return $stmt->execute([$id]);
    }
}