<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

require_once "config/conexion.php";
require_once "controllers/AuthController.php";
require_once "controllers/ProveedorController.php";
require_once "controllers/ClienteController.php";
require_once "controllers/CategoriaController.php";
require_once "controllers/MedicamentoController.php";
require_once "controllers/EmpleadoController.php";
require_once "controllers/VentaController.php";
require_once "controllers/DetalleVentaController.php";


$con = Conexion::conectar();

$controller = $_GET['controller'] ?? 'cliente';
$action = $_GET['action'] ?? 'index';

$controller = $_GET['controller'] ?? 'panel';
$action = $_GET['action'] ?? 'index';

if ($controller == 'auth') {

    $authController = new AuthController($con);

    if ($action == 'login') {
        $authController->login();
    } elseif ($action == 'registro') {
        $authController->registro();
    } elseif ($action == 'guardarRegistro') {
        $authController->guardarRegistro();
    } elseif ($action == 'validarLogin') {
        $authController->validarLogin();
    } elseif ($action == 'logout') {
        $authController->logout();
    }

    exit();
}

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php?controller=auth&action=login");
    exit();
}

if ($controller == 'panel') {
    require_once "views/panel.php";
}

if ($controller == 'cliente') {
    $clienteController = new ClienteController($con);

    if ($action == 'index') {
        $clienteController->index();
    } elseif ($action == 'crear') {
        $clienteController->crear();
    } elseif ($action == 'guardar') {
        $clienteController->guardar();
    } elseif ($action == 'editar') {
        $clienteController->editar();
    } elseif ($action == 'actualizar') {
        $clienteController->actualizar();
    } elseif ($action == 'eliminar') {
        $clienteController->eliminar();
    }
}

if ($controller == 'proveedor') {
    $proveedorController = new ProveedorController($con);

    if ($action == 'index') {
        $proveedorController->index();
    } elseif ($action == 'crear') {
        $proveedorController->crear();
    } elseif ($action == 'guardar') {
        $proveedorController->guardar();
    } elseif ($action == 'editar') {
        $proveedorController->editar();
    } elseif ($action == 'actualizar') {
        $proveedorController->actualizar();
    } elseif ($action == 'eliminar') {
        $proveedorController->eliminar();
    }
}


if ($controller == 'categoria') {

    $categoriaController = new CategoriaController($con);

    if ($action == 'index') {
        $categoriaController->index();
    } elseif ($action == 'crear') {
        $categoriaController->crear();
    } elseif ($action == 'guardar') {
        $categoriaController->guardar();
    } elseif ($action == 'editar') {
        $categoriaController->editar();
    } elseif ($action == 'actualizar') {
        $categoriaController->actualizar();
    } elseif ($action == 'eliminar') {
        $categoriaController->eliminar();
    }
}

if ($controller == 'medicamento') {

    $medicamentoController = new MedicamentoController($con);

    if ($action == 'index') {
        $medicamentoController->index();
    } elseif ($action == 'crear') {
        $medicamentoController->crear();
    } elseif ($action == 'guardar') {
        $medicamentoController->guardar();
    } elseif ($action == 'editar') {
        $medicamentoController->editar();
    } elseif ($action == 'actualizar') {
        $medicamentoController->actualizar();
    } elseif ($action == 'eliminar') {
        $medicamentoController->eliminar();
    }
}

if ($controller == 'empleado') {

    $empleadoController = new EmpleadoController($con);

    if ($action == 'index') {
        $empleadoController->index();
    } elseif ($action == 'crear') {
        $empleadoController->crear();
    } elseif ($action == 'guardar') {
        $empleadoController->guardar();
    } elseif ($action == 'editar') {
        $empleadoController->editar();
    } elseif ($action == 'actualizar') {
        $empleadoController->actualizar();
    } elseif ($action == 'eliminar') {
        $empleadoController->eliminar();
    }
}

if ($controller == 'venta') {

    $ventaController = new VentaController($con);

    if ($action == 'index') {
        $ventaController->index();
    } elseif ($action == 'crear') {
        $ventaController->crear();
    } elseif ($action == 'guardar') {
        $ventaController->guardar();
    } elseif ($action == 'editar') {
        $ventaController->editar();
    } elseif ($action == 'actualizar') {
        $ventaController->actualizar();
    } elseif ($action == 'eliminar') {
        $ventaController->eliminar();
    }
}

if ($controller == 'detalle_venta') {

    $detalleVentaController = new DetalleVentaController($con);

    if ($action == 'index') {
        $detalleVentaController->index();
    } elseif ($action == 'crear') {
        $detalleVentaController->crear();
    } elseif ($action == 'guardar') {
        $detalleVentaController->guardar();
    } elseif ($action == 'editar') {
        $detalleVentaController->editar();
    } elseif ($action == 'actualizar') {
        $detalleVentaController->actualizar();
    } elseif ($action == 'eliminar') {
        $detalleVentaController->eliminar();
    }
}


