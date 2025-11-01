<?php
session_start();
if(!isset($_SESSION['admin'])){ header('Location: index.php'); exit; }
require_once __DIR__.'/../config/db.php';

setlocale(LC_TIME, 'es_ES.UTF-8');
date_default_timezone_set('America/Lima');

// Obtener usuarios
$res = $mysqli->query("SELECT * FROM admins ORDER BY id DESC");
$users = $res->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Usuarios - El Ángel S.A.C.</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
:root { --main-gradient: linear-gradient(90deg, #007bff, #6610f2); --sidebar-bg: #202225; }
body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
.navbar-dark { background: var(--main-gradient); }
.main-sidebar { background-color: var(--sidebar-bg) !important; }
.brand-link { background: #18191c; color: #fff; font-weight: 600; }
.nav-sidebar .nav-link.active { background-color: #007bff; border-radius: 8px; color: #fff !important; }
.table-dark th { background-color: #343a40 !important; }
.btn-sm { border-radius: 6px; }
.footer { background-color: #fff; padding: 10px 20px; text-align: right; border-top: 1px solid #ddd; color: #666; font-size: 14px; }
</style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-dark">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt mr-1"></i> Cerrar sesión</a>
      </li>
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="dashboard.php" class="brand-link text-center">El Ángel S.A.C.</a>
    <div class="sidebar">
      <nav class="mt-3">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">
          <li class="nav-item"><a href="dashboard.php" class="nav-link"><i class="fa-solid fa-house nav-icon"></i><p>Inicio</p></a></li>
          <li class="nav-item"><a href="precios.php" class="nav-link"><i class="fa-solid fa-tags nav-icon"></i><p>Precios</p></a></li>
          <li class="nav-item"><a href="comentarios.php" class="nav-link"><i class="fa-solid fa-comments nav-icon"></i><p>Comentarios</p></a></li>
          <li class="nav-item"><a href="cotizaciones.php" class="nav-link"><i class="fas fa-file-invoice-dollar nav-icon"></i><p>Registros de Cotizaciones</p></a></li>
          <li class="nav-item"><a href="usuarios.php" class="nav-link active"><i class="fa-solid fa-user-gear nav-icon"></i><p>Gestión de Usuarios</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Contenido -->
  <div class="content-wrapper p-4">
    <div class="content-header mb-3">
      <h3><i class="fa-solid fa-user-gear"></i> Gestión de Usuarios</h3>
      <small class="text-muted">Administra los usuarios que acceden al panel administrativo.</small>
    </div>

    <!-- Botón nuevo usuario -->
    <div class="mb-3 text-right">
      <button class="btn btn-success" id="btnNuevo"><i class="fa-solid fa-user-plus"></i> Nuevo Usuario</button>
    </div>

    <!-- Tabla -->
    <div class="card p-3">
      <div class="table-responsive">
        <table class="table table-striped table-dark text-center">
          <thead>
            <tr>
              <th>ID</th>
              <th>Usuario</th>
              <th>Nombre completo</th>
              <th>Rol</th>
              <th>Fecha de creación</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody>
            <?php if(empty($users)): ?>
              <tr><td colspan="6" class="text-muted">No hay usuarios registrados.</td></tr>
            <?php else: foreach($users as $u): ?>
              <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td><?= htmlspecialchars($u['fullname'] ?? '-') ?></td>
                <td>
                  <?php if($u['role']=='admin'): ?>
                    <span class="badge badge-danger">Administrador</span>
                  <?php else: ?>
                    <span class="badge badge-primary">Vendedor</span>
                  <?php endif; ?>
                </td>
                <td><?= date("d/m/Y H:i", strtotime($u['created_at'])) ?></td>
                <td>
                  <button class="btn btn-warning btn-sm editar" data-id="<?= $u['id'] ?>"><i class="fa-solid fa-pen"></i></button>
                  <button class="btn btn-danger btn-sm eliminar" data-id="<?= $u['id'] ?>"><i class="fa-solid fa-trash"></i></button>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <footer class="footer">
    © <?= date('Y') ?> El Ángel S.A.C. — Panel Administrativo
  </footer>
</div>

<!-- Modal -->
<div class="modal fade" id="modalUsuario" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="formUsuario">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Nuevo Usuario</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="id">
          <div class="form-group">
            <label>Usuario</label>
            <input type="text" name="username" id="username" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Nombre completo</label>
            <input type="text" name="fullname" id="fullname" class="form-control">
          </div>
          <div class="form-group">
            <label>Contraseña</label>
            <input type="password" name="password" id="password" class="form-control">
          </div>
          <div class="form-group">
            <label>Rol</label>
            <select name="role" id="role" class="form-control">
              <option value="vendedor">Vendedor</option>
              <option value="admin">Administrador</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Guardar</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
// Abrir modal nuevo
$('#btnNuevo').click(()=> {
  $('#formUsuario')[0].reset();
  $('#id').val('');
  $('.modal-title').text('Nuevo Usuario');
  $('#modalUsuario').modal('show');
});

// Guardar usuario
$('#formUsuario').submit(function(e){
  e.preventDefault();
  $.post('../api/usuarios_save.php', $(this).serialize(), function(resp){
    if(resp.ok){
      Swal.fire('✅ Guardado', '', 'success').then(()=> location.reload());
    } else Swal.fire('❌ Error', resp.error, 'error');
  }, 'json');
});

// Eliminar
$('.eliminar').click(function(){
  const id = $(this).data('id');
  Swal.fire({
    title: '¿Eliminar usuario?',
    text: 'Esta acción no se puede deshacer',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Sí, eliminar'
  }).then(res=>{
    if(res.isConfirmed){
      $.post('../api/usuarios_delete.php', {id}, function(resp){
        if(resp.ok) Swal.fire('Eliminado', '', 'success').then(()=> location.reload());
        else Swal.fire('Error', resp.error, 'error');
      }, 'json');
    }
  });
});

// Editar usuario
$('.editar').click(function(){
  const id = $(this).data('id');
  $.getJSON('../api/usuarios_get.php', {id}, function(resp){
    if(resp.ok){
      const u = resp.data;
      $('#id').val(u.id);
      $('#username').val(u.username);
      $('#fullname').val(u.fullname);
      $('#role').val(u.role);
      $('#password').val(''); // contraseña vacía
      $('.modal-title').text('Editar Usuario');
      $('#modalUsuario').modal('show');
    } else {
      Swal.fire('Error', resp.error, 'error');
    }
  });
});

</script>
</body>
</html>
