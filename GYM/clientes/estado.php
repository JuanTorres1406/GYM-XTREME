<?php
include("../conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_cliente = $_POST['id_cliente'] ?? null;

    if ($id_cliente) {
        // Obtener el estado actual
        $sql = "SELECT estado FROM clientes WHERE id_cliente = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_cliente);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $nuevo_estado = ($row['estado'] === "Activo") ? "Inactivo" : "Activo";

            // Actualizar estado
            $update = "UPDATE clientes SET estado = ? WHERE id_cliente = ?";
            $stmt2 = $conn->prepare($update);
            $stmt2->bind_param("si", $nuevo_estado, $id_cliente);

            if ($stmt2->execute()) {
                header("Location: clientes.php?msg=estado_actualizado");
                exit;
            } else {
                echo "❌ Error al actualizar estado.";
            }
        }
    }
}

// Si no hay id válido
header("Location: clientes.php?error=sin_id");
exit;
?>

