<?php
session_start();
if (!isset($_SESSION['name'])) {
    include_once("header.php");
} else {
    include_once("headerAdmin.php");
}

// Validamos que $reg haya sido definido por el controlador
if (!isset($reg) || !is_array($reg)) {
    echo "<div class='alert alert-danger text-center'>Producto no encontrado.</div>";
    exit;
}
?>

<link rel="stylesheet" href="/VINOTERIA/css/styles.css">

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="text-warning mb-4">Editar Producto</h1>
            <form method="post" enctype="multipart/form-data" action="/VINOTERIA/index.php">
                <input type="hidden" name="idc" value="EDITARPRODUCTO">
                <input type="hidden" name="id" value="<?= intval($reg['id']); ?>">
                <input type="hidden" name="imagenActual" value="<?= htmlspecialchars($reg['imagen']); ?>">

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="producto" class="form-control"
                        value="<?= htmlspecialchars($reg['producto']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Categoría</label>
                    <input type="text" name="categoria" class="form-control"
                        value="<?= htmlspecialchars($reg['categoria']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" step="0.01" name="precio" class="form-control"
                        value="<?= number_format(floatval($reg['precio']), 2, '.', ''); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" class="form-control" value="<?= intval($reg['stock']); ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Imagen actual</label><br>
                    <?php
                    $imagePath = '/VINOTERIA/Utilidades/img/' . rawurlencode($reg['imagen']);
                    $absolutePath = __DIR__ . '/../Utilidades/img/' . $reg['imagen'];
                    if (!empty($reg['imagen']) && file_exists($absolutePath)): ?>
                    <img src="<?= $imagePath; ?>" alt="<?= htmlspecialchars($reg['producto']); ?>"
                        class="img-thumbnail mb-2" style="max-height: 200px;">
                    <?php else: ?>
                    <p class="text-danger small">Imagen no encontrada</p>
                    <?php endif; ?>
                </div>

                 <div class="mb-3">
                    <label class="form-label">Cambiar imagen</label>
                    <input type="file" name="imagen" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Modificar</button>
        <a href="/VINOTERIA/index.php?idc=LISTARPRODUCTO" class="btn btn-secondary ms-2">Cancelar</a>
        </form>
    </div>
</div>
</div>