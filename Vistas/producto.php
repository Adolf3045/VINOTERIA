<?php
session_start();

// Header según rol
if (!isset($_SESSION['name'])) {
    include_once(__DIR__ . '/header.php');
} elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    include_once(__DIR__ . '/headerAdmin.php');
} else {
    include_once(__DIR__ . '/headerUser.php');
}
?>

<div class="shadow-lg p-3 mb-5 bg-body-tertiary rounded"></div>
<div class="container py-5">
    <div class="row">

        <div class="col-md-6 text-center">
            <?php $imgPath = '/VINOTERIA/Utilidades/img/' . rawurlencode($producto['imagen']); ?>
            <img src="<?= $imgPath ?>" alt="<?= htmlspecialchars($producto['producto'], ENT_QUOTES) ?>"
                class="img-fluid w-50 mx-auto">
        </div>
        <!-- Columna derecha: información del producto -->
        <div class="col-md-6">
            <h1 class="h3"><?= htmlspecialchars($producto['producto'], ENT_QUOTES) ?>
                <small class="text-muted d-block"><?= htmlspecialchars($producto['categoria'], ENT_QUOTES) ?></small>
            </h1>
            <div class="d-flex align-items-center my-4">
                <h2 class="text-primary mb-0">$<?= number_format($producto['precio'], 2) ?></h2>
                <div class="ms-4">
                    <span class="badge <?= $producto['stock'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                        <?= $producto['stock'] > 0 ? 'EN STOCK' : 'AGOTADO' ?>
                    </span><br>
                    <small class="text-muted">SKU#: <?= (int)$producto['id'] ?></small>
                </div>
            </div>
            <div>

                <div class="mb-3">
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'user'): ?>
                    <form method="get" action="/VINOTERIA/index.php" class="d-inline">
                        <input type="hidden" name="idc" value="ANADIRCAR">
                        <input type="hidden" name="id" value="<?= $producto['id'] ?>">
                        <div class="input-group mb-2" style="width:120px;">
                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                onclick="changeQty(this, -1)">−</button>
                            <input type="number" name="qty" class="form-control text-center" value="1" min="1"
                                style="max-width: 60px;">
                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                onclick="changeQty(this, +1)">+</button>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-shopping-cart"></i> Añadir
                        </button>
                    </form>
                    <?php elseif (!isset($_SESSION['name'])): ?>
                    <a href="/VINOTERIA/index.php?idc=INICIOSESION" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-sign-in-alt"></i> Iniciar sesión
                    </a>
                    <?php endif; ?>
                </div>
            </div>


            <h5>DETALLES DEL PRODUCTO</h5>
            <p><?= nl2br(htmlspecialchars($producto['descripcion'] ?? 'Descripción no disponible.', ENT_QUOTES)) ?>
            </p>
        </div>
    </div>
</div>


<section id="productos" class="productos">
    <div class="container text-center py-4">
        <h2 class="mb-4">Más Productos</h2>
        <div class="row justify-content-center">
            <?php while ($otro = $otros->fetch_assoc()): ?>
            <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-4 d-flex justify-content-center">
                <a href="/VINOTERIA/index.php?idc=VERPRODUCTO&id=<?= $otro['id'] ?>" class="text-decoration-none">
                    <div class="card h-100 shadow-lg" style="width: 12rem;">
                        <img src="/VINOTERIA/Utilidades/img/<?= rawurlencode($otro['imagen']) ?>" class="card-img-top"
                            alt="<?= htmlspecialchars($otro['producto'], ENT_QUOTES) ?>">
                        <div class="card-body p-2">
                            <h5 class="card-title fs-6"><?= htmlspecialchars($otro['producto'], ENT_QUOTES) ?></h5>
                            <p class="card-text mb-0">$<?= number_format($otro['precio'], 2) ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<script>
// delta = +1 o -1
function changeQty(button, delta) {
    // buscamos el input dentro del mismo grupo .input-group
    const group = button.closest('.input-group');
    const input = group.querySelector('input[type="number"]');
    let val = parseInt(input.value) || 1;
    val += delta;
    // Asegurarnos de no bajar de min
    const min = parseInt(input.min) || 1;
    if (val < min) val = min;
    input.value = val;
}
</script>