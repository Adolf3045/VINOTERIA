<?php
session_start();
if(!isset($_SESSION['name'])){
    include_once("header.php");
}
else{
    include_once("headerAdmin.php");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panel de Administración</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .card-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .card-hover {
      transition: transform .2s, box-shadow .2s;
    }
  </style>
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="text-center mb-5">
      <h1 class="display-4">Panel de Administración</h1>
      <p class="lead text-muted">Gestiona productos y usuarios eficientemente</p>
    </div>

    <div class="row g-4">
      <!-- Registrar Producto -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card card-hover h-100 shadow-sm">
          <div class="card-body text-center">
            <i class="bi bi-box-seam display-1 text-primary mb-3"></i>
            <h5 class="card-title">Registrar Producto</h5>
            <p class="card-text">Añade un nuevo producto.</p>
            <a href="/VINOTERIA/index.php?idc=REGISTROPRODUCTO" class="btn btn-primary">Registrar</a>
          </div>
        </div>
      </div>
      <!-- Listar Productos -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card card-hover h-100 shadow-sm">
          <div class="card-body text-center">
            <i class="bi bi-card-list display-1 text-warning mb-3"></i>
            <h5 class="card-title">Listar Productos</h5>
            <p class="card-text">Ver y administrar productos.</p>
            <a href="/VINOTERIA/index.php?idc=LISTARPRODUCTO" class="btn btn-warning">Ver lista</a>
          </div>
        </div>
      </div>
      <!-- Registrar Usuario -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card card-hover h-100 shadow-sm">
          <div class="card-body text-center">
            <i class="bi bi-person-plus-fill display-1 text-success mb-3"></i>
            <h5 class="card-title">Registrar Usuario</h5>
            <p class="card-text">Crea una nueva cuenta de usuario.</p>
            <a href="/VINOTERIA/index.php?idc=REGISTROUSUARIO" class="btn btn-success">Registrar</a>
          </div>
        </div>
      </div>
      <!-- Listar Usuarios -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card card-hover h-100 shadow-sm">
          <div class="card-body text-center">
            <i class="bi bi-people-fill display-1 text-danger mb-3"></i>
            <h5 class="card-title">Listar Usuarios</h5>
            <p class="card-text">Ver y gestionar usuarios.</p>
            <a href="/VINOTERIA/index.php?idc=LISTARUSUARIO" class="btn btn-danger">Ver lista</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
