<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Medicamentos</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="fw-bold">Medicamentos</h1>

        <div>

            <a href="reportes/reporte_medicamentos.php"
               target="_blank"
               class="btn btn-danger">
                📄 PDF
            </a>

            <a href="index.php?controller=medicamento&action=crear"
               class="btn btn-primary">
                + Medicamento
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
                        <th>Tipo</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Vencimiento</th>
                        <th>Categoría</th>
                        <th>Proveedor</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                <?php foreach($medicamentos as $m): ?>

                    <tr>

                        <td><?= $m['id_medicamento'] ?></td>

                        <td><?= $m['nombre_medicamento'] ?></td>

                        <td><?= $m['tipo_medicamento'] ?></td>

                        <td>S/. <?= $m['precio'] ?></td>

                        <td><?= $m['stock'] ?></td>

                        <td><?= $m['fecha_vencimiento'] ?></td>

                        <td><?= $m['nombre_categoria'] ?></td>

                        <td><?= $m['nombre_empr'] ?></td>

                        <td>

                            <a href="index.php?controller=medicamento&action=editar&id=<?= $m['id_medicamento'] ?>"
                               class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            <a href="index.php?controller=medicamento&action=eliminar&id=<?= $m['id_medicamento'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('¿Eliminar medicamento?')">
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