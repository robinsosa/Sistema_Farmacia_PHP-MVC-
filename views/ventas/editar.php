<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Venta</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h4 class="mb-0">✏️ Editar Venta</h4>
        </div>

        <div class="card-body">

            <form action="index.php?controller=venta&action=actualizar" method="POST">

                <input type="hidden" name="id_ventas" value="<?= $venta['id_ventas'] ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha</label>
                        <input 
                            type="date"
                            name="fecha_ventas"
                            value="<?= $venta['fecha_ventas'] ?>"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total</label>
                        <input 
                            type="number"
                            step="0.01"
                            name="total_ventas"
                            value="<?= $venta['total_ventas'] ?>"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cliente</label>
                        <select name="id_cliente" class="form-select" required>
                            <?php foreach($clientes as $cliente): ?>
                                <option 
                                    value="<?= $cliente['id_cliente'] ?>"
                                    <?= $cliente['id_cliente'] == $venta['id_cliente'] ? 'selected' : '' ?>
                                >
                                    <?= $cliente['nombre_cli'] . " " . $cliente['apellido_cli'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Empleado</label>
                        <select name="id_empleados" class="form-select" required>
                            <?php foreach($empleados as $empleado): ?>
                                <option 
                                    value="<?= $empleado['id_empleados'] ?>"
                                    <?= $empleado['id_empleados'] == $venta['id_empleados'] ? 'selected' : '' ?>
                                >
                                    <?= $empleado['nombre_emp'] . " " . $empleado['apellido_emp'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipo de comprobante</label>
                        <select name="tipo_comprobante" class="form-select" required>
                            <option value="Boleta" <?= $venta['tipo_comprobante'] == 'Boleta' ? 'selected' : '' ?>>Boleta</option>
                            <option value="Factura" <?= $venta['tipo_comprobante'] == 'Factura' ? 'selected' : '' ?>>Factura</option>
                            <option value="Ticket" <?= $venta['tipo_comprobante'] == 'Ticket' ? 'selected' : '' ?>>Ticket</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipo de pago</label>
                        <select name="tipo_pago" class="form-select" required>
                            <option value="Efectivo" <?= $venta['tipo_pago'] == 'Efectivo' ? 'selected' : '' ?>>Efectivo</option>
                            <option value="Yape" <?= $venta['tipo_pago'] == 'Yape' ? 'selected' : '' ?>>Yape</option>
                            <option value="Tarjeta" <?= $venta['tipo_pago'] == 'Tarjeta' ? 'selected' : '' ?>>Tarjeta</option>
                            <option value="Plin" <?= $venta['tipo_pago'] == 'Plin' ? 'selected' : '' ?>>Plin</option>
                        </select>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success px-4">
                        💾 Actualizar
                    </button>

                    <a href="index.php?controller=venta&action=index" class="btn btn-secondary px-4">
                        ← Volver
                    </a>
                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>