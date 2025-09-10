<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $id = (int)$_POST['id'];
        $btitle = $_POST['btitle'];
        $bdesc = $_POST['bdesc'];
        $old_image = $_POST['old_image'];
        $filename = $old_image;

        // Handle file upload
        if (!empty($_FILES['bpic']['name'])) {
            $target_dir = "../imges/";
            
            // Delete old image first
            if (file_exists($target_dir . $old_image)) {
                unlink($target_dir . $old_image);
            }

            // Upload new image
            $new_filename = uniqid() . '_' . basename($_FILES["bpic"]["name"]);
            $target_file = $target_dir . $new_filename;
            
            // Validate image
            $check = getimagesize($_FILES["bpic"]["tmp_name"]);
            if($check === false) throw new Exception("File is not an image.");
            
            if ($_FILES["bpic"]["size"] > 2000000) {
                throw new Exception("File size exceeds 2MB limit.");
            }
            
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            if(!in_array($imageFileType, ['jpg','png','jpeg','gif'])) {
                throw new Exception("Only JPG, JPEG, PNG & GIF files are allowed.");
            }

            if (move_uploaded_file($_FILES["bpic"]["tmp_name"], $target_file)) {
                $filename = $new_filename;
            } else {
                throw new Exception("Error uploading file.");
            }
        }

        // Update database
        $stmt = $pdo->prepare("UPDATE tbl_banner SET btitle=?, bdesc=?, bpic=? WHERE Id=?");
        $stmt->execute([$btitle, $bdesc, $filename, $id]);
        
        if ($stmt->rowCount() > 0) {
            header("Location: index.php?success=1");
        } else {
            throw new Exception("No changes made or record not found.");
        }
        
    } catch(Exception $e) {
        die("Error: " . $e->getMessage());
    }
}
?>