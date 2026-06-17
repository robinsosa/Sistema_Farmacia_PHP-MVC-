<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body{
        margin:0;
        font-family: Arial, sans-serif;
        background:#f4f6f9;
        display:flex;
    }

    .sidebar{
        width:230px;
        height:100vh;
        background:#2c3e50;
        color:white;
        position:fixed;
        left:0;
        top:0;
    }

    .sidebar h2{
        text-align:center;
        padding:20px;
        background:#1a252f;
        margin:0;
    }

    .sidebar a{
        display:block;
        color:white;
        text-decoration:none;
        padding:15px 25px;
        border-bottom:1px solid rgba(255,255,255,.1);
    }

    .sidebar a:hover{
        background:#3498db;
    }

    .contenido{
        margin-left:230px;
        padding:30px;
        width:calc(100% - 230px);
    }
</style>

<div class="sidebar">
    <h2>💊 Farmacia-E</h2>

    <a href="index.php">🏠 Panel</a>
    <a href="index.php?controller=cliente&action=index">👤 Clientes</a>
    <a href="index.php?controller=proveedor&action=index">🏭 Proveedores</a>
    <a href="index.php?controller=categoria&action=index">📂 Categorías</a>
    <a href="index.php?controller=medicamento&action=index">💊 Medicamentos</a>
    <a href="index.php?controller=empleado&action=index">👨‍💼 Empleados</a>
    <a href="index.php?controller=venta&action=index">💰 Ventas</a>
    <a href="index.php?controller=detalle_venta&action=index">📋 Detalle Venta</a>
    <a href="index.php?controller=auth&action=logout">🚪 Cerrar Sesión</a>
    
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
