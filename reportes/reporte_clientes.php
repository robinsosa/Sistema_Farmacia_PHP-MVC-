<?php

require_once "../config/conexion.php";
require_once "../libraries/fpdf/fpdf.php";

$con = Conexion::conectar();

$sql = "SELECT * FROM cliente";
$stmt = $con->prepare($sql);
$stmt->execute();
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

$pdf->Cell(0, 10, 'Reporte de Clientes', 0, 1, 'C');

$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(10, 10, 'ID', 1);
$pdf->Cell(30, 10, utf8_decode('Nombre'), 1);
$pdf->Cell(30, 10, utf8_decode('Apellido'), 1);
$pdf->Cell(25, 10, 'DNI', 1);
$pdf->Cell(30, 10, 'Telefono', 1);
$pdf->Cell(60, 10, utf8_decode('Correo'), 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 9);

foreach ($clientes as $cliente) {
    $pdf->Cell(10, 10, $cliente['id_cliente'], 1);
    $pdf->Cell(30, 10, utf8_decode($cliente['nombre_cli']), 1);
    $pdf->Cell(30, 10, utf8_decode($cliente['apellido_cli']), 1);
    $pdf->Cell(25, 10, $cliente['dni'], 1);
    $pdf->Cell(30, 10, $cliente['telefono_cli'], 1);
    $pdf->Cell(60, 10, utf8_decode($cliente['correo_cli']), 1);
    $pdf->Ln();
}

$pdf->Output();