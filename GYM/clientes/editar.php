<?php
include("../conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_cliente = $_POST['id_cliente'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];

    if (!empty($id_cliente) && !empty($nombre) && !empty($apellido) && !empty($email)) {
        $sql = "UPDATE clientes 
                SET nombre = ?, apellido = ?, Email = ? 
                WHERE id_cliente = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $nombre, $apellido, $email, $id_cliente);

        if ($stmt->execute()) {
            echo "<script>
                    alert('Cliente actualizado correctamente');
                    window.location.href='clientes.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Error al actualizar el cliente');
                    window.location.href='clientes.php';
                  </script>";
        }
        $stmt->close();
    }
}
$conn->close();
?>
