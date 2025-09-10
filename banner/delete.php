<?php
include 'config.php';
session_start();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

try {
    // Get image path first
    $stmt = $pdo->prepare("SELECT bpic FROM tbl_banner WHERE Id = ?");
    $stmt->execute([$_GET['id']]);
    $banner = $stmt->fetch();
    
    if ($banner) {
        // Delete record
        $stmt = $pdo->prepare("DELETE FROM tbl_banner WHERE Id = ?");
        $stmt->execute([$_GET['id']]);
        
        // Delete file
        if (file_exists(filename: $banner['bpic'])) {
            unlink(filename: $banner['bpic']);
        }
        
        $_SESSION['success'] = "Banner deleted successfully!";
    } else {
        $_SESSION['error'] = "Banner not found";
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Error: " . $e->getMessage();
}

header("Location: index.php");
?>