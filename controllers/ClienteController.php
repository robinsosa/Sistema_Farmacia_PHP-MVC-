<?php

require_once "models/Cliente.php";

class ClienteController {
    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new Cliente($conexion);
    }

    public function index() {
        $clientes = $this->modelo->obtenerClientes();
        require_once "views/clientes/index.php";
    }

    public function crear() {
        require_once "views/clientes/crear.php";
    }

    public function guardar() {
        $nombre = $_POST['nombre_cli'];
        $apellido = $_POST['apellido_cli'];
        $dni = $_POST['dni'];
        $telefono = $_POST['telefono_cli'];
        $correo = $_POST['correo_cli'];

        $this->modelo->insertarCliente($nombre, $apellido, $dni, $telefono, $correo);

        header("Location: index.php?controller=cliente&action=index");
    }

    public function editar() {
        $id = $_GET['id'];
        $cliente = $this->modelo->obtenerClientePorId($id);
        require_once "views/clientes/editar.php";
    }

    public function actualizar() {
        $id = $_POST['id_cliente'];
        $nombre = $_POST['nombre_cli'];
        $apellido = $_POST['apellido_cli'];
        $dni = $_POST['dni'];
        $telefono = $_POST['telefono_cli'];
        $correo = $_POST['correo_cli'];

        $this->modelo->editarCliente($id, $nombre, $apellido, $dni, $telefono, $correo);

        header("Location: index.php?controller=cliente&action=index");
    }

    public function eliminar() {
        $id = $_GET['id'];
        $this->modelo->eliminarCliente($id);

        header("Location: index.php?controller=cliente&action=index");
    }
}