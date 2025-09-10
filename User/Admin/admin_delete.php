<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = sanitize($_GET['id']);
    
    $stmt = $conn->prepare("DELETE FROM admin WHERE Id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: admin_index.php?deleted=1");
    } else {
        echo "Error deleting record: " . $conn->error;
    }
    
    $stmt->close();
}

$conn->close();
?>