<?php
session_start();
if(!isset($_SESSION['admin'])){ header('Location: index.php'); exit; }
require_once __DIR__.'/../config/db.php';
$res = $mysqli->query("SELECT * FROM products ORDER BY id ASC");
$products = $res->fetch_all(MYSQLI_ASSOC);

setlocale(LC_TIME, 'es_ES.UTF-8');
date_default_timezone_set('America/Lima');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Precios - El Ángel S.A.C.</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Estilos base -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
:root {
  --main-gradient: linear-gradient(90deg, #007bff, #6610f2);
  --sidebar-bg: #202225;
  --highlight: #4f9dff;
}
body { font-family: 'Poppins', sans-serif; background-color: #f5f7fa; }
.navbar-dark { background: var(--main-gradient); box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.main-sidebar { background-color: var(--sidebar-bg) !important; }
.brand-link { background: #18191c; color: #fff; font-weight: 600; letter-spacing: .5px; }
.nav-sidebar .nav-link.active { background-color: var(--highlight); border-radius: 8px; color: #fff !important; }
.nav-sidebar .nav-link.active i { color: #fff !important; }

.table-dark th { background-color: #343a40 !important; }
.table td input { border-radius: 8px; }
.btn-primary, .btn-success { border-radius: 30px; }
.btn-danger { border-radius: 30px; }
.footer { background-color: #fff; padding: 10px 20px; text-align: right; border-top: 1px solid #ddd; color: #666; font-size: 14px; }
.card { border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
#searchInput { border-radius: 20px; padding-left: 35px; }
.search-icon { position: absolute; top: 8px; left: 12px; color: #666; }
.modal-content { border-radius: 15px; }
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
          <li class="nav-item"><a href="precios.php" class="nav-link active"><i class="fa-solid fa-tags nav-icon"></i><p>Precios</p></a></li>
          <li class="nav-item"><a href="comentarios.php" class="nav-link"><i class="fa-solid fa-comments nav-icon"></i><p>Comentarios</p></a></li>
          <li class="nav-item"><a href="cotizaciones.php" class="nav-link"><i class="fas fa-file-invoice-dollar nav-icon"></i><p>Registros de Cotizaciones</p></a></li>
          <li class="nav-item"><a href="usuarios.php" class="nav-link"><i class="fa-solid fa-user-gear nav-icon"></i><p>Gestión de Usuarios</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Contenido -->
  <div class="content-wrapper p-4">
    <div class="content-header mb-3 d-flex justify-content-between align-items-center">
      <div>
        <h3><i class="fa-solid fa-tags"></i> Gestión de Precios</h3>
        <small class="text-muted">Administra los productos y sus precios base.</small>
      </div>
      <button class="btn btn-success" data-toggle="modal" data-target="#addProductModal"><i class="fa-solid fa-plus"></i> Agregar producto</button>
    </div>

    <div class="card p-3">
      <div class="position-relative mb-3">
        <i class="fa-solid fa-magnifying-glass search-icon"></i>
        <input type="text" id="searchInput" class="form-control" placeholder="Buscar producto...">
      </div>

      <div class="table-responsive">
        <table class="table table-striped table-dark" id="productTable">
          <thead>
            <tr><th>ID</th><th>Producto</th><th>Precio Base (S/)</th><th>Unidad</th><th colspan="2" class="text-center">Acción</th></tr>
          </thead>
          <tbody>
          <?php foreach($products as $p): ?>
            <tr id="row-<?= $p['id'] ?>">
              <td><?= $p['id'] ?></td>
              <td><?= htmlspecialchars($p['name']) ?></td>
              <td><input type="number" step="0.01" value="<?= $p['base_price'] ?>" class="form-control price" data-id="<?= $p['id'] ?>"></td>
              <td><?= htmlspecialchars($p['unit']) ?></td>
              <td><button class="btn btn-sm btn-primary save" data-id="<?= $p['id'] ?>">Guardar</button></td>
              <td><button class="btn btn-sm btn-danger delete" data-id="<?= $p['id'] ?>"><i class="fa-solid fa-trash"></i></button></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <footer class="footer">
    © <?= date('Y') ?> El Ángel S.A.C. — Panel Administrativo
  </footer>
</div>

<!-- Modal Agregar Producto -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fa-solid fa-plus"></i> Nuevo Producto</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">&times;</button>
      </div>
      <div class="modal-body">
        <form id="addProductForm">
          <div class="form-group">
            <label>Nombre del producto</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Precio base (S/)</label>
            <input type="number" step="0.01" name="base_price" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Unidad de medida</label>
            <input type="text" name="unit" class="form-control" placeholder="Ej. m², plancha, unidad..." required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Guardar producto</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
// 🔍 Filtro búsqueda
$('#searchInput').on('keyup', function() {
  const filter = $(this).val().toLowerCase();
  $('#productTable tbody tr').filter(function() {
    $(this).toggle($(this).text().toLowerCase().indexOf(filter) > -1);
  });
});

// 💾 Actualizar precio
$('.save').click(async function(){
  const id = $(this).data('id');
  const price = $(`.price[data-id="${id}"]`).val();
  const res = await fetch('../api/admin_prices_update.php',{method:'POST',body:new URLSearchParams({id,price})});
  const data = await res.json();
  if(data.ok){
    $(this).removeClass('btn-primary').addClass('btn-success').text('✔ Guardado');
    setTimeout(()=>$(this).removeClass('btn-success').addClass('btn-primary').text('Guardar'),1500);
  } else Swal.fire('Error', data.error, 'error');
});

// ➕ Agregar nuevo producto
$('#addProductForm').on('submit', async function(e){
  e.preventDefault();
  const formData = new FormData(this);
  const res = await fetch('../api/admin_prices_update.php?action=create',{method:'POST',body:formData});
  const data = await res.json();
  if(data.ok){
    Swal.fire('✅ Agregado', 'Producto agregado correctamente', 'success').then(()=>location.reload());
  } else Swal.fire('Error', data.error, 'error');
});

// 🗑️ Eliminar producto
$('.delete').click(function(){
  const id = $(this).data('id');
  Swal.fire({
    title: '¿Eliminar producto?',
    text: 'Esta acción no se puede deshacer.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'
  }).then(async result=>{
    if(result.isConfirmed){
      const res = await fetch(`../api/admin_prices_update.php?action=delete`,{
        method:'POST',
        body:new URLSearchParams({id})
      });
      const data = await res.json();
      if(data.ok){
        $(`#row-${id}`).fadeOut(300,()=>$(this).remove());
        Swal.fire('Eliminado', 'El producto fue eliminado', 'success');
      } else Swal.fire('Error', data.error, 'error');
    }
  });
});
</script>
</body>
</html>
