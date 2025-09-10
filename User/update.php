<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    try {
        $params = [
            $_POST['username'],
            $_POST['email'],
            $_POST['mobileno'],
            $_POST['id']
        ];
        
        $sql = "UPDATE user SET username = ?, email = ?, mobileno = ?";
        
        if (!empty($_POST['password'])) {
            $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $sql .= ", password = ?";
            $params[] = $hashed_password;
        }
        
        $sql .= " WHERE Id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $_SESSION['message'] = "User updated successfully";
        $_SESSION['msg_type'] = "success";
    } catch(PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
        $_SESSION['msg_type'] = "danger";
    }
    
    header("Location: index.php");
    exit();
}
?>