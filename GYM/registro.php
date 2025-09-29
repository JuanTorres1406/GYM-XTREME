<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
     $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $telefono = $_POST['telefono'];
    $rol = $_POST['rol'];

    // Encriptar contraseña
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $foto = "default.png";

    $id_cliente = NULL;
    if ($rol == "cliente") {
        $sql_cliente = "INSERT INTO clientes (nombre, apellido, email) VALUES (?, ?, ?)";
        $stmt_cliente = $conn->prepare($sql_cliente);
        $stmt_cliente->bind_param("sss", $nombre, $apellido, $email);
        if ($stmt_cliente->execute()) {
            $id_cliente = $conn->insert_id; // obtenemos el ID del cliente
        }
        $stmt_cliente->close();
    }

    $sql = "INSERT INTO Usuarios (nombre,telefono, Email, Contraseña, rol,foto) VALUES (?, ?, ?, ?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sissss",$nombre, $telefono, $email, $passwordHash, $rol,$foto);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Registro exitoso. Ahora inicia sesión'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('⚠️ Error: correo ya registrado');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #000000, #8B0000); /* Negro + Rojo oscuro */
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .registro-container {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            text-align: center;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
        }

        h2 {
            margin-bottom: 20px;
            color: #ff4d4d; /* Rojo brillante */
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            outline: none;
        }

        input[type="email"],
        input[type="password"],
        input[type="number"],
        select {
            background: #fff;
            color: #000;
        }

        button {
            background: #ff0000;
            color: #fff;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background: #cc0000;
        }
    </style>
</head>
<body>
    <div class="registro-container">
        <h2>Registro</h2>
        <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre" required><br>
        <input type="text" name="apellido" placeholder="apellido" required><br>     
        <input type="email" name="email" placeholder="Correo" required><br>
            <input type="password" name="password" placeholder="Contraseña" required><br>
            <input type="number" name="telefono" placeholder="Teléfono" required><br>
            <input type="hidden" name="rol" value="cliente">
            <button type="submit">Registrarse</button>
        </form>
    </div>
</body>
</html>
