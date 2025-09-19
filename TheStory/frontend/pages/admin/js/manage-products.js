const API_URL = "http://localhost/Thestory/Thestory/backend/controllers/productController.php";
const CAT_URL = "http://localhost/Thestory/Thestory/backend/controllers/categoryController.php";

loadCategories();  // Cargar categorías al cargar la página
loadProducts();

const productTable = document.querySelector("#productTable tbody");
const productForm = document.getElementById("productForm");
const categoriaSelect = document.getElementById("categoriaSelect");
const editCategoria = document.getElementById("editCategoria");

// Modal
const editModal = document.getElementById("editModal");
const closeModal = document.getElementById("closeModal");
const editProductForm = document.getElementById("editProductForm");

// Listar productos
async function loadProducts() {
  const res = await fetch(API_URL);
  const data = await res.json();
  productTable.innerHTML = "";

  data.forEach(p => {
    const row = document.createElement("tr");
    row.innerHTML = `
      <td>${p.id}</td>
      <td><img src="../../../backend/uploads/${p.imagen || "no-image.png"}" width="50"></td>
      <td>${p.nombre}</td>
      <td>${p.descripcion}</td>
      <td>S/ ${p.precio}</td>
      <td>${p.stock}</td>
      <td>${p.categoria_nombre || "-"}</td>
      <td>
        <button class="editBtn">Editar</button>
        <button class="deleteBtn">Eliminar</button>
      </td>
    `;

    row.querySelector(".editBtn").addEventListener("click", () => {
      openEditModal(p.id, p.nombre, p.descripcion, p.precio, p.stock, p.categoria_id, p.imagen);
    });

    row.querySelector(".deleteBtn").addEventListener("click", () => deleteProduct(p.id));

    productTable.appendChild(row);
  });
}

// Crear producto
productForm.addEventListener("submit", async e => {
  e.preventDefault();
  const formData = new FormData(productForm);
  const res = await fetch(API_URL, { method: "POST", body: formData });
  const result = await res.json();

  if (result.success) {
    productForm.reset();
    loadProducts();
  } else {
    alert("❌ Error al crear producto");
  }
});

// Abrir modal editar
function openEditModal(id, nombre, descripcion, precio, stock, categoria_id, imagen) {
  document.getElementById("editId").value = id;
  document.getElementById("editNombre").value = nombre;
  document.getElementById("editDescripcion").value = descripcion;
  document.getElementById("editPrecio").value = precio;
  document.getElementById("editStock").value = stock;
  editCategoria.value = categoria_id;

  const currentImage = document.getElementById("currentImage");
  currentImage.src = imagen ? `../../../backend/uploads/${imagen}` : "../../backend/uploads/no-image.png";

  const previewImage = document.getElementById("previewImage");
  previewImage.style.display = "none";
  previewImage.src = "";

  editModal.style.display = "flex";
}

// Preview imagen
document.getElementById("editImagen").addEventListener("change", e => {
  const file = e.target.files[0];
  const previewImage = document.getElementById("previewImage");
  if (file) {
    previewImage.src = URL.createObjectURL(file);
    previewImage.style.display = "block";
  } else {
    previewImage.style.display = "none";
    previewImage.src = "";
  }
});

// Cerrar modal
closeModal.onclick = () => editModal.style.display = "none";
window.onclick = e => { if (e.target == editModal) editModal.style.display = "none"; };

// Guardar cambios
editProductForm.addEventListener("submit", async e => {
  e.preventDefault();
  const formData = new FormData(editProductForm);
  formData.append("_method", "PUT");

  const res = await fetch(API_URL, {
    method: "POST",
    body: formData
  });

  const result = await res.json();
  if (result.success) {
    editModal.style.display = "none";
    loadProducts();
  } else {
    alert("❌ Error al actualizar producto");
  }
});

// Eliminar producto
async function deleteProduct(id) {
  if (!confirm("¿Seguro de eliminar este producto?")) return;

  const formData = new FormData();
  formData.append("id", id);
  formData.append("_method", "DELETE");

  const res = await fetch(API_URL, {
    method: "POST",
    body: formData
  });

  const result = await res.json();
  if (result.success) {
    loadProducts();
  } else {
    alert("❌ Error al eliminar producto");
  }
}

// Función para cargar las categorías en el formulario de productos
async function loadCategories() {
  try {
    const res = await fetch(CAT_URL);
    const categories = await res.json();

    // Limpiar las opciones actuales
    categoriaSelect.innerHTML = "";
    editCategoria.innerHTML = "";

    // Crear una opción por cada categoría
    categories.forEach(category => {
      const option = document.createElement("option");
      option.value = category.id;
      option.textContent = category.nombre;

      // Agregar la opción tanto al select de crear producto como al de editar producto
      categoriaSelect.appendChild(option);
      editCategoria.appendChild(option.cloneNode(true));
    });
  } catch (error) {
    console.error("Error al cargar las categorías:", error);
  }
}
