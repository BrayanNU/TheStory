// Cargar pedidos
function loadOrders() {
  fetch("http://localhost/ecommerce/backend/index.php/orders")
    .then(res => res.json())
    .then(data => {
      let div = document.getElementById("orders");
      div.innerHTML = "<ul>";
      data.forEach(order => {
        div.innerHTML += `
          <li>
            Pedido #${order.id} - Total: $${order.total} - Estado: ${order.status}
            <button onclick="loadOrderDetails(${order.id})">Ver detalle</button>
          </li>
        `;
      });
      div.innerHTML += "</ul>";
    })
    .catch(err => console.error(err));
}

// Ver detalle de un pedido
function loadOrderDetails(orderId) {
  fetch("http://localhost/ecommerce/backend/index.php/orders?id=" + orderId)
    .then(res => res.json())
    .then(data => {
      let div = document.getElementById("orderDetails");
      if (data.length === 0) {
        div.innerHTML = "<p>No se encontró el detalle.</p>";
        return;
      }
      let order = data[0];
      div.innerHTML = `
        <p><b>Pedido #${order.order_id}</b> - Total: $${order.total} - Estado: ${order.status} - Fecha: ${order.created_at}</p>
        <ul>
      `;
      data.forEach(item => {
        div.innerHTML += `
          <li>${item.product_name} (x${item.quantity}) - $${item.price}</li>
        `;
      });
      div.innerHTML += "</ul>";
    })
    .catch(err => console.error(err));
}

// Inicial
loadOrders();
