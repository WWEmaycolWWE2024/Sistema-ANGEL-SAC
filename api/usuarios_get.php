<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__.'/../config/db.php';

if (!isset($_SESSION['admin'])) {
  echo json_encode(['ok' => false, 'error' => 'No autorizado']);
  exit;
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
  echo json_encode(['ok' => false, 'error' => 'ID inválido']);
  exit;
}

$stmt = $mysqli->prepare("SELECT id, username, fullname, role FROM admins WHERE id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
  echo json_encode(['ok' => false, 'error' => 'Usuario no encontrado']);
  exit;
}

echo json_encode(['ok' => true, 'data' => $res->fetch_assoc()]);
