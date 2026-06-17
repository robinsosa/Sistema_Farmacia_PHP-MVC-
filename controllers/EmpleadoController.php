<?php

require_once "models/Empleado.php";

class EmpleadoController {

    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new Empleado($conexion);
    }

    public function index() {
        $empleados = $this->modelo->obtenerEmpleados();
        require_once "views/empleados/index.php";
    }

    public function crear() {
        require_once "views/empleados/crear.php";
    }

    public function guardar() {

        $this->modelo->insertarEmpleado(
            $_POST['nombre_emp'],
            $_POST['apellido_emp'],
            $_POST['cargo'],
            $_POST['telefono'],
            $_POST['correo_emp']
        );

        header("Location: index.php?controller=empleado&action=index");
    }

    public function editar() {

        $empleado = $this->modelo->obtenerEmpleadoPorId($_GET['id']);

        require_once "views/empleados/editar.php";
    }

    public function actualizar() {

        $this->modelo->editarEmpleado(
            $_POST['id_empleados'],
            $_POST['nombre_emp'],
            $_POST['apellido_emp'],
            $_POST['cargo'],
            $_POST['telefono'],
            $_POST['correo_emp']
        );

        header("Location: index.php?controller=empleado&action=index");
    }

    public function eliminar() {

        $this->modelo->eliminarEmpleado($_GET['id']);

        header("Location: index.php?controller=empleado&action=index");
    }
}