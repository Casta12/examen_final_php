<?php
// Ajusta a tus credenciales de MySQL
$DB_HOST = 'localhost';
$DB_NAME = 'gestion_usuarios';
$DB_USER = 'root';
$DB_PASS = '';   // pon tu contraseña si tienes

$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";

try {
  $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (PDOException $e) {
  die("Error de conexión: " . $e->getMessage());
}

// helper para escapar HTML
function h($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }