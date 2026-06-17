<?php

require_once "models/Venta.php";

class VentaController {

    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new Venta($conexion);
    }

    public function index() {
        $ventas = $this->modelo->obtenerVentas();
        require_once "views/ventas/index.php";
    }

    public function crear() {
        $clientes = $this->modelo->obtenerClientes();
        $empleados = $this->modelo->obtenerEmpleados();

        require_once "views/ventas/crear.php";
    }

    public function guardar() {
        $this->modelo->insertarVenta(
            $_POST['fecha_ventas'],
            $_POST['total_ventas'],
            $_POST['id_cliente'],
            $_POST['id_empleados'],
            $_POST['tipo_comprobante'],
            $_POST['tipo_pago']
        );

        header("Location: index.php?controller=venta&action=index");
    }

    public function editar() {
        $venta = $this->modelo->obtenerVentaPorId($_GET['id']);
        $clientes = $this->modelo->obtenerClientes();
        $empleados = $this->modelo->obtenerEmpleados();

        require_once "views/ventas/editar.php";
    }

    public function actualizar() {
        $this->modelo->editarVenta(
            $_POST['id_ventas'],
            $_POST['fecha_ventas'],
            $_POST['total_ventas'],
            $_POST['id_cliente'],
            $_POST['id_empleados'],
            $_POST['tipo_comprobante'],
            $_POST['tipo_pago']
        );

        header("Location: index.php?controller=venta&action=index");
    }

    public function eliminar() {
        $this->modelo->eliminarVenta($_GET['id']);

        header("Location: index.php?controller=venta&action=index");
    }
}