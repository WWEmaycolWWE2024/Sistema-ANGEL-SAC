<?php
header('Content-Type: application/json; charset=utf-8');
$code=trim($_GET['code']??'');
if($code===''){echo json_encode(['ok'=>false,'error'=>'Falta código']); exit;}
$sts=['CREADO','EN PRODUCCIÓN','DESPACHADO','EN TRÁNSITO','ENTREGADO'];
$idx=(crc32($code)%count($sts));
echo json_encode(['ok'=>true,'code'=>$code,'status'=>$sts[$idx]]);
