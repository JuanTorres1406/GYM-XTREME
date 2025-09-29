<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GYM XTREME</title>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" href="img/gym.png" type="image/png">
</head>

<?php include("header.php"); ?>

<br><br>

<style>
  body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f4f4;
  }
  .catalogo {
    padding: 30px;
    text-align: center;
  }
  .catalogo h2 {
    font-size: 28px;
    margin-bottom: 20px;
    color: #000;
  }
  .filtros {
    margin-bottom: 20px;
    color: #000;
  }
  .filtros label {
    font-weight: bold;
    margin-right: 10px;
  }
  .filtros select {
    background: #000;
    color: #fff;
    border: 1px solid #000;
    padding: 5px 10px;
    border-radius: 6px;
    cursor: pointer;
  }
  .productos {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    justify-items: center;
    padding: 20px;
  }
  .card {
    background: #111;
    border: 1px solid #333;
    border-radius: 12px;
    width: 220px;
    padding: 15px;
    text-align: center;
    transition: 0.3s;
    box-shadow: 0 2px 6px rgba(0,0,0,0.5);
    color: #fff;
  }
  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 12px rgba(255, 0, 0, 0.4);
  }
  .card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 10px;
  }
  .card h3 {
    font-size: 18px;
    margin: 10px 0;
    color: rgba(204, 122, 0, 1);
  }
  .card p {
    font-size: 14px;
    color: #ddd;
    margin-bottom: 10px;
  }
  .precio {
    display: block;
    font-weight: bold;
    color: #e63946;
    margin: 10px 0;
  }
  .btn-comprar {
    display: inline-block;
    text-decoration: none;
    background: rgba(204, 122, 0, 1);
    border: none;
    padding: 8px 15px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
    color: #111;
  }
  .btn-comprar:hover {
    background: #ffa200;
    color: #111;
  }
</style>

<body>

<div class="catalogo">
  <h2>Catálogo de Productos</h2>

  <div class="filtros">
    <label for="categoria">Categoría:</label>
    <select id="categoria" onchange="mostrarCategoria()">
      <option value="maquinarias">Maquinarias</option>
      <option value="bebidas">Bebidas</option>
      <option value="proteinas">Proteínas</option>
    </select>
  </div>

  <div id="maquinarias" class="productos">
    <div class="card">
      <img src="img/Caminadora-Profesional-Athletic-Vision-4900T-1.jpg" alt="Caminadora">
      <h3>Caminadora Profesional</h3>
      <p>Ideal para entrenamientos de cardio.</p>
      <span class="precio">$3.500.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>

    <div class="card">
      <img src="img/bicicletagym.jpg" alt="Bicicleta">
      <h3>Bicicleta Estática</h3>
      <p>Fortalece piernas y resistencia.</p>
      <span class="precio">$1.800.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>

    <div class="card">
      <img src="img/OIP.webp" alt="Escaladora">
      <h3>Escaladora</h3>
      <p>Quema calorías y mejora la resistencia.</p>
      <span class="precio">$2.400.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>

    <div class="card">
      <img src="img/maquinamultifuncional.webp" alt="Multifuncional">
      <h3>Máquina Multifuncional</h3>
      <p>Entrenamiento completo en un solo equipo.</p>
      <span class="precio">$4.200.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>

    <div class="card">
      <img src="img/maquinaderemo.webp" alt="Remo">
      <h3>Máquina de Remo</h3>
      <p>Entrenamiento de cuerpo completo.</p>
      <span class="precio">$2.900.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>

    <div class="card">
      <img src="img/setdepesas.webp" alt="Pesas">
      <h3>Set de Pesas</h3>
      <p>Entrena fuerza y resistencia.</p>
      <span class="precio">$850.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>

    <div class="card">
      <img src="img/bancodepesas.webp" alt="Banco de Pesas">
      <h3>Banco de Pesas</h3>
      <p>Soporte ideal para ejercicios de fuerza.</p>
      <span class="precio">$1.200.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>
  </div>

  <div id="bebidas" class="productos" style="display:none;">
    <div class="card">
      <img src="img/gatorade.png" alt="Bebida Energética">
      <h3>Gatorade</h3>
      <p>Recarga tu energía en el entrenamiento.</p>
      <span class="precio">$7.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>

    <div class="card">
      <img src="img/agua-cristal-sin-gas.webp" alt="Agua Hidratante">
      <h3>Agua Hidratante</h3>
      <p>Mantente siempre hidratado.</p>
      <span class="precio">$4.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>

    <div class="card">
      <img src="img/suero.webp" alt="Isotónica">
      <h3>Suero</h3>
      <p>Rehidrata y repone electrolitos.</p>
      <span class="precio">$6.500</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>

    <div class="card">
      <img src="img/aguacristalgrande.jpg" alt="Smoothie">
      <h3>Agua grande 1L</h3>
      <p>Hidratate y recupera tu energía</p>
      <span class="precio">$12.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>

    <div class="card">
      <img src="img/monster.webp" alt="Café Fitness">
      <h3>Monster Energy</h3>
      <p>Energía al 100% para tu entrenamiento.</p>
      <span class="precio">$8.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>
  </div>

  <div id="proteinas" class="productos" style="display:none;">
    <div class="card">
      <img src="img/proteinawhey.webp" alt="Proteína Whey">
      <h3>Proteína Whey</h3>
      <p>Recuperación muscular rápida.</p>
      <span class="precio">$120.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>

    <div class="card">
      <img src="img/proteinavegana.webp" alt="Proteína Vegana">
      <h3>Proteína Vegana</h3>
      <p>Fuente natural de proteína vegetal.</p>
      <span class="precio">$110.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>

    <div class="card">
      <img src="img/proteinadesoya.webp" alt="Proteína de Soya">
      <h3>Proteína de Soya</h3>
      <p>Alto contenido en aminoácidos esenciales.</p>
      <span class="precio">$95.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>

    <div class="card">
      <img src="img/proteinadecaseina.webp" alt="Caseína">
      <h3>Proteína de Caseína</h3>
      <p>Liberación lenta, ideal para la noche.</p>
      <span class="precio">$130.000</span>
<a href="pago.php" class="btn-comprar">Comprar</a>
    </div>

    <div class="card">
      <img src="img/bcda84_b613f7f52c814ffd839cbfb272239201~mv2.avif" alt="Barra">
      <h3>Barra de Proteína</h3>
      <p>Snack saludable y nutritivo.</p>
      <span class="precio">$8.500</span>
      <a href="pago.php" class="btn-comprar">Comprar</a>
    </div>
  </div>
</div>

<script>
  function mostrarCategoria() {
    let categoria = document.getElementById("categoria").value;
    document.getElementById("maquinarias").style.display = "none";
    document.getElementById("bebidas").style.display = "none";
    document.getElementById("proteinas").style.display = "none";
    document.getElementById(categoria).style.display = "grid";
  }
</script>

<br><br><br><br><br>

<footer class="footer">
  <div class="footer-container">
    <div class="footer-section about">
      <h3>GYM X-TREME</h3>
      <p>TRANSFORMA TU CUERPO, TRANSFORMA TU VIDA.</p>
    </div>
    <div class="footer-section links">
      <h4>UBICACION</h4>
      <p>¿DONDE estamos? Haz clic y descubre</p>
      <li><a href="https://maps.app.goo.gl/JtsiiEwzP99ovUGu8">
        <img widt="30" height="30" src="https://img.icons8.com/officel/30/map-marker.png" alt="Ubicacion"></a></li>
    </div>
    <div class="footer-section contact">
      <h4>CONTACTANOS</h4>
      <p>📞 +57 3123590382</p>
      <p>📧 info@gymxtreme.com</p>
      <p>📱 SIGUENOS</p>
      <div class="social-icons">
        <a href="https://www.facebook.com/gymxtreme3010/"><img src="https://img.icons8.com/ios/25/facebook-new.png" alt="Facebook"></a>
        <a href="https://www.instagram.com/gymx_treme/"><img src="https://img.icons8.com/ios/25/instagram-new.png" alt="Instagram"></a>
        <a href="https://api.whatsapp.com/send/?phone=573123590382"><img src="https://img.icons8.com/ios/25/whatsapp.png" alt="WhatsApp"></a>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; 2025 GYM XTREME. Todos los derechos reservados.</p>
  </div>
</footer>

</body>
</html>

<?php
$conexion = new mysqli("localhost", "root", "", "tienda_gym");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$resultado = $conexion->query("SELECT id, nombre, precio FROM productos");

while ($fila = $resultado->fetch_assoc()) {
    echo "<div style='margin-bottom: 15px;'>";
    echo "<strong>" . $fila['nombre'] . "</strong> - $" . $fila['precio'];
    ?>
    
    <!-- Botón para ir a detalle -->
    <form action="detalle_producto.php" method="post" style="display:inline;">
        <input type="hidden" name="id_producto" value="<?php echo $fila['id']; ?>">
        <button type="submit">Ver detalle</button>
    </form>
    
    <?php
    echo "</div>";
}
?>
