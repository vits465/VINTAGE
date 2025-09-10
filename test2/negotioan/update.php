<?php
include 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("UPDATE tbl_nego SET 
        uid = ?,
        cid = ?,
        desc = ?,
        price = ?,
        status = ?,
        meeting_place = ?
        WHERE Id = ?");
        
    $stmt->execute([
        $_POST['uid'],
        $_POST['cid'],
        $_POST['desc'],
        $_POST['price'],
        $_POST['status'],
        $_POST['meeting_place'],
        $_POST['id']
    ]);

    header("Location: nego.php?success=Record updated successfully");
    exit();
}
?>