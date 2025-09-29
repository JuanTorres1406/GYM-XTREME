document.addEventListener("DOMContentLoaded", () => {
  // --- Modal Editar ---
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

  // --- Modal Desactivar ---
  const desactivarBtns = document.querySelectorAll(".desactivarBtn");
  desactivarBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      document.getElementById("desactivarId").value = btn.getAttribute("data-id");
    });
  });
});
