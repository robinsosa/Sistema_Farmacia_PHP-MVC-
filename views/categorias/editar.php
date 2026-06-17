<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Categoría</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h4 class="mb-0">Editar Categoría</h4>
        </div>

        <div class="card-body">

            <form action="index.php?controller=categoria&action=actualizar"
                  method="POST">

                <input
                    type="hidden"
                    name="id_categoria"
                    value="<?= $categoria['id_categoria'] ?>"
                >

                <div class="mb-3">

                    <label class="form-label">
                        Nombre de Categoría
                    </label>

                    <input
                        type="text"
                        name="nombre_categoria"
                        value="<?= $categoria['nombre_categoria'] ?>"
                        class="form-control"
                        required
                    >

                </div>

                <button type="submit"
                        class="btn btn-success">
                    Actualizar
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