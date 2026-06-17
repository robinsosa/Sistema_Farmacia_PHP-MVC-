<?php

class Empleado {

    private $con;

    public function __construct($conexion) {
        $this->con = $conexion;
    }

    public function obtenerEmpleados() {
        $sql = "SELECT * FROM empleados
        WHERE estado = 1";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerEmpleadoPorId($id) {
        $sql = "SELECT * FROM empleados WHERE id_empleados = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertarEmpleado($nombre, $apellido, $cargo, $telefono, $correo) {
        $sql = "INSERT INTO empleados(
                    nombre_emp,
                    apellido_emp,
                    cargo,
                    telefono,
                    correo_emp
                ) VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->con->prepare($sql);

        return $stmt->execute([
            $nombre,
            $apellido,
            $cargo,
            $telefono,
            $correo
        ]);
    }

    public function editarEmpleado($id, $nombre, $apellido, $cargo, $telefono, $correo) {
        $sql = "UPDATE empleados SET
                    nombre_emp = ?,
                    apellido_emp = ?,
                    cargo = ?,
                    telefono = ?,
                    correo_emp = ?
                WHERE id_empleados = ?";

        $stmt = $this->con->prepare($sql);

        return $stmt->execute([
            $nombre,
            $apellido,
            $cargo,
            $telefono,
            $correo,
            $id
        ]);
    }

    public function eliminarEmpleado($id) {
        $sql = "UPDATE empleados SET estado = 0 WHERE id_empleados = ?";
        $stmt = $this->con->prepare($sql);

        return $stmt->execute([$id]);
    }
}