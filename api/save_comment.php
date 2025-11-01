<?php
header("Content-Type: application/json; charset=utf-8");
require_once "../config/db.php";

$name = "AngelBot";
$message = $_POST["message"] ?? "";
$stars = 0;

if (empty($message)) {
  echo json_encode(["ok" => false, "error" => "Mensaje vacío"]);
  exit;
}

$stmt = $mysqli->prepare("INSERT INTO comments (name, message, stars) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $name, $message, $stars);
$ok = $stmt->execute();

echo json_encode([
  "ok" => $ok,
  "id" => $ok ? $stmt->insert_id : null
]);
?>
