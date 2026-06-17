<?php

require_once "models/Proveedor.php";

class ProveedorController {
    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new Proveedor($conexion);
    }

    public function index() {
        $proveedores = $this->modelo->obtenerProveedores();
        require_once "views/proveedores/index.php";
    }

    public function crear() {
        require_once "views/proveedores/crear.php";
    }

    public function guardar() {
        $nombre = $_POST['nombre_empr'];
        $telefono = $_POST['telefono_prove'];
        $direccion = $_POST['direccion'];

        $this->modelo->insertarProveedor($nombre, $telefono, $direccion);

        header("Location: index.php?controller=proveedor&action=index");
    }

    public function editar() {
        $id = $_GET['id'];
        $proveedor = $this->modelo->obtenerProveedorPorId($id);
        require_once "views/proveedores/editar.php";
    }

    public function actualizar() {
        $id = $_POST['id_proveedor'];
        $nombre = $_POST['nombre_empr'];
        $telefono = $_POST['telefono_prove'];
        $direccion = $_POST['direccion'];

        $this->modelo->editarProveedor($id, $nombre, $telefono, $direccion);

        header("Location: index.php?controller=proveedor&action=index");
    }

    public function eliminar() {
        $id = $_GET['id'];
        $this->modelo->eliminarProveedor($id);

        header("Location: index.php?controller=proveedor&action=index");
    }
}