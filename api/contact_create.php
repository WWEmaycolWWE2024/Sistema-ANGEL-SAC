<?php
header('Content-Type: application/json; charset=utf-8');
if($_SERVER['REQUEST_METHOD']!=='POST'){
  http_response_code(405); echo json_encode(['ok'=>false,'error'=>'Método no permitido']); exit;
}
require_once __DIR__.'/../config/db.php';

$name=trim($_POST['name']??'');
$email=trim($_POST['email']??'');
$msg=trim($_POST['message']??'');

if($name===''||$email===''||$msg===''){
  http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Nombre, correo y mensaje son obligatorios.']); exit;
}
$stmt=$mysqli->prepare("INSERT INTO contacts(name,email,message) VALUES(?,?,?)");
if(!$stmt){ http_response_code(500); echo json_encode(['ok'=>false,'error'=>'Error preparando consulta']); exit; }
$stmt->bind_param('sss',$name,$email,$msg);
$ok=$stmt->execute();
echo json_encode(['ok'=>$ok,'id'=>$stmt->insert_id]);
