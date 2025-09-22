<?php session_start(); ?>
<?php
   // Solo admin o el propio usuario pueden entrar
   if (!isset($_SESSION['name']) || !isset($_SESSION['user_id'])) {
       header("Location: /VINOTERIA/index.php");
       exit();
   }

   $self = (isset($_GET['id']) && $_GET['id'] == $_SESSION['user_id']); 

   if ($_SESSION['role'] !== 'admin' && !$self) {
       header("Location: /VINOTERIA/index.php");
       exit();
   }

   include_once($_SESSION['role'] === 'admin' ? "headerAdmin.php" : "header.php");

   $reg = $registros->fetch_assoc();
?>
<link rel="stylesheet" href="/VINOTERIA/Utilidades/CSS/styleLU.css" />
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="wine-card">
                <div class="wine-header">
                    Editar Usuario
                </div>
                <div class="p-4">
                    <form method="post" action="/VINOTERIA/index.php">
                        <input type="hidden" name="idc" value="EDITARUSUARIO">
                        <input type="hidden" name="id" value="<?= intval($reg['id']) ?>">

                        <div class="mb-4">
                            <label for="usuario" class="form-label">Usuario</label>
                            <input
                                id="usuario"
                                name="usuario"
                                value="<?= htmlspecialchars($reg['usuario']) ?>"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label for="contra" class="form-label">Contraseña</label>
                            <input
                                type="password"
                                id="contra"
                                name="contra"
                                value="<?= htmlspecialchars($reg['contrasena']) ?>"
                                class="form-control"
                                required
                            >
                        </div>

                        <?php if ($_SESSION['role'] === 'admin'): ?>
                        <div class="mb-4">
                            <label for="role" class="form-label">Rol</label>
                            <select id="role" name="role" class="form-control">
                                <option value="user" <?= $reg['role']=='user' ? 'selected' : '' ?>>Usuario</option>
                                <option value="admin" <?= $reg['role']=='admin' ? 'selected' : '' ?>>Administrador</option>
                            </select>
                        </div>
                        <?php else: ?>
                        <!-- Usuario normal: conserva su role -->
                        <input type="hidden" name="role" value="<?= htmlspecialchars($reg['role']) ?>">
                        <?php endif; ?>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">
                                Modificar
                            </button>
                        
                        <a href="/VINOTERIA/index.php?idc=LISTARUSUARIO" class="btn btn-secondary ms-2">Cancelar</a>
                        </div> </form>
                </div>
            </div>
        </div>
    </div>
</div>
