<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle Venta</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Detalle de Ventas</h1>

        <a href="index.php?controller=detalle_venta&action=crear" class="btn btn-primary">
            + Agregar Detalle
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Venta</th>
                            <th>Medicamento</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach($detalles as $detalle): ?>
                            <tr>
                                <td><?= $detalle['id_detalle'] ?></td>

                                <td>
                                    Venta #<?= $detalle['id_ventas'] ?> -
                                    <?= $detalle['fecha_ventas'] ?>
                                </td>

                                <td><?= $detalle['nombre_medicamento'] ?></td>

                                <td><?= $detalle['cantidad'] ?></td>

                                <td>S/. <?= $detalle['subtotal'] ?></td>

                                <td class="text-center">
                                    <a href="index.php?controller=detalle_venta&action=editar&id=<?= $detalle['id_detalle'] ?>"
                                       class="btn btn-warning btn-sm">
                                        Editar
                                    </a>

                                    <a href="index.php?controller=detalle_venta&action=eliminar&id=<?= $detalle['id_detalle'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('¿Eliminar detalle?')">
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