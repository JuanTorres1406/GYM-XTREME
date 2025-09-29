<?php
session_start();
include("../conexion.php");

// --- Importar librerías de PHPMailer ---
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require __DIR__ . '/../PHPMailer/src/Exception.php';
require __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require __DIR__ . '/../PHPMailer/src/SMTP.php';

// --- Importar librería FPDF ---
require '../fpdf/fpdf.php';

// 🔹 Verificar sesión
if (!isset($_SESSION['id'])) {
    die("⚠️ ERROR: No hay sesión activa");
}

$id_usuario  = $_SESSION['id'];
$id_cliente  = $_SESSION['id_cliente'] ?? null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo_documento   = $_POST['tipo_documento'] ?? '';
    $numero_documento = $_POST['numero_documento'] ?? '';
    $tipo_plan        = $_POST['tipo_plan'] ?? '';
    $pago             = $_POST['pago'] ?? '';

    $fecha_inicio = date("Y-m-d");
    $estado       = "Activo";

    // 🔹 Duración según plan
    switch ($tipo_plan) {
        case "comun":
            $fecha_fin = date("Y-m-d", strtotime("+1 day"));
            $rutina = ["Cardio ligero", "Estiramientos"];
            break;
        case "basico":
            $fecha_fin = date("Y-m-d", strtotime("+1 month"));
            $rutina = ["Lunes: Pecho y tríceps", "Miércoles: Espalda y bíceps", "Viernes: Piernas y abdomen"];
            break;
        case "premium":
            $fecha_fin = date("Y-m-d", strtotime("+6 months"));
            $rutina = ["Lunes: Pecho", "Martes: Espalda", "Miércoles: Piernas", "Jueves: Hombros", "Viernes: Brazos"];
            break;
        case "xtreme11":
            $fecha_fin = date("Y-m-d", strtotime("+1 year"));
            $rutina = ["Entrenamiento FullBody", "Cardio HIIT", "Rutina avanzada"];
            break;
        default:
            $fecha_fin = date("Y-m-d", strtotime("+1 month"));
            $rutina = ["Rutina estándar"];
    }

    // 🔹 Actualizar cliente
    if ($id_cliente) {
        $sqlCliente = "UPDATE clientes SET tipo_documento=?, numero_documento=? WHERE id_cliente=?";
        $stmtCliente = $conn->prepare($sqlCliente);
        $stmtCliente->bind_param("ssi", $tipo_documento, $numero_documento, $id_cliente);
        $stmtCliente->execute();
        $stmtCliente->close();
    }

    // 🔹 Insertar suscripción
    $sqlSub = "INSERT INTO suscripciones (id_cliente, tipo_plan, fecha_inicio, fecha_fin, estado)
               VALUES (?, ?, ?, ?, ?)";
    $stmtSub = $conn->prepare($sqlSub);
    $stmtSub->bind_param("issss", $id_cliente, $tipo_plan, $fecha_inicio, $fecha_fin, $estado);

    if ($stmtSub->execute()) {
        $id_suscripcion = $stmtSub->insert_id;

        // 🔹 Insertar pago
        $sqlPago = "INSERT INTO pagos (id_subscripcion, id_cliente, metodo_pago, fecha_pago)
                    VALUES (?, ?, ?, NOW())";
        $stmtPago = $conn->prepare($sqlPago);
        $stmtPago->bind_param("iis", $id_suscripcion, $id_cliente, $pago);
        $stmtPago->execute();
        $stmtPago->close();

        // 🔹 Consultar email del cliente
        $sqlEmail = "SELECT Email, nombre FROM clientes WHERE id_cliente=?";
        $stmtEmail = $conn->prepare($sqlEmail);
        $stmtEmail->bind_param("i", $id_cliente);
        $stmtEmail->execute();
        $resultEmail = $stmtEmail->get_result();
        $cliente = $resultEmail->fetch_assoc();
        $stmtEmail->close();

        $emailCliente = $cliente['Email'];
        $nombreCliente = $cliente['nombre'];

        // ========== 📄 Generar PDF ==========
        $pdf = new FPDF();
        $pdf->AddPage();

        // Logo
        $pdf->Image('../img/gym.png', 160, 10, 30);

        // Título
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'GYM XTREME - Confirmacion de Suscripcion', 0, 1, 'C');
        $pdf->Ln(10);

        // Datos del cliente
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 10, "Cliente: $nombreCliente", 0, 1);
        $pdf->Cell(0, 10, "Plan adquirido: $tipo_plan", 0, 1);
        $pdf->Cell(0, 10, "Fecha de inicio: $fecha_inicio", 0, 1);
        $pdf->Cell(0, 10, "Fecha de fin: $fecha_fin", 0, 1);
        $pdf->Ln(8);

        // Encabezado tabla
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(20,10,'#',1,0,'C');
        $pdf->Cell(160,10,'Ejercicio',1,1,'C');

        // Contenido tabla
        $pdf->SetFont('Arial','',11);
        $contador = 1;
        foreach ($rutina as $ejercicio) {
            $pdf->Cell(20,10,$contador,1,0,'C');
            $pdf->Cell(160,10,$ejercicio,1,1,'L');
            $contador++;
        }

        // Guardar PDF
        $pdfDir = __DIR__ . '/../pdfs';
        if (!is_dir($pdfDir)) {
            mkdir($pdfDir, 0777, true);
        }
        $pdfFile = $pdfDir . "/suscripcion_$id_suscripcion.pdf";
        $pdf->Output("F", $pdfFile);

        // ========== 📧 Enviar correo ==========
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'admgymxtreme@gmail.com'; // 👉 tu correo Gmail
            $mail->Password   = 'yueusztqbaafwjap';       // 👉 clave de aplicación Gmail
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('admgymxtreme@gmail.com', 'GYM XTREME');
            $mail->addAddress($emailCliente, $nombreCliente);

            $mail->isHTML(true);
            $mail->Subject = "Confirmacion de suscripcion - GYM XTREME";
            $mail->Body    = "<h3>Hola $nombreCliente</h3>
                              <p>Gracias por adquirir el plan <b>$tipo_plan</b>.</p>
                              <p>Adjunto encontrarás tu rutina personalizada en PDF.</p>";

            $mail->addAttachment($pdfFile);
            $mail->send();

        } catch (Exception $e) {
            echo "❌ Error enviando correo: {$mail->ErrorInfo}";
        }

        // 🔹 Redirigir al index
        header("Location: ../index.php?msg=ok");
        exit;

    } else {
        echo "❌ Error insertando suscripción: " . $stmtSub->error;
    }

    $stmtSub->close();
    $conn->close();
}
?>
