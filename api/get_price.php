<?php
// api/get_price.php
header('Content-Type: application/json; charset=utf-8');
require_once '../config/db.php'; // ruta correcta hacia la conexión

if (!isset($_GET['q']) || trim($_GET['q']) === '') {
    echo json_encode(["error" => "No se especificó producto"]);
    exit;
}

$q = strtolower(trim($_GET['q']));
$stmt = $mysqli->prepare("SELECT name, base_price, unit FROM products WHERE LOWER(name) LIKE CONCAT('%', ?, '%') LIMIT 1");
$stmt->bind_param("s", $q);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "name" => ucfirst($row["name"]),
        "price" => (float)$row["base_price"],
        "unit" => $row["unit"]
    ]);
} else {
    echo json_encode(["error" => "Producto no encontrado"]);
}

$stmt->close();
$mysqli->close();
