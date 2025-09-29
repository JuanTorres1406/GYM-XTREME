<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Suscripción - GYM XTREME</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      padding: 0;
      color: #333;
    }
    header {
      background-color: #000;
      color: white;
      padding: 20px;
      text-align: center;
    }
    h2 {
      color: red;
      text-align: center;
      margin-top: 30px;
    }
    .subscription-options {
      max-width: 600px;
      margin: auto;
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
    .sus {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .payment-methods {
      margin-top: 20px;
    }
    .payment-methods label {
      display: inline-block;
      margin-right: 20px;
      font-weight: normal;
    }
    button {
      margin-top: 30px;
      padding: 12px 20px;
      background-color: red;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
      width: 100%;
    }
    #nequi-info img {
      width: 180px;
      height: auto;
      margin-top: 10px;
    }
  </style>
</head>
<body>

<header>
  <h1>GYM XTREME</h1>
  <p>Formulario de Suscripción</p>
</header>
<?php
session_start();
?>

<h2>Completa tu suscripción</h2>

<div class="subscription-options">
<?php
$tipo_plan = $_POST['tipo_plan'] ?? $_GET['tipo_plan'] ?? '';
?>
<form method="POST" action="/GYM/subs/procesar_sub.php">
    <label for="tipo_documento">tipo documento:</label>
    <select class="sus" name="tipo_documento" required>
<option value="">Tipo de documento</option>
  <option value="CC">C.C</option>
<option value="TI">T.I</option>
<option value="PPT">PPT</option>
<option value="CE">CE</option>
</select>
<label type="doc_num">Número de documento:</label>
<input type="number" name="numero_documento" class="sus" required>

 
<label >Plan elegido:</label>
    <input type="text" class="sus" value="<?= htmlspecialchars($tipo_plan) ?>" disabled>
    <input type="hidden" name="tipo_plan" value="<?= htmlspecialchars($tipo_plan) ?>">
    
    <label>Método de pago:</label>
    <div class="payment-methods">
      <label><input type="radio" name="pago" value="efectivo" required> Efectivo</label>
      <label><input type="radio" name="pago" value="tarjeta"> Tarjeta de Crédito</label>
      <label><input type="radio" name="pago" value="debito"> Tarjeta Débito</label>
    </div>

    <button type="submit" name="guardar">Confirmar Suscripción</button>
  
  </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
