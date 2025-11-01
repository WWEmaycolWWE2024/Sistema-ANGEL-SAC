<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__.'/../config/db.php';
$res=$mysqli->query("SELECT name,message,stars,DATE_FORMAT(created_at,'%d/%m/%Y') as fecha FROM comments ORDER BY id DESC LIMIT 10");
$data=$res->fetch_all(MYSQLI_ASSOC);
echo json_encode(['ok'=>true,'data'=>$data]);
