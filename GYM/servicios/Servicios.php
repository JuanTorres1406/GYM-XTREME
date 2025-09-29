<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GYM XTREME - Planes y Servicios</title>
  <link rel="stylesheet" href="/GYM/style.css">
  <link rel="icon" href="img/gym.png" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
      * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      color: #000;
    }

    

    .features {
      display: flex;
      justify-content: center;
      gap: 20px;
      padding: 40px 20px;
      background-color: #eee;
      flex-wrap: wrap;
    }

    .feature-box {
      background-color: white;
      padding: 20px;
      border-radius: 10px;
      width: 200px;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .feature-box h3 {
      color: #c9a500;
      margin-top: 10px;
    }

    .plans {
      padding: 40px 20px;
      text-align: center;
    }

    .plan-container {
      display: flex;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
    }

    .plan {
      background-color: white;
      border: 2px solid red;
      border-radius: 10px;
      padding: 20px;
      width: 250px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .plan h3 {
      color: red;
    }

    .plan p {
      margin: 5px 0;
      color : black;
    }

    .plan button {
      background-color: red;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .plan img {
      width: 100%;
      height: 120px;
      object-fit: cover;
      border-radius: 5px;
      margin-bottom: 10px;
    }
.footer {
      background-color: #111;
      color: #fff;
      padding: 40px 20px 20px;
      margin-top: 60px;
    }

    .footer-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 30px;
    }

    .footer-section {
      flex: 1 1 250px;
    }

    .footer-section h3, .footer-section h4 {
      margin-bottom: 15px;
    }

    .footer-section ul {
      list-style: none;
      padding: 0;
    }

    .footer-section ul li {
      margin-bottom: 10px;
    }

    .footer-section ul li a {
      text-decoration: none;
      color: #ccc;
    }

    .footer-section ul li a:hover {
      color: #fff;
    }

    .social-icons a {
      margin-right: 10px;
      display: inline-block;
    }

    .social-icons img {
      filter: brightness(0) invert(1);
      width: 25px;
    }

    .footer-bottom {
      text-align: center;
      padding-top: 20px;
      border-top: 1px solid #444;
      font-size: 14px;
      color: #aaaaaa;
    }
  

      .footer-container {
        flex-direction: column;
        text-align: center;
        align-items: center;
      }

    
  </style>
</head>
<body>

  <?php include("../header.php"); ?>


  <section class="plans">
    <h2 style="color: red;">Planes Disponibles</h2>
    <div class="plan-container">
      <div class="plan">
        <img src="img/dumbell-and-fitness-ball-icon-illustration-gym-and-fitness-icon-concept-isolated-premium-flat-cartoon-style-vector.jpg" alt="Plan Común">
        <h3>Plan Común</h3>
        <p>$8.000 / Rutina</p>
        <p>Acceso a máquinas básicas</p>
        <br />
  <form method="POST" action="Suscripcionpago.php">
    <input type="hidden" name="tipo_plan" value="comun">
    <button type="submit">Suscribirme</button>
  </form>
      </div>
      <div class="plan">
        <img src="img/personaje-mascota-dibujos-animados-vectorial-clasico-hombres-gimnasio-fondo-blanco_911330-2584.avif" alt="Plan Básico">
        <h3>Plan Básico</h3>
        <p>$69.900 / Mensual</p>
        <p>Acceso completo + 2 clases grupales</p>
         <form method="POST" action="Suscripcionpago.php">
          <input type="hidden" name="tipo_plan" value="basico">
          <button type="submit">Suscribirme</button>
        </form>
      </div>
      <div class="plan">
        <img src="img/OIP.webp" alt="Plan Premium">
        <h3>Plan Premium</h3>
        <p>$340.000 / Semestral</p>
        <p>Acceso 24/7 + clases ilimitadas</p>
        <form method="POST" action="Suscripcionpago.php">
          <input type="hidden" name="tipo_plan" value="premium">
          <button type="submit">Suscribirme</button>
        </form>
      </div>
      <div class="plan">
        <img src="img/bodybuilding-emblem-and-gym-logo-design-template-vector.jpg" alt="Plan X-TREME">
        <h3>Plan X-TREME</h3>
        <p>$615.000 / Anual</p>
        <p>Acceso limitado, para 2 personas, 24/7 y clases ilimitadas</p>
        <form method="POST" action="Suscripcionpago.php">
          <input type="hidden" name="tipo_plan" value="xtreme">
         <button type="submit">Suscribirme</button>
        </form>
      </div>
    </div>
  </section>
<footer class="footer">
    <div class="footer-container">
      <div class="footer-section about">
        <h3>GYM X-TREME</h3>
        <p>TRANSFORMA TU CUERPO, TRANSFORMA TU VIDA.</p>
      </div>
      <div class="footer-section links">
        <h4>UBICACIÓN</h4>
        <p>¿Dónde estamos? Haz clic y descubre</p>
        <ul>
          <li>
            <a href="https://maps.app.goo.gl/JtsiiEwzP99ovUGu8">
              <img width="30" height="30" src="https://img.icons8.com/officel/30/map-marker.png" alt="Ubicación" />
            </a>
          </li>
        </ul>
      </div>
      <div class="footer-section contact">
        <h4>CONTÁCTANOS</h4>
        <p>📞 +57 3123590382</p>
        <p>📧 info@gymxtreme.com</p>
        <p>📱 SÍGUENOS</p>
        <div class="social-icons">
          <a href="https://www.facebook.com/gymxtreme3010/">
            <img src="https://img.icons8.com/ios/25/facebook-new.png" alt="Facebook" />
          </a>
          <a href="https://www.instagram.com/gymx_treme/?igsh=bHJrcWFiaDIzYmJr#">
            <img src="https://img.icons8.com/ios/25/instagram-new.png" alt="Instagram" />
          </a>
          <a href="https://api.whatsapp.com/send/?phone=573123590382&text&type=phone_number&app_absent=0">
            <img src="https://img.icons8.com/ios/25/whatsapp.png" alt="WhatsApp">
          </a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      &copy; 2025 GYM XTREME. Todos los derechos reservados.
    </div>
  </footer>
</body>
</html>
