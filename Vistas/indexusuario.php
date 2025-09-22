<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$categoria = $_GET['filter'] ?? '';
// Incluir header según rol
include_once __DIR__ . '/headerUser.php';

// Carga productos dinámicos
require_once __DIR__ . '/../Modelo/Model.php';
$model  = new Model();
$search = trim($_GET['search'] ?? '');
$page   = max(1, intval($_GET['page'] ?? 1));
$limit  = 9;
$offset = ($page - 1) * $limit;
$res    = $model->listarproducto($search, $limit, $offset);
$data   = $res['data'];
$total  = $res['total'];
$pages  = (int) ceil($total / $limit);
?>

<div class="shadow-lg p-3 mb-5 bg-body-tertiary rounded"></div>
<!-- Banner -->
<section class="banner">
    <div class="banner-text">
        <h1>LICORES Y DESTILADOS</h1>
        <p>Encuentra aquí tu bebida favorita</p>
    </div>
</section>

<!-- Sección con carrusel -->
<section class="carrusel-contenedor">
    <div class="carrusel" id="carrusel">
        <button class="prev" onclick="prevSlide()">&#10094;</button>
        <div class="carrusel-img">
            <!-- Reemplaza estas imágenes con las tuyas -->
            <img src="../Utilidades/img/Lambrusco750ML.png" alt="Lambrusco750ML" />
            <img src="../Utilidades/img/VillaAntinoriRosso.webp" alt="VillaAntinoriRosso" />
            <img src="../Utilidades/img/WhiskyBuchanansMaster750ml.png" alt="WhiskyBuchanans" />
            <img src="../Utilidades/img/Licor43.png" alt="Licor 43 50ml" />
        </div>
        <button class="next" onclick="nextSlide()">&#10095;</button>
    </div>
</section>

<!-- Main -->
<main class="contenedor-principal">
    <!-- Sidebar de filtro -->
    <section class="filtrar">
    <h2>Filtrar por:</h2>
    <hr>
    <p class="titulo-cat">Categorías</p>
    <?php
    // Lista dinámica de categorías
    $cats = [
        'vinos'   => 'Vinos',
        'tequila' => 'Tequila',
        'ron'     => 'Ron',
        'whisky'  => 'Whisky',
        'vodka'   => 'Vodka',
        'ginebra' => 'Ginebra',
        'mezcal'  => 'Mezcal',
        'cremas'  => 'Cremas y Licores',
    ];

    foreach ($cats as $key => $label):
        // Marca la categoría activa
        $active = ($key === $categoria) ? 'active' : '';
    ?>
        <a class="<?= $active ?>"
           href="/VINOTERIA/index.php?idc=VINOS&filter=<?= $key ?>">
            <?= $label ?>
        </a><br>
    <?php endforeach; ?>
</section>


    <!-- Productos dinámicos -->
    <section id="productos" class="productos">
        <h2>Todos los productos</h2>
        <div class="grid-productos">
            <?php while ($row = $data->fetch_assoc()): ?>
            <a class="nav-link" href="/VINOTERIA/index.php?idc=VERPRODUCTO&id=<?= $row['id'] ?>">
                <div class="card h-100 shadow-lg">
                    <div class="img-container">
                        <img class="img-fluid"
                            src="/VINOTERIA/Utilidades/img/<?= rawurlencode($row['imagen']) ?>"
                            alt="<?= htmlspecialchars($row['producto'], ENT_QUOTES) ?>" />
                    </div>
                    <div class="info">
                        <h3><?= htmlspecialchars($row['producto'], ENT_QUOTES) ?></h3>
                        <p class="price">$<?= number_format($row['precio'], 2) ?></p>
                    </div>
                </div>
            </a>
            <?php endwhile; ?>
        </div>

        <!-- Paginación -->
        <?php if ($pages > 1): ?>
<nav aria-label="Paginación">
  <ul class="pagination justify-content-center">
    <?php
    
    $self = $_SERVER['PHP_SELF'];
    // Parámetros comunes: search y filter (si existen)
    $baseParams = [];
    if (!empty($search))   $baseParams['search'] = $search;
    if (!empty($categoria)) $baseParams['filter'] = $categoria;
    ?>

    <!-- «Anterior» -->
    <?php
    $prevParams = $baseParams;
    $prevParams['page'] = max(1, $page - 1);
    $prevUrl = $self . '?' . http_build_query($prevParams);
    ?>
    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
      <a class="page-link"
         href="<?= $prevUrl ?>"
         tabindex="-1"
         aria-disabled="<?= $page <= 1 ? 'true' : 'false' ?>">
        &laquo; Anterior
      </a>
    </li>

    <!-- Números de página -->
    <?php for ($i = 1; $i <= $pages; $i++):
        $numParams = $baseParams;
        $numParams['page'] = $i;
        $numUrl = $self . '?' . http_build_query($numParams);
    ?>
      <li class="page-item <?= $i === $page ? 'active' : '' ?>">
        <a class="page-link" href="<?= $numUrl ?>">
          <?= $i ?>
        </a>
      </li>
    <?php endfor; ?>

    <!-- «Siguiente» -->
    <?php
    $nextParams = $baseParams;
    $nextParams['page'] = min($pages, $page + 1);
    $nextUrl = $self . '?' . http_build_query($nextParams);
    ?>
    <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>">
      <a class="page-link" href="<?= $nextUrl ?>">
        Siguiente &raquo;
      </a>
    </li>
  </ul>
</nav>
<?php endif; ?>

    </section>
</main>
</div>
<!-- Footer -->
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

<!-- Script para carrusel (simple) -->
<script>
let currentIndex = 0;

function showSlide(index) {
    const slides = document.querySelectorAll(".carrusel-img img");
    // Asegura que el índice esté en rango
    if (index >= slides.length) {
        currentIndex = 0;
    }
    if (index < 0) {
        currentIndex = slides.length - 1;
    }
    // Oculta todos
    slides.forEach((img, i) => {
        img.style.display = "none";
    });
    // Muestra el slide actual
    slides[currentIndex].style.display = "block";
}

function nextSlide() {
    currentIndex++;
    showSlide(currentIndex);
}

function prevSlide() {
    currentIndex--;
    showSlide(currentIndex);
}

// Inicializa carrusel
document.addEventListener("DOMContentLoaded", () => {
    const slides = document.querySelectorAll(".carrusel-img img");
    slides.forEach((img) => (img.style.display = "none"));
    // Muestra el primer slide
    showSlide(currentIndex);
});
</script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
    integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
</script>