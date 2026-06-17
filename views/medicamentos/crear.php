<?php require_once "views/layout/sidebar.php"; ?>

<div class="contenido">

<div class="card shadow">

<div class="card-header bg-primary text-white">
<h4 class="mb-0">Agregar Medicamento</h4>
</div>

<div class="card-body">

<form action="index.php?controller=medicamento&action=guardar"
      method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">Tipo</label>
<input type="text"
       name="tipo_medicamento"
       class="form-control"
       required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Nombre</label>
<input type="text"
       name="nombre_medicamento"
       class="form-control"
       required>
</div>

<div class="col-md-12 mb-3">
<label class="form-label">Descripción</label>
<input type="text"
       name="descripcion"
       class="form-control"
       required>
</div>

<div class="col-md-4 mb-3">
<label class="form-label">Precio</label>
<input type="number"
       step="0.01"
       name="precio"
       class="form-control"
       required>
</div>

<div class="col-md-4 mb-3">
<label class="form-label">Stock</label>
<input type="number"
       name="stock"
       class="form-control"
       required>
</div>

<div class="col-md-4 mb-3">
<label class="form-label">Vencimiento</label>
<input type="date"
       name="fecha_vencimiento"
       class="form-control"
       required>
</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Categoría
</label>

<select name="id_categoria"
        class="form-select"
        required>

<option value="">
Seleccione categoría
</option>

<?php foreach($categorias as $categoria): ?>

<option value="<?= $categoria['id_categoria'] ?>">

<?= $categoria['nombre_categoria'] ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Proveedor
</label>

<select name="id_proveedor"
        class="form-select"
        required>

<option value="">
Seleccione proveedor
</option>

<?php foreach($proveedores as $proveedor): ?>

<option value="<?= $proveedor['id_proveedor'] ?>">

<?= $proveedor['nombre_empr'] ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div class="mt-4">

    <button type="submit"
            class="btn btn-success">
        💾 Guardar
    </button>

    <a href="index.php?controller=medicamento&action=index"
       class="btn btn-outline-secondary">
        ← Volver
    </a>

</div>