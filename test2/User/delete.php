<?php
include 'config.php';

if(isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM user WHERE Id = ?");
        $stmt->execute([$_GET['id']]);
        
        $_SESSION['message'] = "User deleted successfully";
        $_SESSION['msg_type'] = "success";
    } catch(PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
        $_SESSION['msg_type'] = "danger";
    }
    
    header("Location: index.php");
    exit();
}
?>