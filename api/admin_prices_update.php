<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__.'/../config/db.php';

if (!isset($_SESSION['admin'])) {
    echo json_encode(['ok' => false, 'error' => 'No autorizado']);
    exit;
}

// ========== 🔹 CREAR NUEVO PRODUCTO ==========
if (isset($_GET['action']) && $_GET['action'] === 'create') {
    $name = trim($_POST['name'] ?? '');
    $base_price = floatval($_POST['base_price'] ?? 0);
    $unit = trim($_POST['unit'] ?? '');

    if ($name === '' || $base_price <= 0 || $unit === '') {
        echo json_encode(['ok' => false, 'error' => 'Datos incompletos o inválidos']);
        exit;
    }

    $stmt = $mysqli->prepare("INSERT INTO products (name, base_price, unit) VALUES (?, ?, ?)");
    if (!$stmt) {
        echo json_encode(['ok' => false, 'error' => 'Error en la base de datos']);
        exit;
    }
    $stmt->bind_param("sds", $name, $base_price, $unit);
    $ok = $stmt->execute();

    echo json_encode(['ok' => $ok]);
    exit;
}

// ========== 🔹 ELIMINAR PRODUCTO ==========
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = intval($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['ok' => false, 'error' => 'Datos inválidos']);
        exit;
    }

    $stmt = $mysqli->prepare("DELETE FROM products WHERE id = ?");
    if (!$stmt) {
        echo json_encode(['ok' => false, 'error' => 'Error preparando la consulta']);
        exit;
    }

    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();

    echo json_encode(['ok' => $ok]);
    exit;
}

// ========== 🔹 ACTUALIZAR PRECIO ==========
$id = intval($_POST['id'] ?? 0);
$price = floatval($_POST['price'] ?? 0);

if ($id <= 0 || $price < 0) {
    echo json_encode(['ok' => false, 'error' => 'Datos inválidos']);
    exit;
}

$stmt = $mysqli->prepare("UPDATE products SET base_price = ? WHERE id = ?");
if (!$stmt) {
    echo json_encode(['ok' => false, 'error' => 'Error preparando la actualización']);
    exit;
}

$stmt->bind_param('di', $price, $id);
$ok = $stmt->execute();

echo json_encode(['ok' => $ok]);
