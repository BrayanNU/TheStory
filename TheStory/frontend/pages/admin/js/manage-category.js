const CAT_URL = "http://localhost/Thestory/Thestory/backend/controllers/categoryController.php";
const categoryTable = document.querySelector("#categoryTable tbody");
const categoryForm = document.getElementById("categoryForm");
const categoryNameInput = document.getElementById("categoryName");

// Modal
const editModal = document.getElementById("editModal");
const closeModal = document.getElementById("closeModal");
const editCategoryForm = document.getElementById("editCategoryForm");
const editCategoryName = document.getElementById("editCategoryName");

// Listar categorías
async function loadCategories() {
  const res = await fetch(CAT_URL);
  const data = await res.json();
  categoryTable.innerHTML = "";

  data.forEach(c => {
    const row = document.createElement("tr");
    row.innerHTML = `
      <td>${c.id}</td>
      <td>${c.nombre}</td>
      <td>
        <button class="editBtn">Editar</button>
        <button class="deleteBtn">Eliminar</button>
      </td>
    `;

    row.querySelector(".editBtn").addEventListener("click", () => {
      openEditModal(c.id, c.nombre);
    });

    row.querySelector(".deleteBtn").addEventListener("click", () => deleteCategory(c.id));

    categoryTable.appendChild(row);
  });
}

// Crear categoría
categoryForm.addEventListener("submit", async e => {
  e.preventDefault();
  const formData = new FormData();
  formData.append("nombre", categoryNameInput.value);
  
  const res = await fetch(CAT_URL, { method: "POST", body: formData });
  const result = await res.json();

  if (result.success) {
    categoryForm.reset();
    loadCategories();
  } else {
    alert("❌ Error al crear categoría");
  }
});

// Abrir modal editar
function openEditModal(id, nombre) {
  document.getElementById("editId").value = id;
  editCategoryName.value = nombre;

  editModal.style.display = "flex";
}

// Cerrar modal
closeModal.onclick = () => editModal.style.display = "none";
window.onclick = e => { if (e.target == editModal) editModal.style.display = "none"; };

// Guardar cambios de categoría
editCategoryForm.addEventListener("submit", async e => {
  e.preventDefault();
  const formData = new FormData(editCategoryForm);
  formData.append("_method", "PUT");

  const res = await fetch(CAT_URL, {
    method: "POST",
    body: formData
  });

  const result = await res.json();
  if (result.success) {
    editModal.style.display = "none";
    loadCategories();
  } else {
    alert("❌ Error al actualizar categoría");
  }
});

// Eliminar categoría
async function deleteCategory(id) {
  if (!confirm("¿Seguro de eliminar esta categoría?")) return;

  const formData = new FormData();
  formData.append("id", id);
  formData.append("_method", "DELETE");

  const res = await fetch(CAT_URL, {
    method: "POST",
    body: formData
  });

  const result = await res.json();
  if (result.message) {
    loadCategories();
  } else {
    alert("❌ " + (result.error || "Error al eliminar categoría"));
  }
}

// Cargar categorías al iniciar la página
loadCategories();
