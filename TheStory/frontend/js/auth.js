// frontend/js/auth.js
document.addEventListener("DOMContentLoaded", () => {
  fetch("http://localhost/TheStory/TheStory/backend/controllers/authController.php", {
    method: "GET",
    credentials: "include" // enviar cookies de sesión
  })
  .then(res => res.json())
  .then(data => {
    if (!data.loggedIn) {
      // No logueado → login
      window.location.href = "../cliente/login.html";
    } else {
      // Logueado → validar rol
      const page = window.location.pathname;
      if (page.includes("/admin/") && data.rol !== "admin") {
        alert("No tienes permisos para acceder a esta página");
        window.location.href = "../admin/dashboard.html";
      }
      if (page.includes("/cliente/") && data.rol !== "cliente") {
        alert("No tienes permisos para acceder a esta página");
        window.location.href = "../cliente/index.html";
      }
      console.log("Usuario autenticado:", data.usuario, "| Rol:", data.rol);
    }
  })
  .catch(err => {
    console.error("Error comprobando sesión:", err);
    window.location.href = "../cliente/login.html";
  });
});
