<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorías</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Lista de Categorías</h1>

        <a href="index.php?controller=categoria&action=crear"
           class="btn btn-primary">
            + Agregar Categoría
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Categoría</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach($categorias as $categoria): ?>

                    <tr>

                        <td><?= $categoria['id_categoria'] ?></td>

                        <td><?= $categoria['nombre_categoria'] ?></td>

                        <td class="text-center">

                            <a href="index.php?controller=categoria&action=editar&id=<?= $categoria['id_categoria'] ?>"
                               class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            <a href="index.php?controller=categoria&action=eliminar&id=<?= $categoria['id_categoria'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('¿Eliminar categoría?')">
                                Eliminar
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>