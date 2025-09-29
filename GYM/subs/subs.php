<?php
include("../conexion.php");
session_start();

// consulta de las suscripciones
$sql = "SELECT s.id_subscripcion, c.nombre, c.Email, s.tipo_plan, s.fecha_inicio, s.fecha_fin, s.estado
        FROM suscripciones s
        INNER JOIN clientes c ON s.id_cliente = c.id_cliente";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Subscripciones</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://kit.fontawesome.com/0cd06a153a.js" crossorigin="anonymous"></script>   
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
      <ul><li>
<a href="reporte.php" target="_blank" class="boton-reporte">Generar Reporte</a>
</li>
</ul>
</div>
</center>
<center>
<div id="tabla" class="container mt-5">
  <table class="table table-bordered table-striped">
    <thead class="tabla-info">
      <tr>
        <th>Nombre</th>
        <th>Email</th>
        <th>Plan</th>
        <th>Fecha inicio</th>
        <th>Fecha fin</th>
        <th>Estado</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['nombre']) ?></td>
            <td><?= htmlspecialchars($row['Email']) ?></td>
            <td><?= htmlspecialchars($row['tipo_plan']) ?></td>
            <td><?= htmlspecialchars($row['fecha_inicio']) ?></td>
            <td><?= htmlspecialchars($row['fecha_fin']) ?></td>
            <td><?= htmlspecialchars($row['estado']) ?></td>
            <td>
              <!-- Botón editar -->
              <button 
                class="btn btn-warning btn-sm editarBtn"
                data-bs-toggle="modal"
                data-bs-target="#modalEditar"
                data-id="<?= $row['id_subscripcion'] ?>"
                data-plan="<?= $row['tipo_plan'] ?>"
                data-inicio="<?= $row['fecha_inicio'] ?>"
                data-fin="<?= $row['fecha_fin'] ?>"
                data-estado="<?= $row['estado'] ?>"
              >
                Editar
              </button>

              <!-- Toggle Activar/Desactivar -->
             <form method="POST" action="estado.php" style="display:inline;">
                <input type="hidden" name="id_subscripcion" value="<?= $row['id_subscripcion'] ?>">
                <input type="hidden" name="estado" value="<?= $row['estado'] === 'Activo' ? 'Inactivo' : 'Activo' ?>">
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
        <tr><td colspan="7" class="text-center">No hay suscripciones registradas</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</center>

<!-- Modal Editar -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="editar.php">
        <div class="modal-header">
          <h5 class="modal-title">Editar Suscripción</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_subscripcion" id="editId">

          <label>Tipo de plan:</label>
          <select name="tipo_plan" id="editPlan" class="form-control mb-2">
            <option value="comun">Plan Común</option>
            <option value="basico">Plan Básico</option>
            <option value="premium">Plan Premium</option>
            <option value="xtreme11">Plan X-TREME</option>
          </select>

          <label>Fecha inicio:</label>
          <input type="date" name="fecha_inicio" id="editInicio" class="form-control mb-2">

          <label>Fecha fin:</label>
          <input type="date" name="fecha_fin" id="editFin" class="form-control mb-2">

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

<!-- Script para llenar el modal -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  const editarBtns = document.querySelectorAll(".editarBtn");
  editarBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      document.getElementById("editId").value = btn.getAttribute("data-id");
      document.getElementById("editPlan").value = btn.getAttribute("data-plan");
      document.getElementById("editInicio").value = btn.getAttribute("data-inicio");
      document.getElementById("editFin").value = btn.getAttribute("data-fin");
      document.getElementById("editEstado").value = btn.getAttribute("data-estado");
    });
  });
});
</script>

<!-- Barra lateral -->
<div class="barra-lateral">
  <img src="../img/gym.png" alt="Logo" class="logo">
  <a href="../dashboard/darshboard.php" class="nav-button">Dashboard</a>
  <a href="../inventario/inventario.html" class="nav-button">Inventario</a>
  <a href="../clientes/clientes.php" class="nav-button">Clientes</a>
  <a href="../subs/subs.php" class="nav-button">Subscripción</a>
  <a href="../ventas/ventas.html" class="nav-button">Ventas</a>
  <a href="../index.php" class="nav-button">Salir</a>
</div>

</body>
</html>
