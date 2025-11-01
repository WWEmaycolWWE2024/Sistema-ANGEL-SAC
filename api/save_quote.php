<?php
header("Content-Type: application/json; charset=utf-8");
require_once "../config/db.php";

$fullname = $_POST["fullname"] ?? "";
$dni = $_POST["dni"] ?? "";
$phone = $_POST["phone"] ?? "";
$product = $_POST["product"] ?? "";
$details = $_POST["details"] ?? "";
$total = $_POST["total"] ?? "";

if (!$fullname || !$product || !$total) {
  echo json_encode(["ok" => false, "error" => "Datos incompletos"]);
  exit;
}

$stmt = $mysqli->prepare("INSERT INTO quotes (fullname, dni, phone, product, details, total) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssd", $fullname, $dni, $phone, $product, $details, $total);
$ok = $stmt->execute();

echo json_encode(["ok" => $ok, "id" => $ok ? $stmt->insert_id : null]);
?>
