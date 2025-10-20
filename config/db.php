<?php
// Database connection untuk sistem login
error_reporting(0);

$host = 'localhost';
$dbname = 'db_stationery';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch(PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
?>