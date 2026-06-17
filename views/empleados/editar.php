<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Empleado</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="card shadow">
        <div class="card-header bg-warning">
            <h4 class="mb-0">✏️ Editar Empleado</h4>
        </div>

        <div class="card-body">

            <form action="index.php?controller=empleado&action=actualizar" method="POST">

                <input type="hidden" name="id_empleados" value="<?= $empleado['id_empleados'] ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre_emp" value="<?= $empleado['nombre_emp'] ?>" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Apellido</label>
                        <input type="text" name="apellido_emp" value="<?= $empleado['apellido_emp'] ?>" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cargo</label>
                        <input type="text" name="cargo" value="<?= $empleado['cargo'] ?>" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" value="<?= $empleado['telefono'] ?>" maxlength="9" class="form-control" required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="correo_emp" value="<?= $empleado['correo_emp'] ?>" class="form-control" required>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success px-4">
                        💾 Actualizar
                    </button>

                    <a href="index.php?controller=empleado&action=index" class="btn btn-secondary px-4">
                        ← Volver
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>