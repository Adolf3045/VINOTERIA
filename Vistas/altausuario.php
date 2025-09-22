<?php session_start(); ?>
<?php include_once(!isset($_SESSION['name']) ? "header.php" : "headerAdmin.php"); ?>

<link rel="stylesheet" href="/VINOTERIA/Utilidades/CSS/styleLU.css" />

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="wine-card">
                <div class="wine-header">
                    Registro de Usuario
                </div>
                <div class="p-4">
                    <form method="post" enctype="multipart/form-data" action="/VINOTERIA/index.php">
                        <input type="hidden" name="idc" value="GUARDARUSUARIO">

                        <div class="mb-4">
                            <label for="usuario" class="form-label">Usuario</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="usuario" 
                                name="usuario" 
                                placeholder="Introduce tu nombre de usuario"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label for="contra" class="form-label">Contraseña</label>
                            <input 
                                type="password" 
                                class="form-control" 
                                id="contra" 
                                name="contra"
                                placeholder="Introduce tu contraseña"
                                required
                            >
                        </div>

                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <div class="mb-4">
                            <label for="role" class="form-label">Rol de Usuario</label>
                            <select 
                                id="role" 
                                name="role" 
                                class="form-control"
                            >
                                <option value="user">Usuario</option>
                                <option value="admin">Administrador</option>
                            </select>
                        </div>
                        <?php endif; ?>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">
                                Guardar Registro
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
