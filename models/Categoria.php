<?php

class Categoria {

    private $con;

    public function __construct($conexion) {
        $this->con = $conexion;
    }

    public function obtenerCategorias() {
        $sql = "SELECT * FROM categoria
        WHERE estado = 1";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerCategoriaPorId($id) {
        $sql = "SELECT * FROM categoria WHERE id_categoria = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertarCategoria($nombre) {
        $sql = "INSERT INTO categoria(nombre_categoria)
                VALUES(?)";

        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$nombre]);
    }

    public function editarCategoria($id, $nombre) {
        $sql = "UPDATE categoria
                SET nombre_categoria = ?
                WHERE id_categoria = ?";

        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$nombre, $id]);
    }

    public function eliminarCategoria($id) {
        $sql = "UPDATE categoria SET estado = 0 WHERE id_categoria = ?";

        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$id]);
    }
}