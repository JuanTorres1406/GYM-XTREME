<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../PHPMailer/src/Exception.php';
require __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require __DIR__ . '/../PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // Configuración del servidor Gmail
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'admgymxtreme@gmail.com';       // 👉 tu correo gmail
    $mail->Password   = 'zwqjneqoowaukddk';            // 👉 la contraseña de aplicación de 16 caracteres
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Remitente
    $mail->setFrom('admgymxtreme@gmail.com', 'GYM-XTREME');
    $mail->addAddress('juantorrescardozo14@gmail.com', 'Cliente'); // 👉 correo destino de prueba

    // Contenido
    $mail->isHTML(true);
    $mail->Subject = '📩 Prueba desde Gmail - GYM-XTREME';
    $mail->Body    = '<h3>✅ Todo bien bro!</h3><p>Si lees esto, Gmail ya funciona con PHPMailer.</p>';

    $mail->send();
    echo "✅ Correo enviado correctamente";
} catch (Exception $e) {
    echo "❌ Error al enviar el correo: {$mail->ErrorInfo}";
}
