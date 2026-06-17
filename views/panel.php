<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Farmacia</title>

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
            width:100%;
        }

        .contenido h1{
            color:#2c3e50;
        }

        .cards{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
            margin-top:30px;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.15);
        }

        .card h3{
            margin:0;
            color:#2c3e50;
        }
    </style>
</head>

<body>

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

<div class="contenido">
    <h1>Panel Principal</h1>
    <p>Bienvenido al sistema web de gestión de la Farmacia-E.</p>

    <div class="cards">
        <div class="card">
            <h3>👤 Clientes</h3>
            <p>Gestiona los clientes registrados.</p>
        </div>

        <div class="card">
            <h3>💊 Medicamentos</h3>
            <p>Administra medicamentos, stock y vencimientos.</p>
        </div>

        <div class="card">
            <h3>💰 Ventas</h3>
            <p>Controla las ventas realizadas.</p>
        </div>
    </div>
</div>

</body>
</html>