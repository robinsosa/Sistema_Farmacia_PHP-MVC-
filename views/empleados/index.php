<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Empleados</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Lista de Empleados</h1>

        <a href="index.php?controller=empleado&action=crear" class="btn btn-primary">
            + Agregar Empleado
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Cargo</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($empleados as $empleado): ?>
                        <tr>
                            <td><?= $empleado['id_empleados'] ?></td>
                            <td><?= $empleado['nombre_emp'] ?></td>
                            <td><?= $empleado['apellido_emp'] ?></td>
                            <td><?= $empleado['cargo'] ?></td>
                            <td><?= $empleado['telefono'] ?></td>
                            <td><?= $empleado['correo_emp'] ?></td>

                            <td class="text-center">
                                <a href="index.php?controller=empleado&action=editar&id=<?= $empleado['id_empleados'] ?>"
                                   class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <a href="index.php?controller=empleado&action=eliminar&id=<?= $empleado['id_empleados'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Eliminar empleado?')">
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