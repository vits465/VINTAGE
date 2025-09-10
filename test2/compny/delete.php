<?php
include 'config.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT comp_pic FROM tbl_company WHERE Id = ?");
$stmt->execute([$id]);
$image = $stmt->fetchColumn();

if(file_exists($image)) {
    unlink($image);
}

$stmt = $pdo->prepare("DELETE FROM tbl_company WHERE Id = ?");
$stmt->execute([$id]);

header("Location: index.php?success=Company deleted successfully");
?>