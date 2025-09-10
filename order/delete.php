<?php
include 'config.php';

if(isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM tbl_order WHERE Id = ?");
        $stmt->execute([$_GET['id']]);
        
        $_SESSION['message'] = "Order deleted successfully";
        $_SESSION['msg_type'] = "success";
    } catch(PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
        $_SESSION['msg_type'] = "danger";
    }
    
    header("Location: index.php");
    exit();
}
?>