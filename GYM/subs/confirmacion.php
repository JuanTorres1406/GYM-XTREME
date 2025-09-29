<?php
require('../fpdf/fpdf.php'); // Ajusta la ruta según dónde tengas FPDF
session_start();
include("../conexion.php");

// ⚠️ Validar sesión
if (!isset($_SESSION['id_cliente'])) {
    die("No hay sesión activa.");
}

$id_cliente = $_SESSION['id_cliente'];

// 🔹 Buscar datos del cliente y última suscripción
$sql = "SELECT c.nombre, c.apellido, c.Email, s.tipo_plan, s.fecha_inicio, s.fecha_fin 
        FROM clientes c
        INNER JOIN suscripciones s ON c.id_cliente = s.id_cliente
        WHERE c.id_cliente = ?
        ORDER BY s.id_subscripcion DESC
        LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$result = $stmt->get_result();
$datos = $result->fetch_assoc();

if (!$datos) {
    die("No se encontró información de suscripción.");
}

// 🔹 Rutinas por plan
$rutinas = [
    "comun" => [
        "Día 1: Cardio ligero 30 min",
        "Día 2: Full body con peso corporal",
        "Día 3: Descanso"
    ],
    "basico" => [
        "Día 1: Pecho y tríceps",
        "Día 2: Espalda y bíceps",
        "Día 3: Piernas y abdomen",
        "Día 4: Cardio + estiramientos"
    ],
    "premium" => [
        "Día 1: Pecho pesado + tríceps",
        "Día 2: Espalda + bíceps",
        "Día 3: Piernas (fuerza)",
        "Día 4: Hombros + core",
        "Día 5: Cardio HIIT"
    ],
    "xtreme11" => [
        "Día 1: Pecho y tríceps avanzado",
        "Día 2: Espalda y bíceps avanzado",
        "Día 3: Piernas y glúteos intensivo",
        "Día 4: Hombros + core avanzado",
        "Día 5: Crossfit + HIIT",
        "Día 6: Movilidad y estiramientos"
    ]
];

$plan = strtolower($datos['tipo_plan']);
$rutina = $rutinas[$plan] ?? ["Rutina personalizada no disponible"];

// 🔹 Crear PDF
$pdf = new FPDF();
$pdf->AddPage();

// Logo + título
$pdf->Image('../img/gym.png', 160, 10, 30); // Ajusta la ruta al logo
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'GYM-XTREME', 0, 1, 'L');
$pdf->Ln(10);

// Datos cliente
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, "Confirmacion de suscripcion", 0, 1, 'C');
$pdf->Ln(5);
$pdf->Cell(0, 8, "Cliente: " . $datos['nombre'] . " " . $datos['apellido'], 0, 1);
$pdf->Cell(0, 8, "Correo: " . $datos['Email'], 0, 1);
$pdf->Cell(0, 8, "Plan adquirido: " . ucfirst($datos['tipo_plan']), 0, 1);
$pdf->Cell(0, 8, "Fecha de inicio: " . $datos['fecha_inicio'], 0, 1);
$pdf->Cell(0, 8, "Fecha de fin: " . $datos['fecha_fin'], 0, 1);
$pdf->Ln(10);

// Rutina
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, "Rutina del plan:", 0, 1);
$pdf->SetFont('Arial', '', 11);
foreach ($rutina as $linea) {
    $pdf->Cell(0, 7, "- " . $linea, 0, 1);
}

// Salida del PDF en pantalla
$pdf->Output("I", "confirmacion_" . $datos['tipo_plan'] . ".pdf");
?>
