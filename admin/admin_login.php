<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// Activar errores visibles (solo mientras pruebas)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Conexión a la base de datos
require_once __DIR__ . '/../config/db.php';

// Recibir datos del formulario
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    echo json_encode(['ok' => false, 'error' => 'Por favor complete todos los campos.']);
    exit;
}

// Buscar usuario
$stmt = $mysqli->prepare("SELECT id, username, password, fullname, role FROM admins WHERE username = ?");
if (!$stmt) {
    echo json_encode(['ok' => false, 'error' => 'Error interno: ' . $mysqli->error]);
    exit;
}
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Si el campo password está encriptado con password_hash()
    if (password_verify($password, $row['password'])) {
        $_SESSION['admin'] = [
            'id' => $row['id'],
            'username' => $row['username'],
            'fullname' => $row['fullname'],
            'role' => $row['role']
        ];
        echo json_encode(['ok' => true]);
        exit;
    }

    // Si la contraseña está guardada en texto plano (sin hash)
    if ($password === $row['password']) {
        $_SESSION['admin'] = [
            'id' => $row['id'],
            'username' => $row['username'],
            'fullname' => $row['fullname'],
            'role' => $row['role']
        ];
        echo json_encode(['ok' => true]);
        exit;
    }

    echo json_encode(['ok' => false, 'error' => 'Contraseña incorrecta.']);
    exit;
}

echo json_encode(['ok' => false, 'error' => 'Usuario no encontrado.']);
