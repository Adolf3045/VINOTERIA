<?php
// index.php
// Delegación de rutas a route.php si idc está presente
if (isset($_REQUEST['idc'])) {
    include_once __DIR__ . '/Controlador/route.php';
    exit;
}

session_start();
$categoria = $_GET['filter'] ?? '';
// Incluir header común (con head, nav, búsqueda, iconos)
include_once __DIR__ . '/Vistas/header.php';

// Lógica de productos (opcional mostrar vinos dinámicos)
require_once __DIR__ . '/Modelo/Model.php';
$search = trim($_GET['search'] ?? '');
$page   = max(1, intval($_GET['page'] ?? 1));
$limit  = 9;
$offset = ($page - 1) * $limit;
$model = new Model();
$res   = $model->listarproducto($search, $limit, $offset);
$data  = $res['data'];
$total = $res['total'];
$pages = (int) ceil($total / $limit);
?>

<!-- Contenido de la página -->
<!-- Banner -->
<section class="banner">
    <div class="banner-text">
        <h1>LICORES Y DESTILADOS</h1>
        <p>Encuentra aquí tu bebida favorita</p>
    </div>
</section>

<!-- Carrusel -->
<section class="carrusel-contenedor">
    <div class="carrusel" id="carrusel">
        <button class="prev" onclick="prevSlide()">&#10094;</button>
        <div class="carrusel-img">
            <img src="/VINOTERIA/Utilidades/img/Lambrusco750ML.png" alt="Lambrusco750ML" />
            <img src="/VINOTERIA/Utilidades/img/VillaAntinoriRosso.webp" alt="VillaAntinoriRosso" />
            <img src="/VINOTERIA/Utilidades/img/WhiskyBuchanansMaster750ml.png" alt="WhiskyBuchanans" />
            <img src="/VINOTERIA/Utilidades/img/Licor43.png" alt="Licor 43" />
        </div>
        <button class="next" onclick="nextSlide()">&#10095;</button>
    </div>
</section>

<!-- Main: filtro + productos -->
<main class="contenedor-principal">
    <!-- Filtrar (sidebar) -->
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
        <a class="<?= $active ?>" href="/VINOTERIA/index.php?idc=VINOS&filter=<?= $key ?>">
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
                            src="/VINOTERIA/Utilidades/img/<?= htmlspecialchars($row['imagen'], ENT_QUOTES) ?>"
                            alt="<?= htmlspecialchars($row['producto'], ENT_QUOTES) ?>" />
                    </div>
                    <div class="info">
                        <h3><?= htmlspecialchars($row['producto']) ?></h3>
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
    // Parámetros base: nada más page y search (o filter si estás en categoría)
    $baseParams = ['page' => null];
    if (isset($search)) {
        $baseParams['search'] = $search;
    }
    ?>

                <!-- «Anterior» -->
                <?php
    $prev = max(1, $page - 1);
    $baseParams['page'] = $prev;
    $prevUrl = '/VINOTERIA/index.php?' . http_build_query($baseParams);
    ?>
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= $prevUrl ?>" tabindex="-1">&laquo; Anterior</a>
                </li>

                <!-- Números -->
                <?php for ($i = 1; $i <= $pages; $i++):
        $baseParams['page'] = $i;
        $url = '/VINOTERIA/index.php?' . http_build_query($baseParams);
    ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= $url ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>

                <!-- «Siguiente» -->
                <?php
    $next = min($pages, $page + 1);
    $baseParams['page'] = $next;
    $nextUrl = '/VINOTERIA/index.php?' . http_build_query($baseParams);
    ?>
                <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= $nextUrl ?>">Siguiente &raquo;</a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>


    </section>
</main>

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

<!-- Scripts de carrusel y Bootstrap -->
<script>
let currentIndex = 0;

function showSlide(idx) {
    const slides = document.querySelectorAll('.carrusel-img img');
    slides.forEach((img, i) => img.style.display = i === idx ? 'block' : 'none');
}

function nextSlide() {
    currentIndex = (currentIndex + 1) % document.querySelectorAll('.carrusel-img img').length;
    showSlide(currentIndex);
}

function prevSlide() {
    currentIndex = (currentIndex - 1 + document.querySelectorAll('.carrusel-img img').length) % document
        .querySelectorAll('.carrusel-img img').length;
    showSlide(currentIndex);
}
document.addEventListener('DOMContentLoaded', () => showSlide(0));
</script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5/dist/js/bootstrap.min.js"></script>
</body>

</html>