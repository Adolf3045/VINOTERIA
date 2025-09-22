<?php session_start(); ?>
<?php
  if (!isset($_SESSION['name']) || $_SESSION['role']!=='admin') {
      header("Location: /VINOTERIA/index.php");
      exit();
  }
  include_once("headerAdmin.php");
?>
<link rel="stylesheet" href="/VINOTERIA/Utilidades/CSS/styleLU.css" />
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="wine-card">
                <div class="wine-header">
                    Lista de Usuarios
                </div>
                <div class="p-4">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Rol</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($u = $registros->fetch_assoc()): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= htmlspecialchars($u['usuario']) ?></td>
                                <td><?= ucfirst($u['role']) ?></td>
                                <td class="text-center">
                                    <a href="/VINOTERIA/index.php?idc=BUSQUEDAUSUARIO&id=<?= $u['id'] ?>"
                                        class="btn btn-sm btn-warning me-2">
                                        Editar
                                    </a>
                                    <a href="/VINOTERIA/index.php?idc=ELIMINARUSUARIO&id=<?= $row['id'] ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
                                        Eliminar
                                    </a>

                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>