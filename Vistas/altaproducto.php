<?php
session_start();
if (!isset($_SESSION['name'])) {
    include_once __DIR__ . '/header.php';
} else {
    include_once __DIR__ . '/headerAdmin.php';
}
?>

<main class="container my-5">
  <h1 class="text-center text-warning mb-4">Registrar Producto</h1>
  <form action="/VINOTERIA/index.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="idc" value="GUARDARPRODUCTO">
    <div class="row">
      <!-- Columna Izquierda: Card con vista previa de la imagen -->
      <div class="col-md-5 mb-4">
        <div class="card shadow-sm">
          <img id="preview" src="/VINOTERIA/Utilidades/img/placeholder.png" 
               class="card-img-top" style="object-fit: cover; height: 300px;" 
               alt="Vista previa de imagen">
          <div class="card-body">
            <label for="imagen" class="form-label">Selecciona Imagen</label>
            <input id="imagen" type="file" name="imagen" class="form-control" accept="image/*" required>
          </div>
        </div>
      </div>

      <!-- Columna Derecha: Campos del formulario -->
      <div class="col-md-7">
        <div class="mb-3">
          <label for="producto" class="form-label">Nombre del producto</label>
          <input id="producto" type="text" name="producto" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="precio" class="form-label">Precio</label>
          <div class="input-group">
            <span class="input-group-text">$</span>
            <input id="precio" type="number" name="precio" class="form-control" step="0.01" required>
          </div>
        </div>

        <div class="mb-3">
          <label for="categoria" class="form-label">Categoría</label>
          <input id="categoria" type="text" name="categoria" class="form-control">
        </div>

        <div class="mb-3">
          <label for="stock" class="form-label">Stock</label>
          <input id="stock" type="number" name="stock" class="form-control" value="1" min="0" required>
        </div>

        <div class="d-flex justify-content-end">
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </div>
    </div>
  </form>
</main>

<script>
  // Vista previa de imagen
  document.getElementById('imagen').addEventListener('change', function(event) {
    const [file] = event.target.files;
    if (file) {
      document.getElementById('preview').src = URL.createObjectURL(file);
    }
  });
</script>
