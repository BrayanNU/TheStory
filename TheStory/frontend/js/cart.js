const API_URL = "http://localhost/ecommerce/backend/controllers/cartController.php";

// Cargar carrito del usuario
function loadCart(user_id = 1) {
  fetch(`${API_URL}?user_id=${user_id}`)
    .then(res => {
      if (!res.ok) throw new Error("Debes iniciar sesión");
      return res.json();
    })
    .then(data => {
      let container = document.getElementById("cart-container");
      container.innerHTML = "";
      let total = 0;

      data.items.forEach(item => {
        total += parseFloat(item.subtotal);
        let div = document.createElement("div");
        div.innerHTML = `
          <strong>${item.name}</strong> - $${item.price} x ${item.quantity} 
          = $${item.subtotal.toFixed(2)}
          <button onclick="removeItem(${user_id}, ${item.cart_item_id})">❌</button>
        `;
        container.appendChild(div);
      });

      container.innerHTML += `<h3>Total: $${total.toFixed(2)}</h3>`;
    })
    .catch(err => alert(err));
}

// Agregar producto al carrito
function addToCart(user_id = 1, product_id, quantity = 1) {
  fetch(`${API_URL}?action=add`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ user_id, product_id, quantity })
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert("Producto agregado al carrito");
        loadCart(user_id);
      } else {
        alert("Error al agregar producto");
      }
    })
    .catch(err => console.error(err));
}

// Eliminar producto del carrito
function removeItem(user_id = 1, cart_item_id) {
  fetch(`${API_URL}?action=remove`, {
    method: "DELETE",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `user_id=${user_id}&cart_item_id=${cart_item_id}`
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert("Producto eliminado");
        loadCart(user_id);
      } else {
        alert("Error al eliminar producto");
      }
    })
    .catch(err => console.error(err));
}

// Vaciar carrito
function clearCart(user_id = 1) {
  fetch(`${API_URL}?action=clear`, {
    method: "DELETE",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `user_id=${user_id}`
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert("Carrito vaciado");
        loadCart(user_id);
      } else {
        alert("Error al vaciar carrito");
      }
    })
    .catch(err => console.error(err));
}

// 🚀 Inicializar
loadCart(1); // Por ahora simulamos que el usuario logueado tiene ID = 1
