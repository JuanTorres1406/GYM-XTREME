<?php
require('../fpdf/fpdf.php'); 
include("../conexion.php");

// Consulta clientes
$sql = "SELECT id_cliente, nombre, apellido, tipo_documento, numero_documento, Email, estado 
        FROM clientes";
$result = $conn->query($sql);

// Clase personalizada
class PDF extends FPDF {
    function Header() {
        // Logo (ajusta la ruta si tu img está en otra carpeta)
        $this->Image('../img/gym.png', 260, 10, 25); 
        // Título
        $this->SetFont('Arial','B',16);
        $this->Cell(0,10,'GYM-XTREME - Reporte de Clientes',0,1,'C');
        $this->Ln(10);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Pagina '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

// Crear PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage('L','A4'); 
$pdf->SetFont('Arial','B',11);

// Encabezados
$pdf->SetFillColor(0,0,0);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(35,10,'Nombre',1,0,'C',true);
$pdf->Cell(35,10,'Apellido',1,0,'C',true);
$pdf->Cell(35,10,'Tipo Doc',1,0,'C',true);
$pdf->Cell(45,10,'Nro Documento',1,0,'C',true);
$pdf->Cell(70,10,'Email',1,0,'C',true);
$pdf->Cell(30,10,'Estado',1,1,'C',true);

// Contenido
$pdf->SetFont('Arial','',10);
$pdf->SetTextColor(0,0,0);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(35,10,utf8_decode($row['nombre']),1);
        $pdf->Cell(35,10,utf8_decode($row['apellido']),1);
        $pdf->Cell(35,10,utf8_decode($row['tipo_documento']),1);
        $pdf->Cell(45,10,$row['numero_documento'],1);
        $pdf->Cell(70,10,utf8_decode($row['Email']),1);
        $pdf->Cell(30,10,$row['estado'],1,1);
    }
} else {
    $pdf->Cell(250,10,'No hay clientes registrados',1,1,'C');
}

$pdf->Output();
?>
