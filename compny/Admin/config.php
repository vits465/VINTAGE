<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db   = "majorproject";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Password hashing functions
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($input, $hash) {
    return password_verify($input, $hash);
}
?>