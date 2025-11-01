<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__.'/../config/db.php';

if(!isset($_SESSION['admin'])){ echo json_encode(['ok'=>false,'error'=>'No autorizado']); exit; }

$id = intval($_POST['id'] ?? 0);
$status = trim($_POST['status'] ?? '');

if($id <= 0 || !in_array($status, ['pendiente','atendido'])){
  echo json_encode(['ok'=>false,'error'=>'Datos inválidos']);
  exit;
}

$stmt = $mysqli->prepare("UPDATE quotes SET status = ? WHERE id = ?");
$stmt->bind_param('si', $status, $id);
echo json_encode(['ok'=>$stmt->execute()]);
