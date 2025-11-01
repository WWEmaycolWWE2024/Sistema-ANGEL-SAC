<?php
// Conexión a la base de datos
$DB_HOST = "localhost";      // o 127.0.0.1
$DB_USER = "phpmyadmin";           // tu usuario de MySQL/phpMyAdmin
$DB_PASS = "maycol";               // tu contraseña (si tiene)
$DB_NAME = "db_angel_sac";   // nombre de la base de datos

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($mysqli->connect_errno) {
    http_response_code(500);
    die(json_encode([
        "ok" => false,
        "error" => "Error de conexión: " . $mysqli->connect_error
    ]));
}

$mysqli->set_charset("utf8mb4");
?>
