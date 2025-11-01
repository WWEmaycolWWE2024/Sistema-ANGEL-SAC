<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__.'/../config/db.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){ http_response_code(405); exit(json_encode(['ok'=>false])); }

$name=trim($_POST['name']??'');
$msg=trim($_POST['message']??'');
$stars=intval($_POST['stars']??0);
if($name==''||$msg==''||$stars<1||$stars>5){ http_response_code(400); exit(json_encode(['ok'=>false,'error'=>'Datos inválidos'])); }

$stmt=$mysqli->prepare("INSERT INTO comments(name,message,stars) VALUES(?,?,?)");
$stmt->bind_param('ssi',$name,$msg,$stars);
$ok=$stmt->execute();
echo json_encode(['ok'=>$ok]);
