<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['save'])) {
        try {
            $stmt = $pdo->prepare("INSERT INTO tbl_order (U_Id, C_Id, date, time, price, address, licno, status) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['U_Id'],
                $_POST['C_Id'],
                $_POST['date'],
                $_POST['time'],
                $_POST['price'],
                $_POST['address'],
                $_POST['licno'],
                $_POST['status']
            ]);
            
            $_SESSION['message'] = "Order created successfully";
            $_SESSION['msg_type'] = "success";
        } catch(PDOException $e) {
            $_SESSION['message'] = "Error: " . $e->getMessage();
            $_SESSION['msg_type'] = "danger";
        }
    } elseif (isset($_POST['update'])) {
        try {
            $stmt = $pdo->prepare("UPDATE tbl_order SET 
                U_Id = ?, C_Id = ?, date = ?, time = ?, price = ?, 
                address = ?, licno = ?, status = ? WHERE Id = ?");
            $stmt->execute([
                $_POST['U_Id'],
                $_POST['C_Id'],
                $_POST['date'],
                $_POST['time'],
                $_POST['price'],
                $_POST['address'],
                $_POST['licno'],
                $_POST['status'],
                $_POST['id']
            ]);
            
            $_SESSION['message'] = "Order updated successfully";
            $_SESSION['msg_type'] = "success";
        } catch(PDOException $e) {
            $_SESSION['message'] = "Error: " . $e->getMessage();
            $_SESSION['msg_type'] = "danger";
        }
    }
    
    header("Location: index.php");
    exit();
}
?>