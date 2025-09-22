<?php 
include("header.php");
?>

<body>
<div class="vh-100 d-flex align-items-center justify-content-center login-bg">
  <div class="card login-card p-4">
    <h2 class="text-center mb-4">Iniciar Sesión</h2>
    <form method="post" action="/VINOTERIA/index.php?idc=AUTENTIFICA">
      <div class="form-floating mb-3">
        <input type="text" name="user" id="user" class="form-control" placeholder="Usuario" required>
        <label for="user"><i class="fas fa-user"></i> Usuario</label>
      </div>
      <div class="form-floating mb-3">
        <input type="password" name="pass" id="pass" class="form-control" placeholder="Contraseña" required>
        <label for="pass"><i class="fas fa-lock"></i> Contraseña</label>
      </div>
      <button type="submit" class="btn btn-warning w-100 mb-3">Entrar</button>
      <div class="text-center">
        <a href="#" class="link-secondary">¿Olvidaste tu contraseña?</a>
      </div>
    </form>
  </div>
</div>

</body>