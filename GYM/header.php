<?php
session_start();
?>

<header class="navbar">
  <div class="logo">
    <img src="/GYM/img/gym.png" alt="Logo Gimnasio">
    <h1>GYM XTREME</h1>

  </div>


  <div class="center-links">
    <a href="/GYM/index.php">Inicio</a>
    <a href="/GYM/servicios/Servicios.php">Planes y servicios</a>
    <a href="/GYM/productos.php">productos</a>
    <a href="/GYM/sobrenosotros.php">Sobre nosotros</a>
  </div>

  <div class="right-links">
    <?php if (isset($_SESSION['nombre'])): ?>
      <div class="user-profile" id="profilePic">
        <img src="/GYM/uploads/<?php echo $_SESSION['foto']; ?>" alt="Foto perfil" class="foto-perfil">
        <?php $nombreCompleto = $_SESSION['nombre']; 
        if (!empty($_SESSION['apellido'])){ 
          $nombreCompleto .=" ". $_SESSION['apellido'];} ?>
      <span> <b><?php echo $nombreCompleto;?></b></span>
      </div>
   

    <!-- Menú desplegable -->
    <div class="menu-perfil" id="menuPerfil">
        <a href="/GYM/logout.php">Cerrar sesión</a>
    </div>
</div>

    <?php else: ?>
      <a href="login.php">Iniciar Sesión</a>
      <a href="registro.php">Registrarse</a>
    <?php endif; ?>
  </div>
</header>
</header>

<script>
const profilePic = document.getElementById("profilePic");
const menu = document.getElementById("menuPerfil");

if (profilePic) {
    profilePic.addEventListener("click", function(e) {
        e.stopPropagation();
        menu.style.display = menu.style.display === "block" ? "none" : "block";
    });
}

document.addEventListener("click", function(e) {
    if (menu && !menu.contains(e.target) && e.target !== profilePic) {
        menu.style.display = "none";
    }
});
</script>


<style>
  .user-profile {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .foto-perfil {
    width: 60px;
    height: 55px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid white;
  }
  .user-profile {
    position: relative;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.menu-perfil {
    display: none;
    position: absolute;
    top: 80px; /* debajo de la foto */
    right: 0;
    background: #222;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.5);
    padding: 10px;
    z-index: 100;
}

.menu-perfil a {
    color: white;
    text-decoration: none;
    display: block;
    padding: 8px 12px;
}

.menu-perfil a:hover {
    background: #ff0000;
    border-radius: 6px;
}

</style>
