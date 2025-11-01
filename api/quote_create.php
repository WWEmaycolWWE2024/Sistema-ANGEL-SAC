<?php
header('Content-Type: application/json; charset=utf-8');
if($_SERVER['REQUEST_METHOD']!=='POST'){
  http_response_code(405);
  echo json_encode(['ok'=>false,'error'=>'Método no permitido']); exit;
}
require_once __DIR__.'/../config/db.php';

function compute_price($service,$material,$w_cm,$h_cm,$qty,$vinyl_variant){
  $s=strtolower(trim($service));
  $w=max(0.0,$w_cm)/100.0; $h=max(0.0,$h_cm)/100.0;

  if($s==='vinil' || $s==='vinyl' || $s==='vinil (plancha)'){
    $vv=strtolower((string)$vinyl_variant);
    $sheetW = ($vv==='troquelado') ? 145.0 : 150.0;
    $sheetH = 60.0;
    $unit = ($vv==='laminado' || $vv==='troquelado') ? 50.0 : 40.0;

    $sheetsPerUnit = 1;
    if($w_cm>0 && $h_cm>0){
      $area = ($w_cm * $h_cm);
      $sheetArea = ($sheetW * $sheetH);
      $sheetsPerUnit = max(1, ceil($area / $sheetArea));
    }
    $totalSheets = $sheetsPerUnit * max(1,$qty);
    return round($totalSheets * $unit, 2);
  }

  $area=$w*$h;
  if($area<=0) return 0.0;
  $base=($area<1.0)?10.0:($area*15.0);
  return round(max(1,$qty)*$base,2);
}

$name=trim($_POST['name']??'');
$email=trim($_POST['email']??'');
$phone=trim($_POST['phone']??'');
$service=trim($_POST['service']??'');
$material=trim($_POST['material']??'');
$vinyl_variant=trim($_POST['vinyl_variant']??'');
$width_cm=($_POST['width_cm']??'')!==''?floatval($_POST['width_cm']):0.0;
$height_cm=($_POST['height_cm']??'')!==''?floatval($_POST['height_cm']):0.0;
$qty=max(1,intval($_POST['qty']??1));
$notes=trim($_POST['notes']??'');

if($name===''||$email===''||$service===''){
  http_response_code(400);
  echo json_encode(['ok'=>false,'error'=>'Nombre, correo y servicio son obligatorios.']);
  exit;
}

$total_pen=compute_price($service,$material,$width_cm,$height_cm,$qty,$vinyl_variant);
$stmt=$mysqli->prepare("INSERT INTO quotes(name,email,phone,service,material,vinyl_variant,width_cm,height_cm,qty,total_pen,notes) VALUES(?,?,?,?,?,?,?,?,?,?,?)");
if(!$stmt){ http_response_code(500); echo json_encode(['ok'=>false,'error'=>'Error preparando consulta']); exit; }
$stmt->bind_param('sssssddidss',$name,$email,$phone,$service,$material,$width_cm,$height_cm,$qty,$total_pen,$notes,$vinyl_variant);
$ok=$stmt->execute();
echo json_encode(['ok'=>$ok,'id'=>$stmt->insert_id,'total_pen'=>$total_pen]);
