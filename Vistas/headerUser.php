<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}
?>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Vinos y Licores</title>
    <!-- Fuente Lato -->
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900&display=swap" rel="stylesheet" />
    <!-- Estilos -->
    <link rel="stylesheet" href="/VINOTERIA/Utilidades/CSS/normalize.css" />
    <link rel="stylesheet" href="/VINOTERIA/Utilidades/CSS/styles.css" />
    <link rel="shortcut icon" href="/VINOTERIA/Utilidades/img/logo.jpg" />
    <link rel="stylesheet" href="">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <!-- Encabezado -->
    <header>
        <nav class="navbar">
            <ul>
                <!-- Logo -->
                <li class="logo-item">
                    <a href="/VINOTERIA/Vistas/indexusuario.php">
                        <img src="/VINOTERIA/Utilidades/img/logo.jpg" alt="logo" />
                    </a>
                </li>

                <li><a href="/VINOTERIA/Vistas/indexusuario.php">INICIO</a></li>
                <li><a href="/VINOTERIA/index.php?idc=VINOS&filter=vinos">VINOS</a></li>
                <li><a href="/VINOTERIA/Vistas/indexusuario.php">LICORES Y DESTILADOS</a></li>

                <!-- Buscador -->
                <li class="buscador">
                    <input type="search" name="buscar" id="buscar" placeholder="Buscar producto" />
                    <button><img src="/VINOTERIA/Utilidades/img/lupa.png" alt="lupa" /></button>
                </li>

                <li><a href="/VINOTERIA/index.php?idc=CONTACTO">CONTACTANOS</a></li>

                <!-- Íconos de usuario y carrito -->
                <li>
                    <a href="/VINOTERIA/Vistas/carrito.php"><img class="img-fluid" src="/VINOTERIA/Utilidades/img/car.png" alt="carrito" /></a>
                </li>

                <?php if (isset($_SESSION['name'])): ?>
                    <li><a href="#"><?php echo htmlspecialchars($_SESSION['name']); ?></a></li>
                    <li><a href="/VINOTERIA/index.php?idc=CERRARSESION">Cerrar Sesión</a></li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li><a href="/VINOTERIA/index.php?idc=CRUD">Panel de Administrador</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li>
                        <a href="/VINOTERIA/index.php?idc=INICIOSESION">
                            <img class="img-fluid" src="/VINOTERIA/Utilidades/img/user.png" alt="usuario" />
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
</body>
