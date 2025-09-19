fetch("http://localhost/thestory/backend/controllers/authController.php", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({
    action: "register",
    nombre: document.getElementById("nombre").value,
    email: document.getElementById("email").value,
    password: document.getElementById("password").value
  })
})
.then(res => res.json())
.then(data => {
  if (data.message) {
    alert(data.message);
    window.location.href = "login.html"; // redirigir al login
  } else {
    alert(data.error || "Error en registro");
  }
});
