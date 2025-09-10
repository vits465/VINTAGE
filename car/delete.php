<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get existing images
    $stmt = $conn->prepare("SELECT pic1, pic2, pic3, pic4 FROM tblcar_input WHERE C_Id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    // Delete images
    foreach (range(1,4) as $i) {
        if (!empty($result['pic'.$i])) {
            unlink("../imges/".$result['pic'.$i]);
        }
    }
    
    // Delete record
    $stmt = $conn->prepare("DELETE FROM tblcar_input WHERE C_Id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    
    $_SESSION['message'] = "Car deleted successfully!";
}

header("Location: index.php");
exit();
?>