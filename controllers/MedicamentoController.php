<?php

require_once "models/Medicamento.php";

class MedicamentoController {

    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new Medicamento($conexion);
    }

    public function index() {
        $medicamentos = $this->modelo->obtenerMedicamentos();
        require_once "views/medicamentos/index.php";
    }

    public function crear() {
        $categorias = $this->modelo->obtenerCategorias();
        $proveedores = $this->modelo->obtenerProveedores();

        require_once "views/medicamentos/crear.php";
    }

    public function guardar() {
        $tipo = $_POST['tipo_medicamento'];
        $nombre = $_POST['nombre_medicamento'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $stock = $_POST['stock'];
        $fecha = $_POST['fecha_vencimiento'];
        $id_categoria = $_POST['id_categoria'];
        $id_proveedor = $_POST['id_proveedor'];

        $this->modelo->insertarMedicamento(
            $tipo,
            $nombre,
            $descripcion,
            $precio,
            $stock,
            $fecha,
            $id_categoria,
            $id_proveedor
        );

        header("Location: index.php?controller=medicamento&action=index");
    }

    public function editar() {
        $id = $_GET['id'];

        $medicamento = $this->modelo->obtenerMedicamentoPorId($id);
        $categorias = $this->modelo->obtenerCategorias();
        $proveedores = $this->modelo->obtenerProveedores();

        require_once "views/medicamentos/editar.php";
    }

    public function actualizar() {
        $id = $_POST['id_medicamento'];
        $tipo = $_POST['tipo_medicamento'];
        $nombre = $_POST['nombre_medicamento'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $stock = $_POST['stock'];
        $fecha = $_POST['fecha_vencimiento'];
        $id_categoria = $_POST['id_categoria'];
        $id_proveedor = $_POST['id_proveedor'];

        $this->modelo->editarMedicamento(
            $id,
            $tipo,
            $nombre,
            $descripcion,
            $precio,
            $stock,
            $fecha,
            $id_categoria,
            $id_proveedor
        );

        header("Location: index.php?controller=medicamento&action=index");
    }

    public function eliminar() {
        $id = $_GET['id'];

        $this->modelo->eliminarMedicamento($id);

        header("Location: index.php?controller=medicamento&action=index");
    }
}