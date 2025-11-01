<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__.'/../config/db.php';

if (!isset($_SESSION['admin'])) {
  echo json_encode(['ok' => false, 'error' => 'No autorizado']);
  exit;
}

$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
  echo json_encode(['ok' => false, 'error' => 'ID inválido']);
  exit;
}

// Evitar autoeliminación
$currentUser = $_SESSION['admin']['id'] ?? 0;
if ($id === $currentUser) {
  echo json_encode(['ok' => false, 'error' => 'No puedes eliminar tu propia cuenta.']);
  exit;
}

// Verificar si existe antes de eliminar
$stmtCheck = $mysqli->prepare("SELECT id FROM admins WHERE id=?");
$stmtCheck->bind_param("i", $id);
$stmtCheck->execute();
$res = $stmtCheck->get_result();
if ($res->num_rows === 0) {
  echo json_encode(['ok' => false, 'error' => 'Usuario no encontrado']);
  exit;
}

// Eliminar usuario
$stmt = $mysqli->prepare("DELETE FROM admins WHERE id=?");
$stmt->bind_param("i", $id);
$ok = $stmt->execute();

echo json_encode(['ok' => $ok]);
