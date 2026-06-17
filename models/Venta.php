<?php

class Venta {

    private $con;

    public function __construct($conexion) {
        $this->con = $conexion;
    }

    public function obtenerVentas() {
        $sql = "SELECT 
                    v.*,
                    c.nombre_cli,
                    c.apellido_cli,
                    e.nombre_emp,
                    e.apellido_emp
                FROM ventas v
                INNER JOIN cliente c ON v.id_cliente = c.id_cliente
                INNER JOIN empleados e ON v.id_empleados = e.id_empleados
                WHERE v.estado = 'activa'";
                

        $stmt = $this->con->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerVentaPorId($id) {
        $sql = "SELECT * FROM ventas WHERE id_ventas = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerClientes() {
        $sql = "SELECT * FROM cliente";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerEmpleados() {
        $sql = "SELECT * FROM empleados";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertarVenta($fecha, $total, $id_cliente, $id_empleados, $comprobante, $pago) {
        $sql = "INSERT INTO ventas(
                    fecha_ventas,
                    total_ventas,
                    id_cliente,
                    id_empleados,
                    tipo_comprobante,
                    tipo_pago
                ) VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->con->prepare($sql);

        return $stmt->execute([
            $fecha,
            $total,
            $id_cliente,
            $id_empleados,
            $comprobante,
            $pago
        ]);
    }

    public function editarVenta($id, $fecha, $total, $id_cliente, $id_empleados, $comprobante, $pago) {
        $sql = "UPDATE ventas SET
                    fecha_ventas = ?,
                    total_ventas = ?,
                    id_cliente = ?,
                    id_empleados = ?,
                    tipo_comprobante = ?,
                    tipo_pago = ?
                WHERE id_ventas = ?";

        $stmt = $this->con->prepare($sql);

        return $stmt->execute([
            $fecha,
            $total,
            $id_cliente,
            $id_empleados,
            $comprobante,
            $pago,
            $id
        ]);
    }

    public function eliminarVenta($id) {
        $sql = "UPDATE ventas SET estado = 'anulada' WHERE id_ventas = ?";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$id]);
    }
}