<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

// Obtener parámetros del cliente (JS)
$service = strtolower(trim($_GET['service'] ?? ''));
$width  = floatval($_GET['width_cm'] ?? 0);
$height = floatval($_GET['height_cm'] ?? 0);
$variant = strtolower(trim($_GET['vinyl_variant'] ?? ''));

if ($service === '') {
  echo json_encode(['ok'=>false, 'error'=>'Falta tipo de servicio']);
  exit;
}

// Buscar base price en products
$stmt = $mysqli->prepare("SELECT base_price, unit FROM products WHERE LOWER(name)=?");
$stmt->bind_param('s', $service);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
  echo json_encode(['ok'=>false, 'error'=>'Servicio no encontrado']);
  exit;
}

$row = $res->fetch_assoc();
$base = floatval($row['base_price']);
$unit = $row['unit'];

// --- Cálculo de precios según tipo ---
$total = 0;

if ($service === 'banners') {
  // Banner por m² (S/15.00 base cada m²)
  $w = $width / 100;
  $h = $height / 100;
  $area = $w * $h;
  if ($area <= 0) $total = 0;
  else $total = round($area * $base, 2);

} elseif ($service === 'vinil' || $service === 'vinyl') {
  // Vinil por plancha (150x60 o 145x60)
  $sheetW = ($variant === 'troquelado') ? 145 : 150;
  $sheetH = 60;
  $sheetArea = $sheetW * $sheetH;
  $totalArea = ($width * $height);
  $sheets = max(1, ceil($totalArea / $sheetArea));
  $total = round($sheets * $base, 2);

} else {
  // Otros productos (precio base directo)
  $total = $base;
}

echo json_encode([
  'ok' => true,
  'service' => $service,
  'base_price' => $base,
  'unit' => $unit,
  'total' => $total
]);
