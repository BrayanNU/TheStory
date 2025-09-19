// Confirmar pedido
function checkout() {
  fetch("http://localhost/ecommerce/backend/index.php/orders", {
    method: "POST"
  })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      if (data.success) {
        loadOrders();
      }
    })
    .catch(err => console.error(err));
}

// Ver pedidos
function loadOrders() {
  fetch("http://localhost/ecommerce/backend/index.php/orders")
    .then(res => res.json())
    .then(data => {
      let div = document.getElementById("orders");
      div.innerHTML = "<h2>Mis Pedidos</h2>";
      data.forEach(order => {
        div.innerHTML += `
          <p>Pedido #${order.id} - Total: $${order.total} - Estado: ${order.status} - Fecha: ${order.created_at}</p>
        `;
      });
    })
    .catch(err => console.error(err));
}

// Cargar pedidos al abrir
loadOrders();
