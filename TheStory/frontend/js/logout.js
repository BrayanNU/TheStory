document.addEventListener("DOMContentLoaded", () => {
  const logoutBtn = document.getElementById("logoutBtn");

  if (logoutBtn) {
    logoutBtn.addEventListener("click", () => {
      fetch("http://localhost/thestory/thestory/backend/controllers/authController.php", {
        method: "DELETE"
      })
      .then(res => res.json())
      .then(data => {
        alert(data.message || "Sesión cerrada");
        window.location.href = "../cliente/login.html"; // Siempre redirige al login
      })
      .catch(err => {
        console.error("Error en logout:", err);
      });
    });
  }
});
