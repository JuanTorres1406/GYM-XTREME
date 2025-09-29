<?php
include("../conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id_subscripcion'] ?? '';
    $plan = $_POST['tipo_plan'] ?? '';
    $fecha_inicio = $_POST['fecha_inicio'] ?? '';
    $fecha_fin = $_POST['fecha_fin'] ?? '';
    $estado = $_POST['estado'] ?? '';

    if (!empty($id) && !empty($plan) && !empty($fecha_inicio) && !empty($fecha_fin) && !empty($estado)) {
        $sql = "UPDATE suscripciones 
                SET tipo_plan = ?, fecha_inicio = ?, fecha_fin = ?, estado = ?
                WHERE id_subscripcion = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $plan, $fecha_inicio, $fecha_fin, $estado, $id);

        if ($stmt->execute()) {
            echo "<script>
                alert('✅ Suscripción actualizada correctamente');
                window.location.href='subs.php';
            </script>";
        } else {
            echo "❌ Error al actualizar: " . $stmt->error;
        }
    } else {
        echo "<script>
            alert('⚠️ Todos los campos son obligatorios.');
            window.location.href='subs.php';
        </script>";
    }
}
?>
