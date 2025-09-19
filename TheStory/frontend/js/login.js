document.getElementById("loginForm").addEventListener("submit", e => {
  e.preventDefault(); // evita que recargue la página

  const email = document.getElementById("email").value;
  const password = document.getElementById("password").value;

  console.log("Intentando login con:", email, password);

  fetch("http://localhost/TheStory/TheStory/backend/controllers/authController.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      action: "login",
      email,
      password
    })
  })
  .then(res => res.json())
  .then(data => {
    console.log("Respuesta del backend:", data);
    if (data.rol === "admin") {
      window.location.href = "/TheStory/TheStory/frontend/pages/admin/dashboard.html";
    } else if (data.rol === "cliente") {
      window.location.href = "/TheStory/frontend/pages/cliente/index.html";
    } else {
      alert(data.error || "Error en login");
    }
  })
  .catch(err => console.error("Error fetch:", err));
});
