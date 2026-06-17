<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Proveedor</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Agregar Proveedor</h4>
        </div>

        <div class="card-body">

            <form action="index.php?controller=proveedor&action=guardar" method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre de la empresa</label>
                        <input type="text" name="nombre_empr" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono_prove" maxlength="9" class="form-control" required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Dirección</label>
                        <input type="text" name="direccion" class="form-control" required>
                    </div>

                </div>

                <button type="submit" class="btn btn-success">
                    Guardar
                </button>

                <a href="index.php?controller=proveedor&action=index" class="btn btn-secondary">
                    Volver
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>