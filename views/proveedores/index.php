<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proveedores</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Lista de Proveedores</h1>

        <a href="index.php?controller=proveedor&action=crear" class="btn btn-primary">
            + Agregar Proveedor
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Empresa</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($proveedores as $proveedor): ?>
                        <tr>
                            <td><?= $proveedor['id_proveedor'] ?></td>
                            <td><?= $proveedor['nombre_empr'] ?></td>
                            <td><?= $proveedor['telefono_prove'] ?></td>
                            <td><?= $proveedor['direccion'] ?></td>
                            <td class="text-center">
                                <a href="index.php?controller=proveedor&action=editar&id=<?= $proveedor['id_proveedor'] ?>" class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <a href="index.php?controller=proveedor&action=eliminar&id=<?= $proveedor['id_proveedor'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Seguro que deseas eliminar este proveedor?')">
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