// Cargar productos desde la API
fetch("http://localhost/ecommerce/backend/index.php/products")
  .then(res => res.json())
  .then(data => {
    let container = document.getElementById("product-list");
    data.forEach(p => {
      let card = document.createElement("div");
      card.innerHTML = `
        <h3>${p.name}</h3>
        <p>${p.description}</p>
        <strong>$${p.price}</strong>
      `;
      container.appendChild(card);
    });
  })
  .catch(err => console.error("Error cargando productos:", err));

  // Cargar categorías en el filtro
function loadCategories() {
  fetch("http://localhost/ecommerce/backend/index.php/categories")
    .then(res => res.json())
    .then(data => {
      let select = document.getElementById("categoryFilter");
      data.forEach(cat => {
        let opt = document.createElement("option");
        opt.value = cat.id;
        opt.textContent = cat.name;
        select.appendChild(opt);
      });
    })
    .catch(err => console.error(err));
}

// Cargar productos (con búsqueda/filtro)
function loadProducts() {
  let q = document.getElementById("searchInput").value;
  let cat = document.getElementById("categoryFilter").value;

  let url = "http://localhost/ecommerce/backend/index.php/products";
  let params = [];
  if (q) params.push("q=" + encodeURIComponent(q));
  if (cat) params.push("category_id=" + cat);
  if (params.length > 0) url += "?" + params.join("&");

  fetch(url)
    .then(res => res.json())
    .then(data => {
      let div = document.getElementById("products");
      div.innerHTML = "";
      if (data.length === 0) {
        div.innerHTML = "<p>No se encontraron productos.</p>";
        return;
      }
      data.forEach(p => {
        div.innerHTML += `
          <div class="product">
            <h3>${p.name}</h3>
            <p>${p.description}</p>
            <p><b>Precio:</b> $${p.price}</p>
            <p><b>Categoría:</b> ${p.category ?? "Sin categoría"}</p>
            <button onclick="addToCart(${p.id})">Agregar al carrito</button>
          </div>
        `;
      });
    })
    .catch(err => console.error(err));
}

// Inicial
loadCategories();
loadProducts();
