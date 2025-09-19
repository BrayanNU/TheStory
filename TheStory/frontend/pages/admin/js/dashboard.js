// Mostrar secciones del panel de administración al hacer clic
function showSection(id) {
  document.querySelectorAll(".panel-section").forEach(section => {
    section.style.display = "none";
  });
  document.getElementById(id).style.display = "block";
}

// No se muestra ninguna sección automáticamente al cargar
document.addEventListener("DOMContentLoaded", () => {
  // No se llama a showSection()
});
