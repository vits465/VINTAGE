<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save'])) {
    try {
        $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO user (username, password, email, mobileno) 
                              VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $_POST['username'],
            $hashed_password,
            $_POST['email'],
            $_POST['mobileno']
        ]);
        
        $_SESSION['message'] = "User created successfully";
        $_SESSION['msg_type'] = "success";
    } catch(PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
        $_SESSION['msg_type'] = "danger";
    }
    
    header("Location: index.php");
    exit();
}
?>