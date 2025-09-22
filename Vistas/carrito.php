<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['name'])) {
    header("Location: /VINOTERIA/index.php?idc=INICIOSESION");
    exit;
}

// header según rol
if ($_SESSION['role'] === 'admin') {
    include __DIR__ . '/headerAdmin.php';
} else {
    
    include __DIR__ . '/headerUser.php';
}
?>

<main class="container my-5">
    <h1>Tu Carrito</h1>

    <?php if (empty($items)): ?>
    <p>Tu carrito está vacío. <a href="/VINOTERIA/index.php">Seguir comprando</a></p>
    <?php else: ?>
    <form method="post" action="/VINOTERIA/index.php?idc=ACTCAR">
        <table class="table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['producto']) ?></td>
                    <td>$<?= number_format($item['precio'], 2) ?></td>
                    <td>
                        <input type="number" name="quantities[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>"
                            min="0" class="form-control" style="width: 80px;">
                    </td>
                    <td>$<?= number_format($item['subtotal'], 2) ?></td>
                    <td>
                        <a href="/VINOTERIA/index.php?idc=QUITARCAR&id=<?= $item['id'] ?>"
                            class="btn btn-sm btn-danger">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center">
            <a href="/VINOTERIA//Vistas/indexusuario.php" class="btn btn-secondary">Seguir comprando</a>
            <div>
                <strong>Total: $<?= number_format($total, 2) ?></strong>
                <button type="submit" class="btn btn-primary ms-3">Actualizar carrito</button>
            </div>
        </div>
        <div class="mt-4 text-end">
            <a href="/VINOTERIA/index.php?idc=COMPRAR" class="btn btn-success btn-lg">
                <i class="fas fa-credit-card"></i> Comprar carrito
            </a>
        </div>
    </form>
    <?php endif; ?>
</main>

<footer>
    <div class="footer-content">
        <address name="direccion" id="direccion">
            <p>Dirección: Av. Principal #123, Ciudad, País</p>
        </address>
        <section>
            <p>Síguenos en redes sociales</p>
            <div class="redes-sociales">
                <a href="https://www.facebook.com/Marlenebts7?mibextid=ZbWKwL" class="icono"><i
                        class="fab fa-facebook"></i></a>
                <a href="https://instagram.com/maar134340?igshid=YTQwZjQ0NmI0OA==" class="icono"><i
                        class="fab fa-instagram"></i></a>
            </div>
        </section>
    </div>
    <p class="derechos">Todos los Derechos Reservados &copy; 2025</p>
</footer>