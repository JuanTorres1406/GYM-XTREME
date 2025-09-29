<?php
include("conexion.php");
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['usuario']);
    $clave = $conn->real_escape_string($_POST['clave']);
if ($email === "admin@gymxtreme.co" && $clave === "123") {
    $_SESSION['usuario'] = $email;
    $_SESSION['nombre'] = "Administrador";
    $_SESSION['apellido'] = ""; // vacío
    $_SESSION['foto'] = "admin.png"; // pon tu imagen por defecto
    $_SESSION['rol'] = "admin";
    header("Location: modulos.html");
    exit;
}

    // Buscar usuario en la tabla
    $sql = "SELECT u.id_Usuarios,u.nombre AS nombre_usuarios,u.Email, u.Contraseña, u.rol, u.foto, c.id_cliente, c.apellido FROM Usuarios u LEFT JOIN clientes c ON u.Email = c.Email WHERE u.Email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();

        // Verificar contraseña encriptada
        if (password_verify($clave, $usuario['Contraseña'])) {
            $_SESSION['id'] = $usuario['id_Usuarios'];
            $_SESSION['id_cliente'] = $usuario['id_cliente'] ?? null;
            $_SESSION['usuario'] = $usuario['Email'];
            $_SESSION['nombre'] = $usuario['nombre_usuarios'];
            $_SESSION['apellido'] = $usuario['apellido']??"";
            $_SESSION['rol'] = $usuario['rol'];
            $_SESSION['foto'] = $usuario['foto'];

            // Redirección según rol
            if ($usuario['rol'] == "admin") {
                header("Location: modulos.html");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Correo o contraseña incorrectos.";
        }
    } else {
        $error = "Correo o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #141E30, #243B55);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
            width: 350px;
            text-align: center;
        }
        .login-container h2 {
            margin-bottom: 20px;
            color: #243B55;
        }
        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 16px;
        }
        .login-container input[type="submit"] {
            background: #243B55;
            color: white;
            border: none;
            padding: 12px;
            width: 95%;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }
        .login-container input[type="submit"]:hover {
            background: #141E30;
        }
        .error {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <form method="POST" action="">
            <input type="text" name="usuario" placeholder="Correo electrónico" required>
            <input type="password" name="clave" placeholder="Contraseña" required>
            <input type="submit" value="Entrar">
        </form>
        <?php if ($error != "") { echo "<p class='error'>$error</p>"; } ?>
    </div>
</body>
</html>
