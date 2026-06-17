<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Lista de Clientes</h1>

        <div>
            <a href="reportes/reporte_clientes.php" target="_blank" class="btn btn-danger">
                📄 Generar PDF
            </a>

            <a href="index.php?controller=cliente&action=crear" class="btn btn-primary">
                + Agregar Cliente
            </a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>DNI</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($clientes as $cliente): ?>
                        <tr>
                            <td><?= $cliente['id_cliente'] ?></td>
                            <td><?= $cliente['nombre_cli'] ?></td>
                            <td><?= $cliente['apellido_cli'] ?></td>
                            <td><?= $cliente['dni'] ?></td>
                            <td><?= $cliente['telefono_cli'] ?></td>
                            <td><?= $cliente['correo_cli'] ?></td>
                            <td class="text-center">
                                <a href="index.php?controller=cliente&action=editar&id=<?= $cliente['id_cliente'] ?>" class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <a href="index.php?controller=cliente&action=eliminar&id=<?= $cliente['id_cliente'] ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Seguro que deseas eliminar este cliente?')">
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