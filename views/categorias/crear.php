<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Categoría</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Agregar Categoría</h4>
        </div>

        <div class="card-body">

            <form action="index.php?controller=categoria&action=guardar"
                  method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Nombre de Categoría
                    </label>

                    <input
                        type="text"
                        name="nombre_categoria"
                        class="form-control"
                        required
                    >

                </div>

                <button type="submit"
                        class="btn btn-success">
                    Guardar
                </button>

                <a href="index.php?controller=categoria&action=index"
                   class="btn btn-secondary">
                    Volver
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>