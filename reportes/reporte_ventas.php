<?php

require_once "../config/conexion.php";
require_once "../libraries/fpdf/fpdf.php";

$con = Conexion::conectar();

$sql = "SELECT 
            v.*,
            c.nombre_cli,
            c.apellido_cli,
            e.nombre_emp,
            e.apellido_emp
        FROM ventas v
        INNER JOIN cliente c ON v.id_cliente = c.id_cliente
        INNER JOIN empleados e ON v.id_empleados = e.id_empleados";

$stmt = $con->prepare($sql);
$stmt->execute();
$ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

$pdf->Cell(0, 10, utf8_decode('Reporte de Ventas'), 0, 1, 'C');
$pdf->Ln(8);

$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(12, 10, 'ID', 1);
$pdf->Cell(30, 10, 'Fecha', 1);
$pdf->Cell(30, 10, 'Total', 1);
$pdf->Cell(60, 10, 'Cliente', 1);
$pdf->Cell(60, 10, 'Empleado', 1);
$pdf->Cell(40, 10, 'Comprobante', 1);
$pdf->Cell(35, 10, 'Pago', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 9);

foreach ($ventas as $venta) {
    $cliente = $venta['nombre_cli'] . " " . $venta['apellido_cli'];
    $empleado = $venta['nombre_emp'] . " " . $venta['apellido_emp'];

    $pdf->Cell(12, 10, $venta['id_ventas'], 1);
    $pdf->Cell(30, 10, $venta['fecha_ventas'], 1);
    $pdf->Cell(30, 10, 'S/. ' . $venta['total_ventas'], 1);
    $pdf->Cell(60, 10, utf8_decode($cliente), 1);
    $pdf->Cell(60, 10, utf8_decode($empleado), 1);
    $pdf->Cell(40, 10, utf8_decode($venta['tipo_comprobante']), 1);
    $pdf->Cell(35, 10, utf8_decode($venta['tipo_pago']), 1);
    $pdf->Ln();
}

$pdf->Output();