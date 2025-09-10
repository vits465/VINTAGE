<?php
$host = 'localhost';
$dbname = 'majorproject';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Create images directory if not exists
if (!file_exists('images')) {
    mkdir('images', 0777, true);
}
?>