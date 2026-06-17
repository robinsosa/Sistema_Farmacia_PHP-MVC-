<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ventas</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Lista de Ventas</h1>

        <div>
            <a href="reportes/reporte_ventas.php" target="_blank" class="btn btn-danger">
                📄 PDF
            </a>

            <a href="index.php?controller=venta&action=crear" class="btn btn-primary">
                + Registrar Venta
            </a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Cliente</th>
                            <th>Empleado</th>
                            <th>Comprobante</th>
                            <th>Pago</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach($ventas as $venta): ?>
                            <tr>
                                <td><?= $venta['id_ventas'] ?></td>
                                <td><?= $venta['fecha_ventas'] ?></td>
                                <td>S/. <?= $venta['total_ventas'] ?></td>
                                <td><?= $venta['nombre_cli'] . " " . $venta['apellido_cli'] ?></td>
                                <td><?= $venta['nombre_emp'] . " " . $venta['apellido_emp'] ?></td>
                                <td><?= $venta['tipo_comprobante'] ?></td>
                                <td><?= $venta['tipo_pago'] ?></td>

                                <td class="text-center">
                                    <a href="index.php?controller=venta&action=editar&id=<?= $venta['id_ventas'] ?>" 
                                       class="btn btn-warning btn-sm">
                                        Editar
                                    </a>

                                    <a href="index.php?controller=venta&action=eliminar&id=<?= $venta['id_ventas'] ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('¿Eliminar venta?')">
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

</div>

</body>
</html>