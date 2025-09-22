<?php
include_once __DIR__ . '/../Modelo/Model.php';

class controllerHome
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Model();
    }

    public function contacto()
    {
        header("Location: /VINOTERIA/Vistas/contactanos.php");
        exit;
    }

    public function panel()
    {
        header("Location: /VINOTERIA/Vistas/panelAdmin.php");
        exit;
    }

    public function admin()
    {
        header("Location: /VINOTERIA/Vistas/indexadmin.php");
        exit;
    }

    public function guardar()
    {
        // Guarda comentario
        $this->modelo->guardarComentario($_POST);
        header("Location: /VINOTERIA/index.php?idc=CONTACTO");
        exit;
    }

    public function crud()
    {
        header("Location: /VINOTERIA/Vistas/crud.php");
        exit;
    }

    public function vinos()
    {
        header("Location: /VINOTERIA/Vistas/vinos.php");
        exit;
    }

    public function inicioSesion()
    {
        header("Location: /VINOTERIA/Vistas/autentifica.php");
        exit;
    }

    public function incioadmin()
    {
        header("Location: /VINOTERIA/Vistas/indexAdmin.php");
        exit;
    }

    public function autentificacion($aut)
    {
        $registros = $this->modelo->select($aut);
        $reg = $registros->fetch_assoc();

        if ($reg && $reg['usuario'] === $aut['user'] && $reg['contrasena'] === $aut['pass']) {
            session_start();
            $_SESSION['name']    = $reg['usuario'];
            $_SESSION['role']    = $reg['role'];
            $_SESSION['user_id'] = $reg['id'];

            if ($_SESSION['role'] === 'admin') {
                header("Location: /VINOTERIA/Vistas/indexadmin.php");
            } else {
                header("Location: /VINOTERIA/Vistas/indexusuario.php");
            }
            exit;
        }

        header("Location: /VINOTERIA/index.php");
        exit;
    }

    public function cerrarsesion()
    {
        session_start();
        session_destroy();
        header("Location: /VINOTERIA/index.php");
        exit;
    }

    public function registroproducto()
    {
        header("Location: /VINOTERIA/Vistas/altaproducto.php");
        exit;
    }

    public function guardarproducto($REQ, $FILES)
    {
        // 1) Depuración inicial: mostramos código de error si falla la subida
        if ($FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
            die("Error al subir imagen, código: " . $FILES['imagen']['error']);
        }
    
        // 2) Validar tamaño y extensión
        $ext  = strtolower(pathinfo($FILES['imagen']['name'], PATHINFO_EXTENSION));
        $size = $FILES['imagen']['size'];
        if ($size > 10 * 1024 * 1024) { // >10 MB (puedes ajustar este límite)
            error_log("Archivo demasiado grande: {$size} bytes");
            die("El archivo excede el tamaño permitido (10 MB).");
        }
        $allowedExt = ['png','jpg','jpeg','gif'];
        if (!in_array($ext, $allowedExt)) {
            error_log("Extensión no permitida: $ext");
            die("Extensión no permitida: .$ext");
        }
    
        // 3) Validar MIME
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $FILES['imagen']['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, ['image/png','image/jpeg','image/gif'])) {
            error_log("Tipo MIME no permitido: $mime");
            die("Tipo de archivo no permitido: $mime");
        }
    
        // 4) Preparar directorio y nombre limpio
        $uploadDir = __DIR__ . '/../Utilidades/img';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
    
        $base  = pathinfo($FILES['imagen']['name'], PATHINFO_FILENAME);
        $clean = preg_replace('/[^A-Za-z0-9_\-]/', '_', $base);
        $filename = time() . "_{$clean}.{$ext}";
        $target   = "$uploadDir/$filename";
    
        // 5) Mover archivo
        if (!move_uploaded_file($FILES['imagen']['tmp_name'], $target)) {
            error_log("ERROR moviendo archivo a: $target");
            die("No se pudo guardar la imagen en el servidor.");
        } else {
            error_log("Imagen subida correctamente a: $target");
        }
    
        // 6) Guardar en BD
        $REQ['imagen']    = $filename;
        $REQ['categoria'] = $REQ['categoria'] ?? '';
        $REQ['stock']     = (int) ($REQ['stock'] ?? 0);
        $this->modelo->guardarproducto($REQ);
    
        // 7) Redirigir al listado
        header("Location: /VINOTERIA/index.php?idc=LISTARPRODUCTO");
        exit;
    }
    
    public function mostrarPorCategoria(string $categoria)
{
    // Paginación idéntica a listarproducto
    $page   = max(1, intval($_GET['page'] ?? 1));
    $limit  = 9;
    $offset = ($page - 1) * $limit;

    // listarproducto() usa $search sobre producto+categoría,
    // así que le pasamos $categoria para filtrar
    $res   = $this->modelo->listarproducto($categoria, $limit, $offset);
    $data  = $res['data'];
    $total = $res['total'];
    $pages = (int) ceil($total / $limit);

    // Incluimos la misma vista para *todas* las categorías,
    // y le damos el nombre de la categoría:
    include_once __DIR__ . '/../Vistas/categoria.php';
}
    

    public function listarproducto()
    {
        $search = trim($_GET['search'] ?? '');
        $page   = max(1, intval($_GET['page'] ?? 1));
        $limit  = 5;
        $offset = ($page - 1) * $limit;

        $res    = $this->modelo->listarproducto($search, $limit, $offset);
        $data   = $res['data'];
        $total  = $res['total'];
        $pages  = ceil($total / $limit);

        include_once __DIR__ . '/../Vistas/listarproductos.php';
    }

    public function editarproducto($REQ, $FILES)
{
    // Si viene por POST y hay un id, procesamos la edición
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($REQ['id'])) {
        // 1) Directorio de subida — igual que en guardarproducto()
        $uploadDir = __DIR__ . '/../Utilidades/img';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // 2) Nombre de archivo a usar (por defecto, el anterior)
        $filename = $REQ['imagenActual'] ?? '';

        // 3) Si llega un nuevo archivo, lo procesamos
        if (!empty($FILES['imagen']['name']) && $FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $ext   = pathinfo($FILES['imagen']['name'], PATHINFO_EXTENSION);
            $base  = pathinfo($FILES['imagen']['name'], PATHINFO_FILENAME);
            $clean = preg_replace('/[^A-Za-z0-9_\-]/', '_', $base);
            $filename = time() . "_{$clean}." . strtolower($ext);

            // Movemos al mismo directorio que en guardarproducto
            $target = $uploadDir . DIRECTORY_SEPARATOR . $filename;
            if (!move_uploaded_file($FILES['imagen']['tmp_name'], $target)) {
                error_log("ERROR al subir la imagen editada a: $target");
                // Opcional: setea $filename = $REQ['imagenActual'] para no perder la referencia
                $filename = $REQ['imagenActual'];
            }
        }

        // 4) Preparamos el array para enviar al modelo
        $REQ['imagen']    = $filename;
        $REQ['categoria'] = $REQ['categoria'] ?? '';
        $REQ['stock']     = (int) ($REQ['stock'] ?? 0);

        // 5) Llamamos al modelo para actualizar
        $this->modelo->editarproducto($REQ);

        // 6) Redirigimos al listado
        header("Location: /VINOTERIA/index.php?idc=LISTARPRODUCTO");
        exit;
    }

    // Si es GET, cargamos los datos del producto
    $id = (int) ($REQ['id'] ?? 0);
    $registros = $this->modelo->busquedaproducto($id);
    if ($registros && $row = $registros->fetch_assoc()) {
        $reg = $row;
        include_once __DIR__ . '/../Vistas/editarproducto.php';
    } else {
        $this->listarproducto();
    }
}

public function comprarCarrito()
{
    session_start();

    // Solo usuarios logueados pueden comprar
    if (!isset($_SESSION['name']) || ($_SESSION['role'] ?? '') !== 'user') {
        header("Location: /VINOTERIA/index.php?idc=INICIOSESION");
        exit;
    }

    // Construir lista de items desde la sesión
    $cart  = $_SESSION['cart'] ?? [];
    $items = [];
    $total = 0.0;

    foreach ($cart as $prodId => $qty) {
        $res = $this->modelo->busquedaproducto($prodId);
        if ($row = $res->fetch_assoc()) {
            $row['quantity'] = $qty;
            $row['subtotal'] = $qty * (float)$row['precio'];
            $total += $row['subtotal'];
            $items[] = $row;
        }
    }

    // Vaciar carrito
    unset($_SESSION['cart']);

    // Enviar a la vista de confirmación
    include_once __DIR__ . '/../Vistas/confirmacion.php';
    exit;
}


    public function busquedaproducto($id)
    {
        $registros = $this->modelo->busquedaproducto((int) $id);
        include_once __DIR__ . '/../Vistas/editarproducto.php';
    }

    public function eliminarproducto($id)
    {
        $this->modelo->eliminarproducto((int) $id);
        header("Location: /VINOTERIA/index.php?idc=LISTARPRODUCTO");
        exit;
    }


    public function verproducto(int $id)
{
    // Datos del producto seleccionado
    $registros = $this->modelo->busquedaproducto($id);
    $producto  = $registros->fetch_assoc();

    if (!$producto) {
        echo "<div class='alert alert-danger'>Producto no encontrado.</div>";
        exit;
    }

    // Obtener otros productos para "Más Productos"
    $otrosRes = $this->modelo->listarproducto('', 6, 0);
    $otros    = $otrosRes['data'];

    // Carga la vista de detalle
    include_once __DIR__ . '/../Vistas/producto.php';
}


public function anaCar($id, $qty = 1) {
    session_start(); // 🔥 NECESARIO si no se ha iniciado aún

    // Validación simple 
    if ($id <= 0 || $qty <= 0) {
        header("Location: index.php?idc=VERPRODUCTO&id=$id&error=datos_invalidos");
        exit();
    }

    // Inicializar carrito si no existe
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Sumar o asignar cantidad
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }

    // Redirigir al carrito o a la página anterior
    header("Location: /VINOTERIA/index.php?idc=VERCAR");
    exit(); // ✅ Importante para evitar ejecución posterior
}


public function verCar()
    {
        session_start();
        $cart = $_SESSION['cart'] ?? [];
        $items = [];
        $total = 0.0;

        // Traer datos de cada producto
        foreach ($cart as $prodId => $qty) {
            $res = $this->modelo->busquedaproducto($prodId);
            if ($row = $res->fetch_assoc()) {
                $row['quantity'] = $qty;
                $row['subtotal'] = $qty * (float)$row['precio'];
                $total += $row['subtotal'];
                $items[] = $row;
            }
        }
        include_once __DIR__ . '/../Vistas/carrito.php';
    }

    
    public function actCar(array $quantities)
    {
        session_start();
        if (!isset($_SESSION['cart'])) {
            header("Location: /VINOTERIA/index.php?idc=VERCAR");
            exit;
        }
        // $quantities = [ productId => newQty, ... ]
        foreach ($quantities as $prodId => $qty) {
            $pid = (int)$prodId;
            $q   = max(0, (int)$qty);
            if ($q === 0) {
                unset($_SESSION['cart'][$pid]);
            } else {
                $_SESSION['cart'][$pid] = $q;
            }
        }
        header("Location: /VINOTERIA/index.php?idc=VERCAR");
        exit;
    }

    public function quitarCart(int $productId)
    {
        session_start();
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
        }
        header("Location: /VINOTERIA/index.php?idc=VERCAR");
        exit;
    }


    // Usuarios
    public function registrousuario()
    {
        header("Location: /VINOTERIA/Vistas/altausuario.php");
        exit;
    }

    public function guardarusuario($REQ)
    {
        if ($this->modelo->guardarusuario($REQ)) {
            header("Location: /VINOTERIA/index.php?idc=LISTARUSUARIO");
            exit;
        } else {
            // Opcional: manejar error, mostrar mensaje o redirigir
            header("Location: /VINOTERIA/Vistas/altausuario.php?error=1");
            exit;
        }
    }
    
    public function listarusuario()
    {
        $registros = $this->modelo->listarusuario();
        include_once __DIR__ . '/../Vistas/listarusuarios.php';
    }
    
    public function editarusuario($REQ)
    {
        if ($this->modelo->editarusuario($REQ)) {
            header("Location: /VINOTERIA/index.php?idc=LISTARUSUARIO");
            exit;
        } else {
            // Opcional: manejar fallo de edición
            header("Location: /VINOTERIA/index.php?idc=BUSQUEDAUSUARIO&id=" . intval($REQ['id']) . "&error=1");
            exit;
        }
    }
    
    public function busquedausuario($id)
    {
        $registros = $this->modelo->busquedausuario((int)$id);
        include_once __DIR__ . '/../Vistas/editarusuario.php';
    }
    
    public function eliminarusuario($id)
    {
        $this->modelo->eliminarusuario((int)$id);
        header("Location: /VINOTERIA/index.php?idc=LISTARUSUARIO");
        exit;
    }
    
    public function inicio()
    {
        header("Location: /VINOTERIA/index.php");
        exit;
    }
}