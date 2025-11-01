<?php
session_start();
if(!isset($_SESSION['admin'])){ header('Location: index.php'); exit; }
setlocale(LC_TIME, 'es_ES.UTF-8');
date_default_timezone_set('America/Lima');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Administrativo - El Ángel S.A.C.</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Estilos base -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
:root {
  --main-gradient: linear-gradient(90deg, #007bff, #6610f2);
  --sidebar-bg: #202225;
  --card-radius: 14px;
  --highlight: #4f9dff;
}
body {
  font-family: 'Poppins', sans-serif;
  background-color: #f5f7fa;
}

/* Navbar superior */
.navbar-dark {
  background: var(--main-gradient);
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.navbar-dark .nav-link {
  color: #fff !important;
  font-weight: 500;
}
.navbar-dark .nav-link:hover {
  opacity: 0.8;
}

/* Sidebar */
.main-sidebar {
  background-color: var(--sidebar-bg) !important;
}
.brand-link {
  background: #18191c;
  color: #fff;
  font-weight: 600;
  letter-spacing: 0.5px;
}
.nav-sidebar .nav-link p {
  font-size: 15px;
}
.nav-sidebar .nav-link.active {
  background-color: var(--highlight);
  border-radius: 8px;
  color: #fff !important;
}
.nav-sidebar .nav-link.active i {
  color: #fff !important;
}

/* Contenido */
.content-wrapper {
  background-color: #f5f7fa;
}
.content-header {
  border-bottom: 1px solid #ddd;
  padding-bottom: 0.5rem;
  margin-bottom: 1.5rem;
}
.content-header h3 {
  font-weight: 600;
  color: #333;
}
.content-header small {
  color: #777;
}

/* Tarjetas */
.card {
  border: none;
  border-radius: var(--card-radius);
  overflow: hidden;
  position: relative;
  transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.card:hover {
  transform: translateY(-6px);
  box-shadow: 0 6px 16px rgba(0,0,0,0.12);
}
.card i {
  font-size: 42px;
  color: #fff;
  opacity: 0.9;
}
.card-body h5 {
  font-weight: 600;
  margin-top: 8px;
}
.card-body p {
  font-size: 14px;
  opacity: 0.9;
}
.btn-light.btn-sm {
  font-weight: 500;
  border-radius: 30px;
  padding: 4px 14px;
}
.bg-primary-gradient {
  background: linear-gradient(135deg, #007bff, #00c6ff);
}
.bg-success-gradient {
  background: linear-gradient(135deg, #28a745, #4cd964);
}
.bg-info-gradient {
  background: linear-gradient(135deg, #17a2b8, #0097e6);
}

/* Footer */
.footer {
  background-color: #fff;
  padding: 10px 20px;
  text-align: right;
  border-top: 1px solid #ddd;
  color: #666;
  font-size: 14px;
}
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

          <!-- Menú Inicio -->
          <li class="nav-item">
            <a href="dashboard.php" class="nav-link active">
              <i class="fa-solid fa-house nav-icon"></i>
              <p>Inicio</p>
            </a>
          </li>

          <!-- Menú Precios -->
          <li class="nav-item">
            <a href="precios.php" class="nav-link">
              <i class="fa-solid fa-tags nav-icon"></i>
              <p>Precios</p>
            </a>
          </li>

          <!-- Menú Comentarios -->
          <li class="nav-item">
            <a href="comentarios.php" class="nav-link">
              <i class="fa-solid fa-comments nav-icon"></i>
              <p>Comentarios</p>
            </a>
          </li>

          <!-- Menú Cotizaciones -->
          <li class="nav-item">
            <a href="cotizaciones.php" class="nav-link">
              <i class="fas fa-file-invoice-dollar nav-icon"></i>
              <p>Registros de Cotizaciones</p>
            </a>
          </li>

          <!-- Menú Usuarios -->
          <li class="nav-item">
            <a href="usuarios.php" class="nav-link">
              <i class="fa-solid fa-user-gear nav-icon"></i>
              <p>Gestión de Usuarios</p>
            </a>
          </li>

        </ul>
      </nav>
    </div>
  </aside>

  <!-- Contenido -->
  <div class="content-wrapper p-4">
    <div class="content-header">
      <h3>👋 Bienvenido, <?= htmlspecialchars($_SESSION['admin']['username']) ?></h3>
      <small><?= strftime("%A %d de %B del %Y") ?></small>
    </div>

    <div class="row">
      <div class="col-md-4">
        <div class="card bg-primary-gradient text-white">
          <div class="card-body">
            <i class="fa-solid fa-tags mb-3"></i>
            <h5>Gestión de Precios</h5>
            <p>Actualiza y administra los precios de los productos disponibles.</p>
            <a href="precios.php" class="btn btn-light btn-sm">Ir al módulo</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card bg-success-gradient text-white">
          <div class="card-body">
            <i class="fa-solid fa-comments mb-3"></i>
            <h5>Comentarios de Clientes</h5>
            <p>Revisa los mensajes y sugerencias enviados desde el sitio web.</p>
            <a href="comentarios.php" class="btn btn-light btn-sm">Ver comentarios</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card bg-info-gradient text-white">
          <div class="card-body">
            <i class="fa-solid fa-file-invoice-dollar mb-3"></i>
            <h5>Registros de Cotizaciones</h5>
            <p>Consulta las cotizaciones generadas por el sistema AngelBot.</p>
            <a href="cotizaciones.php" class="btn btn-light btn-sm">Ver cotizaciones</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer class="footer">
    © <?= date('Y') ?> El Ángel S.A.C. — Panel Administrativo
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
