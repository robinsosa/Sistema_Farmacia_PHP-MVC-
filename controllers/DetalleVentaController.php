<?php

require_once "models/DetalleVenta.php";

class DetalleVentaController {

    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new DetalleVenta($conexion);
    }

    public function index() {
        $detalles = $this->modelo->obtenerDetalles();
        require_once "views/detalle_venta/index.php";
    }

    public function crear() {
        $ventas = $this->modelo->obtenerVentas();
        $medicamentos = $this->modelo->obtenerMedicamentos();

        require_once "views/detalle_venta/crear.php";
    }

    public function guardar() {
        $this->modelo->insertarDetalle(
            $_POST['id_ventas'],
            $_POST['id_medicamento'],
            $_POST['cantidad'],
            $_POST['subtotal']
        );

        header("Location: index.php?controller=detalle_venta&action=index");
    }

    public function editar() {
        $detalle = $this->modelo->obtenerDetallePorId($_GET['id']);
        $ventas = $this->modelo->obtenerVentas();
        $medicamentos = $this->modelo->obtenerMedicamentos();

        require_once "views/detalle_venta/editar.php";
    }

    public function actualizar() {
        $this->modelo->editarDetalle(
            $_POST['id_detalle'],
            $_POST['id_ventas'],
            $_POST['id_medicamento'],
            $_POST['cantidad'],
            $_POST['subtotal']
        );

        header("Location: index.php?controller=detalle_venta&action=index");
    }

    public function eliminar() {
        $this->modelo->eliminarDetalle($_GET['id']);

        header("Location: index.php?controller=detalle_venta&action=index");
    }
}