<?php
// asume session ya iniciado y header incluido
if (session_status() === PHP_SESSION_NONE) session_start();
include_once __DIR__ . '/headerUser.php';  // o header.php/admin según prefieras
?>

<main class="container my-5">
  <h1>¡Compra realizada con éxito!</h1>
  <p>Gracias por tu compra, <?= htmlspecialchars($_SESSION['name']) ?>. Este es tu ticket:</p>

  <table class="table">
    <thead>
      <tr>
        <th>Producto</th><th>Cantidad</th><th>Precio unitario</th><th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $it): ?>
      <tr>
        <td><?= htmlspecialchars($it['producto']) ?></td>
        <td><?= $it['quantity'] ?></td>
        <td>$<?= number_format($it['precio'],2) ?></td>
        <td>$<?= number_format($it['subtotal'],2) ?></td>
      </tr>
      <?php endforeach; ?>
      <tr>
        <th colspan="3" class="text-end">Total:</th>
        <th>$<?= number_format($total,2) ?></th>
      </tr>
    </tbody>
  </table>

  <a href="/VINOTERIA//Vistas/indexusuario.php" class="btn btn-primary">Seguir comprando</a>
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
