<?php
session_start();
if(!isset($_SESSION['admin'])){ header('Location: index.php'); exit; }
require_once __DIR__.'/../config/db.php';
$res = $mysqli->query("SELECT * FROM comments ORDER BY id DESC");
$comments = $res->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Comentarios - El Ángel S.A.C.</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper p-4">
<h3><i class="fa-solid fa-comments"></i> Comentarios de Clientes</h3>
<table class="table table-striped table-dark mt-4">
<thead><tr><th>Nombre</th><th>Mensaje</th><th>Estrellas</th><th>Fecha</th></tr></thead>
<tbody>
<?php foreach($comments as $c): ?>
<tr>
  <td><?= htmlspecialchars($c['name']) ?></td>
  <td><?= htmlspecialchars($c['message']) ?></td>
  <td><?= str_repeat('★', $c['stars']) ?></td>
  <td><?= $c['created_at'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</body>
</html>
