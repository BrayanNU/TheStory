const API_URL = "http://localhost/thestory/backend/controllers/productController.php";
const productList = document.getElementById("productList");

// Cargar productos para mostrar al cliente
async function loadProducts() {
  const res = await fetch(API_URL);
  const data = await res.json();
  productList.innerHTML = "";

  data.forEach(p => {
    productList.innerHTML += `
      <div class="product-card">
        <img src="../../backend/uploads/${p.imagen || "no-image.png"}" alt="${p.nombre}" class="product-img">
        <h3>${p.nombre}</h3>
        <p>${p.descripcion}</p>
        <strong>S/ ${p.precio}</strong>
        <br>
        <button onclick="addToCart(${p.id}, '${p.nombre}', ${p.precio}, '${p.imagen || ""}')">Agregar al carrito</button>
      </div>
    `;
  });
}

// Carrito (localStorage para simular)
function addToCart(id, nombre, precio, imagen) {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];

  const product = cart.find(item => item.id === id);
  if (product) {
    product.cantidad += 1; // si ya existe aumenta cantidad
  } else {
    cart.push({ id, nombre, precio, imagen, cantidad: 1 });
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  alert(`${nombre} agregado al carrito 🛒`);
}

// Inicializar
loadProducts();
