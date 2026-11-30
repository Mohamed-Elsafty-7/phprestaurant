<?php
ob_start();
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
try {
    $pdo = new PDO('mysql:host=localhost;dbname=php_restaurant;charset=utf8mb4','root','');
} catch (PDOException $e) {
    http_response_code(500);
    die('Unable to connect to the restaurant database. Check the local database settings.');
}
