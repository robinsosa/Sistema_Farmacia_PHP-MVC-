<?php

require_once "../config/conexion.php";
require_once "../libraries/fpdf/fpdf.php";

$con = Conexion::conectar();

$sql = "SELECT 
            m.*,
            c.nombre_categoria,
            p.nombre_empr
        FROM medicamento m
        INNER JOIN categoria c ON m.id_categoria = c.id_categoria
        INNER JOIN proveedor p ON m.id_proveedor = p.id_proveedor";

$stmt = $con->prepare($sql);
$stmt->execute();
$medicamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

$pdf->Cell(0, 10, utf8_decode('Reporte de Medicamentos'), 0, 1, 'C');
$pdf->Ln(8);

$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(10, 10, 'ID', 1);
$pdf->Cell(35, 10, utf8_decode('Nombre'), 1);
$pdf->Cell(35, 10, utf8_decode('Tipo'), 1);
$pdf->Cell(60, 10, utf8_decode('Descripción'), 1);
$pdf->Cell(22, 10, utf8_decode('Precio'), 1);
$pdf->Cell(18, 10, utf8_decode('Stock'), 1);
$pdf->Cell(35, 10, utf8_decode('Categoría'), 1);
$pdf->Cell(55, 10, utf8_decode('Proveedor'), 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 8);

foreach ($medicamentos as $m) {
    $pdf->Cell(10, 10, $m['id_medicamento'], 1);
    $pdf->Cell(35, 10, utf8_decode($m['nombre_medicamento']), 1);
    $pdf->Cell(35, 10, utf8_decode($m['tipo_medicamento']), 1);
    $pdf->Cell(60, 10, utf8_decode($m['descripcion']), 1);
    $pdf->Cell(22, 10, 'S/. ' . $m['precio'], 1);
    $pdf->Cell(18, 10, $m['stock'], 1);
    $pdf->Cell(35, 10, utf8_decode($m['nombre_categoria']), 1);
    $pdf->Cell(55, 10, utf8_decode($m['nombre_empr']), 1);
    $pdf->Ln();
}

$pdf->Output();