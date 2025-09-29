<?php
include("../conexion.php");
session_start();

// consulta de los clientes
$sql = "SELECT id_cliente, nombre, apellido, tipo_documento, numero_documento, Email, estado 
        FROM clientes";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clientes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" href="../img/gym.png" type="image/png">
  <style>
    /* Estilos para el switch */
    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 25px;
    }
    .switch input { display: none; }
    .slider {
      position: absolute;
      cursor: pointer;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: #ccc;
      transition: .4s;
      border-radius: 25px;
    }
    .slider:before {
      position: absolute;
      content: "";
      height: 19px;
      width: 19px;
      left: 3px;
      bottom: 3px;
      background-color: white;
      transition: .4s;
      border-radius: 50%;
    }
    input:checked + .slider {
      background-color: #28a745;
    }
    input:checked + .slider:before {
      transform: translateX(24px);
    }
  </style>
</head>
<body>

<div class="acciones">
  <center>
    <ul>
      <li>
        <a href="reporte.php">Generar Reporter</a>
      </li>
    </ul>
  </center>
</div>

<center>
<div id="tabla" class="container mt-5">
  <table class="table table-bordered table-striped">
    <thead class="tabla-info">
      <tr>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Tipo Doc</th>
        <th>Número Doc</th>
        <th>Email</th>
        <th>Estado</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['nombre']) ?></td>
            <td><?= htmlspecialchars($row['apellido']) ?></td>
            <td><?= htmlspecialchars($row['tipo_documento']) ?></td>
            <td><?= htmlspecialchars($row['numero_documento']) ?></td>
            <td><?= htmlspecialchars($row['Email']) ?></td>
            <td><?= htmlspecialchars($row['estado']) ?></td>
            <td>
              <!-- Botón Editar -->
              <button 
                class="btn btn-warning btn-sm editarBtn"
                data-bs-toggle="modal"
                data-bs-target="#modalEditar"
                data-id="<?= $row['id_cliente'] ?>"
                data-nombre="<?= $row['nombre'] ?>"
                data-apellido="<?= $row['apellido'] ?>"
                data-tipo_doc="<?= $row['tipo_documento'] ?>"
                data-num_doc="<?= $row['numero_documento'] ?>"
                data-email="<?= $row['Email'] ?>"
                data-estado="<?= $row['estado'] ?>"
              >
                Editar
              </button>

              <!-- Toggle activar/desactivar -->
              <form method="POST" action="estado.php" style="display:inline;">
                <input type="hidden" name="id_cliente" value="<?= $row['id_cliente'] ?>">
                <label class="switch">
                  <input type="checkbox" name="estado"
                    onchange="this.form.submit()" <?= $row['estado'] === 'Activo' ? 'checked' : '' ?>>
                  <span class="slider"></span>
                </label>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center">No hay clientes registrados</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</center>

<!-- Modal Editar -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="editar_cliente.php">
        <div class="modal-header">
          <h5 class="modal-title">Editar Cliente</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_cliente" id="editId">

          <label>Nombre:</label>
          <input type="text" name="nombre" id="editNombre" class="form-control mb-2">

          <label>Apellido:</label>
          <input type="text" name="apellido" id="editApellido" class="form-control mb-2">

          <label>Tipo Documento:</label>
          <input type="text" name="tipo_doc" id="editTipoDoc" class="form-control mb-2">

          <label>Número Documento:</label>
          <input type="text" name="num_doc" id="editNumDoc" class="form-control mb-2">

          <label>Email:</label>
          <input type="email" name="email" id="editEmail" class="form-control mb-2">

          <label>Estado:</label>
          <select name="estado" id="editEstado" class="form-control mb-2">
            <option value="Activo">Activo</option>
            <option value="Inactivo">Inactivo</option>
          </select>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Guardar cambios</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Script para llenar modal -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  const editarBtns = document.querySelectorAll(".editarBtn");
  editarBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      document.getElementById("editId").value = btn.getAttribute("data-id");
      document.getElementById("editNombre").value = btn.getAttribute("data-nombre");
      document.getElementById("editApellido").value = btn.getAttribute("data-apellido");
      document.getElementById("editTipoDoc").value = btn.getAttribute("data-tipo_doc");
      document.getElementById("editNumDoc").value = btn.getAttribute("data-num_doc");
      document.getElementById("editEmail").value = btn.getAttribute("data-email");
      document.getElementById("editEstado").value = btn.getAttribute("data-estado");
    });
  });
});
</script>

<!-- Barra lateral -->
<div class="barra-lateral">
  <img src="../img/gym.png" alt="Logo" class="logo">
  <a href="../dashboard/darshboard.html" class="nav-button">Dashboard</a>
  <a href="../inventario/inventario.html" class="nav-button">Inventario</a>
  <a href="../clientes/clientes.php" class="nav-button">Clientes</a>
  <a href="../subs/subs.php" class="nav-button">Subscripción</a>
  <a href="../ventas/ventas.html" class="nav-button">Ventas</a>
  <a href="../index.html" class="nav-button">Salir</a>
</div>

</body>
</html>
