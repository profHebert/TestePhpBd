<?php
$dsn = "mysql:host=db;dbname=app_db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, 'app_user', 'app_pass', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Erro na conexão.");
}