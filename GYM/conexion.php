<?php
$host = "localhost"; 
$user = "root";      // Usuario de MySQL (por defecto en XAMPP es root)
$pass = "";          // Contraseña (por defecto en XAMPP está vacía)
$db   = "gym";       // Nombre de tu base de datos

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}
?>


