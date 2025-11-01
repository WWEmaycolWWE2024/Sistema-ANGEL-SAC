<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__.'/../config/db.php';
if(!isset($_SESSION['admin'])){ echo json_encode(['ok'=>false,'error'=>'No autorizado']); exit; }

$id = intval($_POST['id'] ?? 0);
$username = trim($_POST['username'] ?? '');
$fullname = trim($_POST['fullname'] ?? '');
$password = trim($_POST['password'] ?? '');
$role = $_POST['role'] ?? 'vendedor';

if(empty($username)){ echo json_encode(['ok'=>false,'error'=>'Usuario requerido']); exit; }

if($id > 0){
  // Actualizar
  if(!empty($password)){
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $mysqli->prepare("UPDATE admins SET username=?, fullname=?, password=?, role=? WHERE id=?");
    $stmt->bind_param('ssssi', $username, $fullname, $hash, $role, $id);
  } else {
    $stmt = $mysqli->prepare("UPDATE admins SET username=?, fullname=?, role=? WHERE id=?");
    $stmt->bind_param('sssi', $username, $fullname, $role, $id);
  }
} else {
  // Nuevo
  if(empty($password)){ echo json_encode(['ok'=>false,'error'=>'Contraseña requerida']); exit; }
  $hash = password_hash($password, PASSWORD_BCRYPT);
  $stmt = $mysqli->prepare("INSERT INTO admins (username, fullname, password, role) VALUES (?, ?, ?, ?)");
  $stmt->bind_param('ssss', $username, $fullname, $hash, $role);
}

echo json_encode(['ok'=>$stmt->execute()]);
