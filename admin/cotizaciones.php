<?php
session_start();
if(!isset($_SESSION['admin'])){ header('Location: index.php'); exit; }
require_once __DIR__.'/../config/db.php';

setlocale(LC_TIME, 'es_ES.UTF-8');
date_default_timezone_set('America/Lima');

// 🔹 Totales
$total_all = $mysqli->query("SELECT COUNT(*) AS total FROM quotes")->fetch_assoc()['total'] ?? 0;
$total_pending = $mysqli->query("SELECT COUNT(*) AS total FROM quotes WHERE status='pendiente'")->fetch_assoc()['total'] ?? 0;
$total_done = $mysqli->query("SELECT COUNT(*) AS total FROM quotes WHERE status='atendido'")->fetch_assoc()['total'] ?? 0;

// 🔹 Filtros dinámicos
$where = "1=1";
$params = [];
$types = "";

if(!empty($_GET['buscar'])){
  $buscar = "%{$_GET['buscar']}%";
  $where .= " AND (fullname LIKE ? OR dni LIKE ? OR phone LIKE ? OR product LIKE ?)";
  $params = array_fill(0, 4, $buscar);
  $types .= "ssss";
}

if(!empty($_GET['estado']) && $_GET['estado'] !== "todos"){
  $where .= " AND status = ?";
  $params[] = $_GET['estado'];
  $types .= "s";
}

if(!empty($_GET['fecha'])){
  $where .= " AND DATE(created_at) = ?";
  $params[] = $_GET['fecha'];
  $types .= "s";
}

$stmt = $mysqli->prepare("SELECT * FROM quotes WHERE $where ORDER BY created_at DESC");
if($types !== "") $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$quotes = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registros de Cotizaciones - El Ángel S.A.C.</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
:root { 
  --main-gradient: linear-gradient(90deg, #007bff, #6610f2); 
  --sidebar-bg: #202225;
}
body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
.navbar-dark { background: var(--main-gradient); }
.main-sidebar { background-color: var(--sidebar-bg) !important; }
.brand-link { background: #18191c; color: #fff; font-weight: 600; }
.nav-sidebar .nav-link.active { background-color: #007bff; border-radius: 8px; color: #fff !important; }
.table-dark th { background-color: #343a40 !important; }
.badge-pendiente { background-color: #ffc107; color: #000; }
.badge-atendido { background-color: #28a745; }
.card-counter {
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
  margin: 8px;
  padding: 20px 25px;
  border-radius: 15px;
  color: white;
  position: relative;
  transition: 0.3s;
}
.card-counter:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.15); }
.card-counter i { font-size: 36px; opacity: 0.7; position: absolute; top: 20px; right: 25px; }
.card-counter .count-numbers { font-size: 28px; font-weight: 700; }
.card-counter .count-name { font-size: 14px; opacity: 0.9; }
.bg-total { background: linear-gradient(135deg, #007bff, #00c6ff); }
.bg-pendiente { background: linear-gradient(135deg, #ffc107, #ffb347); color: #333; }
.bg-atendido { background: linear-gradient(135deg, #28a745, #60d394); }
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
          <li class="nav-item"><a href="cotizaciones.php" class="nav-link active"><i class="fas fa-file-invoice-dollar nav-icon"></i><p>Registros de Cotizaciones</p></a></li>
          <li class="nav-item"><a href="usuarios.php" class="nav-link"><i class="fa-solid fa-user-gear nav-icon"></i><p>Gestión de Usuarios</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Contenido -->
  <div class="content-wrapper p-4">

    <div class="content-header mb-3">
      <h3><i class="fa-solid fa-file-invoice-dollar"></i> Registros de Cotizaciones</h3>
      <small class="text-muted">Resumen general y gestión de las cotizaciones generadas por AngelBot.</small>
    </div>

    <!-- 📊 Resumen de Totales -->
    <div class="row text-center">
      <div class="col-md-4">
        <div class="card-counter bg-total">
          <i class="fa-solid fa-list"></i>
          <span class="count-numbers"><?= $total_all ?></span>
          <span class="count-name">Total de Cotizaciones</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-counter bg-pendiente">
          <i class="fa-solid fa-hourglass-half"></i>
          <span class="count-numbers"><?= $total_pending ?></span>
          <span class="count-name">Pendientes</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-counter bg-atendido">
          <i class="fa-solid fa-check-circle"></i>
          <span class="count-numbers"><?= $total_done ?></span>
          <span class="count-name">Atendidas</span>
        </div>
      </div>
    </div>

    <!-- Filtros -->
    <form class="mb-3 mt-4" method="GET">
      <div class="row">
        <div class="col-md-4 mb-2">
          <input type="text" name="buscar" class="form-control" placeholder="Buscar cliente, producto o teléfono..." value="<?= htmlspecialchars($_GET['buscar'] ?? '') ?>">
        </div>
        <div class="col-md-3 mb-2">
          <select name="estado" class="form-control">
            <option value="todos">-- Estado --</option>
            <option value="pendiente" <?= ($_GET['estado']??'')=='pendiente'?'selected':'' ?>>Pendiente</option>
            <option value="atendido" <?= ($_GET['estado']??'')=='atendido'?'selected':'' ?>>Atendido</option>
          </select>
        </div>
        <div class="col-md-3 mb-2">
          <input type="date" name="fecha" class="form-control" value="<?= htmlspecialchars($_GET['fecha'] ?? '') ?>">
        </div>
        <div class="col-md-2 mb-2">
          <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-filter"></i> Filtrar</button>
        </div>
      </div>
    </form>


    <div class="card p-3">
      <div class="table-responsive">
        <table class="table table-striped table-dark text-center">
          <thead>
            <tr>
              <th>#</th>
              <th>Cliente</th>
              <th>DNI</th>
              <th>Teléfono</th>
              <th>Producto</th>
              <th>Detalles</th>
              <th>Total (S/)</th>
              <th>Fecha</th>
              <th>Estado</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody>
          <?php if(empty($quotes)): ?>
            <tr><td colspan="10" class="text-center text-muted">No hay cotizaciones registradas.</td></tr>
          <?php else: foreach($quotes as $q): ?>
            <tr id="row-<?= $q['id'] ?>">
              <td><?= $q['id'] ?></td>
              <td><?= htmlspecialchars($q['fullname']) ?></td>
              <td><?= htmlspecialchars($q['dni']) ?></td>
              <td><?= htmlspecialchars($q['phone']) ?></td>
              <td><?= htmlspecialchars($q['product']) ?></td>
              <td><?= htmlspecialchars($q['details']) ?></td>
              <td><b><?= number_format($q['total'], 2) ?></b></td>
              <td><?= date("d/m/Y H:i", strtotime($q['created_at'])) ?></td>
              <td>
                <select class="form-control form-control-sm estado" data-id="<?= $q['id'] ?>">
                  <option value="pendiente" <?= $q['status']=='pendiente'?'selected':'' ?>>Pendiente</option>
                  <option value="atendido" <?= $q['status']=='atendido'?'selected':'' ?>>Atendido</option>
                </select>
              </td>
              <td>
                <?php if(!empty($q['phone'])): 
                  $msg = urlencode("Hola *{$q['fullname']}*, soy del área de ventas de *El Ángel S.A.C.*. 
He recibido tu cotización por *{$q['product']}* con un total de *S/ {$q['total']}*. ¿Deseas confirmar o modificar tu pedido?");
                  $whatsapp = "https://wa.me/51{$q['phone']}?text=$msg";
                ?>
                <a href="<?= $whatsapp ?>" target="_blank" class="btn btn-success btn-sm"><i class="fab fa-whatsapp"></i></a>
                <?php else: ?>
                <span class="text-muted">Sin número</span>
                <?php endif; ?>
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

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
// 🔄 Actualizar estado de atención
$('.estado').change(function(){
  const id = $(this).data('id');
  const status = $(this).val();
  $.post('../api/update_quote_status.php', {id, status}, function(resp){
    if(resp.ok){
      Swal.fire('✅ Estado actualizado', '', 'success');
    } else {
      Swal.fire('❌ Error', resp.error, 'error');
    }
  }, 'json');
});
</script>
</body>
</html>
