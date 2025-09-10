<?php
session_start();
$host = "localhost";
$user = "root";
$password = "";
$dbname = "majorproject";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function handleFileUpload($file, $index) {
    if (!isset($file['name'][$index]) || empty($file['name'][$index])) return '';
    
    $targetDir = $_SERVER['DOCUMENT_ROOT'] . '../imges/';
    $fileName = uniqid() . '_' . basename($file['name'][$index]);
    $targetFile = $targetDir . $fileName;
    
    // Validate image
    $check = getimagesize($file['tmp_name'][$index]);
    if ($check === false) return '';
    
    if (move_uploaded_file($file['tmp_name'][$index], $targetFile)) {
        return $fileName;
    }
}

?>