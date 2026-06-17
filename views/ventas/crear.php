<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Venta</title>
</head>
<body>

<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">💰 Registrar Venta</h4>
        </div>

        <div class="card-body">

            <form action="index.php?controller=venta&action=guardar" method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha</label>
                        <input 
                            type="date"
                            name="fecha_ventas"
                            value="<?= date('Y-m-d') ?>"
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
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cliente</label>
                        <select name="id_cliente" class="form-select" required>
                            <option value="">Seleccione cliente</option>

                            <?php foreach($clientes as $cliente): ?>
                                <option value="<?= $cliente['id_cliente'] ?>">
                                    <?= $cliente['nombre_cli'] . " " . $cliente['apellido_cli'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Empleado</label>
                        <select name="id_empleados" class="form-select" required>
                            <option value="">Seleccione empleado</option>

                            <?php foreach($empleados as $empleado): ?>
                                <option value="<?= $empleado['id_empleados'] ?>">
                                    <?= $empleado['nombre_emp'] . " " . $empleado['apellido_emp'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipo de comprobante</label>
                        <select name="tipo_comprobante" class="form-select" required>
                            <option value="">Seleccione</option>
                            <option value="Boleta">Boleta</option>
                            <option value="Factura">Factura</option>
                            <option value="Ticket">Ticket</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipo de pago</label>
                        <select name="tipo_pago" class="form-select" required>
                            <option value="">Seleccione</option>
                            <option value="Efectivo">Efectivo</option>
                            <option value="Yape">Yape</option>
                            <option value="Tarjeta">Tarjeta</option>
                            <option value="Plin">Plin</option>
                        </select>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success px-4">
                        💾 Guardar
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