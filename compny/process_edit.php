<?php
include 'config.php';

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $comp_name = $_POST['comp_name'];
    
    // Get existing image
    $stmt = $pdo->prepare("SELECT comp_pic FROM tbl_company WHERE Id = ?");
    $stmt->execute([$id]);
    $old_image = $stmt->fetchColumn();
    
    $new_image = $old_image;
    
    if(!empty($_FILES['comp_pic']['name'])){
        // Delete old image
        if(file_exists($old_image)) {
            unlink($old_image);
        }
        
        // Upload new image (same as create process)
        $target_dir = $_SERVER['DOCUMENT_ROOT'] . "/majorproject/images/";
        $target_file = $target_dir . basename($_FILES["comp_pic"]["name"]);
        // ... (same validation as create)
        move_uploaded_file($_FILES["comp_pic"]["tmp_name"], $target_file);
        $new_image = $target_file;
    }
    
    $stmt = $pdo->prepare("UPDATE tbl_company SET comp_name = ?, comp_pic = ? WHERE Id = ?");
    $stmt->execute([$comp_name, $new_image, $id]);
    header("Location: index.php?success=Company updated successfully");
}
?>