<?php
header('Content-Type: application/json; charset=utf-8');
if($_SERVER['REQUEST_METHOD']!=='POST'){
  http_response_code(405); echo json_encode(['ok'=>false,'error'=>'Método no permitido']); exit;
}
require_once __DIR__.'/../config/db.php';

$session=substr(preg_replace('/[^a-zA-Z0-9_-]/','',$_POST['session_id']??''),0,64);
$role=(($_POST['role']??'')==='user')?'user':'bot';
$message=trim($_POST['message']??'');

if($session===''||$message===''){
  http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Faltan datos']); exit;
}

$stmt=$mysqli->prepare("INSERT INTO chat_messages(session_id,role,message) VALUES(?,?,?)");
if(!$stmt){ http_response_code(500); echo json_encode(['ok'=>false,'error'=>'Error preparando consulta']); exit; }
$stmt->bind_param('sss',$session,$role,$message);
$ok=$stmt->execute();
echo json_encode(['ok'=>$ok]);
