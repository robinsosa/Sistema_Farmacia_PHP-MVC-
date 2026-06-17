<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="card shadow">
        <div class="card-header bg-warning">
            <h4 class="mb-0">Editar Cliente</h4>
        </div>

        <div class="card-body">

            <form action="index.php?controller=cliente&action=actualizar" method="POST">

                <input type="hidden" name="id_cliente" value="<?= $cliente['id_cliente'] ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre_cli" value="<?= $cliente['nombre_cli'] ?>" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Apellido</label>
                        <input type="text" name="apellido_cli" value="<?= $cliente['apellido_cli'] ?>" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">DNI</label>
                        <input type="text" name="dni" value="<?= $cliente['dni'] ?>" maxlength="8" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono_cli" value="<?= $cliente['telefono_cli'] ?>" maxlength="9" class="form-control" required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="correo_cli" value="<?= $cliente['correo_cli'] ?>" class="form-control" required>
                    </div>

                </div>

                <button type="submit" class="btn btn-success">
                    Actualizar
                </button>

                <a href="index.php?controller=cliente&action=index" class="btn btn-secondary">
                    Volver
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>