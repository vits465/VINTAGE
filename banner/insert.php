<?php
include 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $btitle = filter_input(INPUT_POST, 'btitle', FILTER_SANITIZE_STRING);
    $bdesc = filter_input(INPUT_POST, 'bdesc', FILTER_SANITIZE_STRING);
    
    // File upload handling
    $targetDir = "../imges/";
    $fileName = basename($_FILES["bpic"]["name"]);
    $targetFile = $targetDir . uniqid() . '_' . $fileName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Validate image
    $check = getimagesize($_FILES["bpic"]["tmp_name"]);
    if ($check === false) {
        $_SESSION['error'] = "File is not an image.";
        header("Location: create.php");
        exit;
    }

    // Check file size (5MB limit)
    if ($_FILES["bpic"]["size"] > 5000000) {
        $_SESSION['error'] = "File too large (max 5MB)";
        header("Location: create.php");
        exit;
    }

    // Allow certain file formats
    if (!in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
        $_SESSION['error'] = "Only JPG, JPEG, PNG & GIF files are allowed";
        header("Location: create.php");
        exit;
    }

    if (move_uploaded_file($_FILES["bpic"]["tmp_name"], $targetFile)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO tbl_banner (btitle, bdesc, bpic) VALUES (?, ?, ?)");
            $stmt->execute([$btitle, $bdesc, $targetFile]);
            $_SESSION['success'] = "Banner added successfully!";
            header("Location: index.php");
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
            header("Location: create.php");
        }
    } else {
        $_SESSION['error'] = "Error uploading file";
        header("Location: create.php");
    }
}
?>