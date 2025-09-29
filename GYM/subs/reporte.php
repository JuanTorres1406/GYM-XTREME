<?php
require('../fpdf/fpdf.php'); // ruta de FPDF
include("../conexion.php");

class PDF extends FPDF {
    // Cabecera del reporte
    function Header() {
        // Logo a la derecha
        $this->Image('../img/gym.png', 170, 8, 25); // ruta, x, y, ancho

        // Título centrado
        $this->SetFont('Arial','B',16);
        $this->Cell(0,10,'GYM-XTREME - Reporte de Suscripciones',0,1,'C');
        $this->Ln(10);

        // Encabezados de tabla
        $this->SetFont('Arial','B',10);
        $this->Cell(40,10,'Nombre',1,0,'C');
        $this->Cell(50,10,'Email',1,0,'C');
        $this->Cell(30,10,'Plan',1,0,'C');
        $this->Cell(30,10,'Inicio',1,0,'C');
        $this->Cell(30,10,'Fin',1,0,'C');
        $this->Cell(20,10,'Estado',1,1,'C');
    }

    // Pie de página
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Pagina '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

// Crear PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

// Consulta a la BD
$sql = "SELECT c.nombre, c.Email, s.tipo_plan, s.fecha_inicio, s.fecha_fin, s.estado
        FROM suscripciones s
        INNER JOIN clientes c ON s.id_cliente = c.id_cliente";
$result = $conn->query($sql);

// Rellenar la tabla
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $pdf->Cell(40,10,$row['nombre'],1,0,'C');
        $pdf->Cell(50,10,$row['Email'],1,0,'C');
        $pdf->Cell(30,10,$row['tipo_plan'],1,0,'C');
        $pdf->Cell(30,10,$row['fecha_inicio'],1,0,'C');
        $pdf->Cell(30,10,$row['fecha_fin'],1,0,'C');
        $pdf->Cell(20,10,$row['estado'],1,1,'C');
    }
} else {
    $pdf->Cell(0,10,'No hay registros disponibles',1,1,'C');
}

$pdf->Output();
?>
