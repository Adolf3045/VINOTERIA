<?php
session_start();

// Cabeceras según rol
if (!isset($_SESSION['name'])) {
    include_once __DIR__ . '/header.php';
} else {
    include_once __DIR__ . '/headerAdmin.php';
}

require_once __DIR__ . '/../Modelo/Model.php';

// Inicializamos variables si no vienen desde el controlador
if (!isset($data) || !isset($pages) || !isset($page) || !isset($search)) {
    $search = trim($_GET['search'] ?? '');
    $page   = max(1, intval($_GET['page'] ?? 1));
    $limit  = 5;
    $offset = ($page - 1) * $limit;

    $model  = new Model();
    $res    = $model->listarproducto($search, $limit, $offset);
    $data   = $res['data'];
    $total  = $res['total'];
    $pages  = (int) ceil($total / $limit);
}
?>


<link rel="stylesheet" href="/VINOTERIA/css/styles.css">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Listado de Productos</h2>
        <form class="d-flex" method="get" action="/VINOTERIA/index.php">
            <input type="hidden" name="idc" value="LISTARPRODUCTO">
            <input class="form-control me-2" type="search" name="search" placeholder="Buscar..."
                value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-outline-primary" type="submit">Buscar</button>
        </form>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
        <?php while ($row = $data->fetch_assoc()): ?>
        <?php
        $imgUrl = '/VINOTERIA/Utilidades/img/' . rawurlencode($row['imagen']);
    ?>
        <div class="col">
            <div class="card h-100 d-flex flex-column justify-content-between">
                <?php if (!empty($row['imagen'])): ?>
                <div class="ratio ratio-4x3">
                    <img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($row['producto']) ?>"
                        class="card-img-top object-fit-cover">
                </div>
                <?php else: ?>
                <div class="card-img-top bg-secondary text-white d-flex justify-content-center align-items-center"
                    style="height: 200px;">
                    Sin imagen
                </div>
                <?php endif; ?>

                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($row['producto']) ?></h5>
                    <p class="card-text mb-1">$<?= number_format($row['precio'], 2) ?></p>
                    <p class="card-text">
                        <small class="text-muted">Categoría: <?= htmlspecialchars($row['categoria']) ?></small><br>
                        <small class="text-muted">Stock: <?= (int)$row['stock'] ?></small>
                    </p>
                </div>

                <div class="card-footer bg-transparent border-top-0 d-flex justify-content-between">
                    <a href="/VINOTERIA/index.php?idc=EDITARPRODUCTO&id=<?= $row['id'] ?>"
                        class="btn btn-sm btn-secondary">Editar</a>
                    <a href="/VINOTERIA/index.php?idc=ELIMINARPRODUCTO&id=<?= $row['id'] ?>"
                        class="btn btn-sm btn-danger"
                        onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
                        Eliminar
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <?php if ($pages > 1): ?>
    <nav aria-label="Paginación" class="mt-4">
        <ul class="pagination justify-content-center mb-0">
            <?php for ($i = 1; $i <= $pages; $i++): ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                <a class="page-link"
                    href="/VINOTERIA/index.php?idc=LISTARPRODUCTO&page=<?= $i ?>&search=<?= urlencode($search) ?>">
                    <?= $i ?>
                </a>
            </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>