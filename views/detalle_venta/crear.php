<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Detalle Venta</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">📋 Agregar Detalle Venta</h4>
        </div>

        <div class="card-body">

            <form action="index.php?controller=detalle_venta&action=guardar" method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Venta</label>
                        <select name="id_ventas" class="form-select" required>
                            <option value="">Seleccione venta</option>

                            <?php foreach($ventas as $venta): ?>
                                <option value="<?= $venta['id_ventas'] ?>">
                                    Venta #<?= $venta['id_ventas'] ?> -
                                    <?= $venta['fecha_ventas'] ?> -
                                    S/. <?= $venta['total_ventas'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Medicamento</label>
                        <select name="id_medicamento" class="form-select" required>
                            <option value="">Seleccione medicamento</option>

                            <?php foreach($medicamentos as $medicamento): ?>
                                <option value="<?= $medicamento['id_medicamento'] ?>">
                                    <?= $medicamento['nombre_medicamento'] ?> -
                                    S/. <?= $medicamento['precio'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cantidad</label>
                        <input
                            type="number"
                            name="cantidad"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Subtotal</label>
                        <input
                            type="number"
                            step="0.01"
                            name="subtotal"
                            class="form-control"
                            required
                        >
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success px-4">
                        💾 Guardar
                    </button>

                    <a href="index.php?controller=detalle_venta&action=index"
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