<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Medicamento</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h4 class="mb-0">✏️ Editar Medicamento</h4>
        </div>

        <div class="card-body">

            <form action="index.php?controller=medicamento&action=actualizar" method="POST">

                <input type="hidden" name="id_medicamento" value="<?= $medicamento['id_medicamento'] ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipo</label>
                        <input 
                            type="text"
                            name="tipo_medicamento"
                            value="<?= $medicamento['tipo_medicamento'] ?>"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre</label>
                        <input
                            type="text"
                            name="nombre_medicamento"
                            value="<?= $medicamento['nombre_medicamento'] ?>"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Descripción</label>
                        <input
                            type="text"
                            name="descripcion"
                            value="<?= $medicamento['descripcion'] ?>"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Precio</label>
                        <input
                            type="number"
                            step="0.01"
                            name="precio"
                            value="<?= $medicamento['precio'] ?>"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stock</label>
                        <input
                            type="number"
                            name="stock"
                            value="<?= $medicamento['stock'] ?>"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Vencimiento</label>
                        <input
                            type="date"
                            name="fecha_vencimiento"
                            value="<?= $medicamento['fecha_vencimiento'] ?>"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Categoría</label>
                        <select name="id_categoria" class="form-select" required>

                            <?php foreach($categorias as $categoria): ?>

                                <option
                                    value="<?= $categoria['id_categoria'] ?>"
                                    <?= $categoria['id_categoria'] == $medicamento['id_categoria'] ? 'selected' : '' ?>
                                >
                                    <?= $categoria['nombre_categoria'] ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Proveedor</label>
                        <select name="id_proveedor" class="form-select" required>

                            <?php foreach($proveedores as $proveedor): ?>

                                <option
                                    value="<?= $proveedor['id_proveedor'] ?>"
                                    <?= $proveedor['id_proveedor'] == $medicamento['id_proveedor'] ? 'selected' : '' ?>
                                >
                                    <?= $proveedor['nombre_empr'] ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">

                    <button type="submit" class="btn btn-success px-4">
                        💾 Actualizar
                    </button>

                    <a href="index.php?controller=medicamento&action=index"
                       class="btn btn-secondary px-4">
                        ← Volver
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>