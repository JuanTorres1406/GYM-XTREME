<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Página de Pago</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 1000px;
      margin: 50px auto;
      display: flex;
      gap: 20px;
    }

    .card {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      flex: 1;
    }

    .product {
      display: flex;
      align-items: center;
      gap: 15px;
      border-bottom: 1px solid #eee;
      padding-bottom: 15px;
    }

    .product img {
      width: 100px;
      border-radius: 8px;
    }

    .price {
      font-size: 20px;
      font-weight: bold;
      color: #111;
    }

    .discount {
      text-decoration: line-through;
      color: gray;
      font-size: 14px;
      margin-right: 10px;
    }

    .free {
      color: green;
      font-weight: bold;
    }

    .summary {
      flex: 0.6;
    }

    .btn {
      display: block;
      width: 100%;
      padding: 12px;
      background: #007bff;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 20px;
    }

    .btn:hover {
      background: #0056b3;
    }

    .payment-section {
      margin-top: 20px;
      border-top: 1px solid #ddd;
      padding-top: 20px;
      display: none;
    }

    .payment-method {
      margin-bottom: 10px;
    }

    .success {
      display: none;
      text-align: center;
      padding: 40px;
    }

    .success h2 {
      color: green;
    }

    .btn-home {
      margin-top: 20px;
      background: #28a745;
    }

    .btn-home:hover {
      background: #1e7e34;
    }

    .credit-form {
      margin-top: 15px;
      display: none;
    }

    .credit-form input {
      width: 100%;
      padding: 8px;
      margin: 6px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
  </style>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
</head>
<body>
  <div class="container" id="checkoutPage">
    <div class="card">
      <h3>Maquinarias</h3>
      <div class="product">
        <img src="img/Caminadora-Profesional-Athletic-Vision-4900T-1.jpg" alt="Producto">
        <div>
          <span style="background:#007bff; color:white; font-size:12px; padding:2px 6px; border-radius:4px;">OFERTA DEL DÍA</span>
          <h4>Caminadora Profesional</h4>
          <span class="discount">$5.500.000</span>
          <span class="price">$3.500.000</span>
          <p class="free">Envío Gratis y Sin Costo Adicional</p>
        </div>
      </div>
    </div>

    <div class="card summary">
      <h3>Resumen de compra</h3>
      <p>Producto: <span class="discount">$5.500.000</span> <strong>$3.500.000</strong></p>
      <p>Envío: <span class="free">Gratis</span></p>
      <h2>Total: $3.500.000</h2>

      <button class="btn" id="btnContinuar">Continuar compra</button>

      <div class="payment-section" id="paymentSection">
        <h3>Método de pago</h3>
        <div class="payment-method">
          <label>
            <input type="radio" name="payment" value="tarjeta" onclick="mostrarFormularioTarjeta()"> Tarjeta de crédito o debito
          </label>
        </div>
        <div class="payment-method">
          <label>
            <input type="radio" name="payment" value="efectivo" onclick="ocultarFormularioTarjeta()"> Pago en efectivo
          </label>
        </div>

     
<div class="credit-form" id="creditForm">
  <input type="text" placeholder="Número de tarjeta" required>
  <input type="text" placeholder="Nombre en la tarjeta" required>
  <input type="text" placeholder="Fecha de vencimiento (MM/AA)" required>
  <input type="text" placeholder="CVV" required>
</div>
        <button class="btn" onclick="finalizarCompra()">Confirmar pago</button>
      </div>
    </div>
  </div>


  <div class="success" id="successPage">
    <h2>✅ ¡Compra realizada con éxito!</h2>
    <p>Gracias por tu compra. Tu pedido será procesado pronto.</p>
    <button class="btn btn-home" onclick="volverInicio()">Volver a la página principal</button>
  </div>

  <script>
    const btnContinuar = document.getElementById("btnContinuar");
    const paymentSection = document.getElementById("paymentSection");
    const creditForm = document.getElementById("creditForm");

    btnContinuar.addEventListener("click", () => {
      paymentSection.style.display = "block";
      btnContinuar.style.display = "none";
    });

    function mostrarFormularioTarjeta() {
      creditForm.style.display = "block";
    }

    function ocultarFormularioTarjeta() {
      creditForm.style.display = "none";
    }

    function finalizarCompra() {
      const selectedMethod = document.querySelector('input[name="payment"]:checked');
      if (!selectedMethod) {
        alert("Por favor selecciona un método de pago.");
        return;
      }

      if (selectedMethod.value === "tarjeta" && creditForm.style.display === "block") {
      }

      document.getElementById("checkoutPage").style.display = "none";
      document.getElementById("successPage").style.display = "block";
    }

    function volverInicio() {
      window.location.href = "index.php";
    }
  </script>
</body>
</html>
