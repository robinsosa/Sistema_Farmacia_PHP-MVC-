<?php

require_once "models/Categoria.php";

class CategoriaController {

    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new Categoria($conexion);
    }

    public function index() {
        $categorias = $this->modelo->obtenerCategorias();
        require_once "views/categorias/index.php";
    }

    public function crear() {
        require_once "views/categorias/crear.php";
    }

    public function guardar() {

        $nombre = $_POST['nombre_categoria'];

        $this->modelo->insertarCategoria($nombre);

        header("Location: index.php?controller=categoria&action=index");
    }

    public function editar() {

        $id = $_GET['id'];

        $categoria = $this->modelo->obtenerCategoriaPorId($id);

        require_once "views/categorias/editar.php";
    }

    public function actualizar() {

        $id = $_POST['id_categoria'];
        $nombre = $_POST['nombre_categoria'];

        $this->modelo->editarCategoria($id, $nombre);

        header("Location: index.php?controller=categoria&action=index");
    }

    public function eliminar() {

        $id = $_GET['id'];

        $this->modelo->eliminarCategoria($id);

        header("Location: index.php?controller=categoria&action=index");
    }
}