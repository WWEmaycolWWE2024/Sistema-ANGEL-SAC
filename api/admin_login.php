<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__.'/../config/db.php';

$user = trim($_POST['username'] ?? '');
$pass = trim($_POST['password'] ?? '');

if ($user==='' || $pass==='') {
  echo json_encode(['ok'=>false,'error'=>'Usuario y contraseña requeridos']); exit;
}

$stmt = $mysqli->prepare("SELECT id, password_hash FROM admins WHERE username=?");
$stmt->bind_param('s', $user);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
  echo json_encode(['ok'=>false,'error'=>'Usuario no encontrado']); exit;
}

$row = $res->fetch_assoc();
if (password_verify($pass, $row['password_hash'])) {
  $_SESSION['admin'] = ['id'=>$row['id'],'username'=>$user];
  echo json_encode(['ok'=>true]);
} else {
  echo json_encode(['ok'=>false,'error'=>'Contraseña incorrecta']);
}
