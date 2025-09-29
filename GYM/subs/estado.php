<?php
include("../conexion.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

$id = isset($_POST['id_subscripcion']) ? intval($_POST['id_subscripcion']) : 0;
$estado = isset($_POST['estado']) ? $_POST['estado'] : '';

if (!$id || ($estado !== 'Activo' && $estado !== 'Inactivo')) {
    http_response_code(400);
    echo 'Parámetros inválidos';
    exit;
}

$sql = "UPDATE suscripciones SET estado = ? WHERE id_subscripcion = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    http_response_code(500);
    echo $conn->error;
    exit;
}
$stmt->bind_param("si", $estado, $id);
if ($stmt->execute()) {
    // Redirigir de nuevo a la tabla
    header("Location: subs.php");
    exit;
} else {
    http_response_code(500);
    echo $stmt->error ?: $conn->error;
    exit;
}
?>
