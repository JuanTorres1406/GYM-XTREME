<?php
include("../conexion.php"); // tu conexión a la BD

// Totales
$sqlClientes = "SELECT COUNT(*) AS total FROM clientes";
$total_clientes = $conn->query($sqlClientes)->fetch_assoc()['total'];

$sqlSubs = "SELECT COUNT(*) AS total FROM suscripciones";
$total_subs = $conn->query($sqlSubs)->fetch_assoc()['total'];

$sqlInventario = "SELECT COUNT(*) AS total FROM inventario";
$total_inventario = $conn->query($sqlInventario)->fetch_assoc()['total'];

$sqlVentas = "SELECT COUNT(*) AS total FROM ventas";
$total_ventas = $conn->query($sqlVentas)->fetch_assoc()['total'];

// Últimos registros
$sqlUltClientes = "SELECT nombre, apellido FROM clientes ORDER BY id_cliente DESC LIMIT 3";
$ult_clientes = $conn->query($sqlUltClientes);

$sqlUltSubs = "SELECT tipo_plan FROM suscripciones ORDER BY id_subscripcion DESC LIMIT 3";
$ult_subs = $conn->query($sqlUltSubs);

$sqlUltVentas = "SELECT nombre_producto FROM ventas ORDER BY id_venta DESC LIMIT 3";
$ult_ventas = $conn->query($sqlUltVentas);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>
  <link rel="icon" href="../img/gym.png" type="image/png">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">    
  <script src="https://kit.fontawesome.com/0cd06a153a.js" crossorigin="anonymous"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="dashboard.css">
</head>
<body>

   <br><br><br> 
    <div class="col-sm-8" style="margin-left: 25px;">
      <div class="well" style="background: linear-gradient(red,black);">
        <center><h4 style="color: white;">GYM-XTREME</h4></center>
        <center><p style="color: white;">TRANSFORMA TU CUERPO, TRANSFORMA TU VIDA</p></center>
      </div>
      
      <!-- Tarjetas superiores -->
      <div class="row">
        <div class="col-sm-3">
          <div class="well" style="border-top: 5px solid red;">
            <h4>Inventario</h4>
            <p>+<?php echo $total_inventario; ?> <i class="bi bi-boxes"></i></p>
          </div>
        </div>
        <div class="col-sm-3">
          <div class="well" style="border-top: 5px solid black;">
            <h4>Clientes</h4>
            <p>+<?php echo $total_clientes; ?> <i class="bi bi-person-fill"></i></p> 
          </div>
        </div>
        <div class="col-sm-3">
          <div class="well" style="border-top: 5px solid red;">
            <h4>Suscripciones</h4>
            <p>+<?php echo $total_subs; ?> <i class="bi bi-person-vcard-fill"></i></p> 
          </div>
        </div>
        <div class="col-sm-3">
          <div class="well" style="border-top: 5px solid black;">
            <h4>Ventas</h4>
            <p>+<?php echo $total_ventas; ?> <i class="bi bi-cash-coin"></i></p> 
          </div>
        </div>
      </div>

      <!-- Listados -->
      <div class="row">
        <div class="col-sm-4">
          <div class="well" style="border-left: 5px solid red;">
            <h4>Últimas Suscripciones</h4>
            <?php while($s = $ult_subs->fetch_assoc()) { ?>
              <p><?php echo $s['tipo_plan']; ?></p> 
            <?php } ?>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="well" style="border-left: 5px solid black;">
            <h4>Últimos Clientes</h4>
            <?php while($c = $ult_clientes->fetch_assoc()) { ?>
              <p><?php echo $c['nombre'] . " " . $c['apellido']; ?></p> 
            <?php } ?>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="well" style="border-left: 5px solid red;">
            <h4>Últimas Ventas</h4>
            <?php while($v = $ult_ventas->fetch_assoc()) { ?>
              <p><?php echo $v['nombre_producto']; ?></p> 
            <?php } ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Barra lateral -->
    <div class="barra-lateral">
      <img src="../img/gym.png" alt="Logo" class="logo">
      <a href="../dashboard/dashboard.php" class="nav-button">Dashboard</a>
      <a href="../inventario/inventario.php" class="nav-button">Inventario</a>
      <a href="../clientes/clientes.php" class="nav-button">Clientes</a>
      <a href="../subs/subs.php" class="nav-button">Subscripción</a>
      <a href="../ventas/ventas.php" class="nav-button">Ventas</a>
      <a href="../index.php" class="nav-button">Salir</a>
    </div>

</body>
</html>
